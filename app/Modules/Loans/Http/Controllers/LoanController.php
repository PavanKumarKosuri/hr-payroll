<?php

namespace App\Modules\Loans\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeLoan;
use App\Models\LoanInstallment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q'          => (string) $request->input('q', ''),
            'status'     => (string) $request->input('status', ''),
            'employee_id'=> (int) $request->input('employee_id', 0),
            'per_page'   => max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        $loans = EmployeeLoan::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->withCount('installments')
            ->when($filters['status'] !== '', fn ($q) => $q->where('status', $filters['status']))
            ->when($filters['employee_id'] > 0, fn ($q) => $q->where('employee_id', $filters['employee_id']))
            ->when($filters['q'] !== '', function ($q) use ($filters): void {
                $search = '%' . $filters['q'] . '%';
                $q->where('loan_reference', 'like', $search)
                  ->orWhereHas('employee', fn ($eq) => $eq->where('first_name', 'like', $search)->orWhere('last_name', 'like', $search)->orWhere('employee_code', 'like', $search));
            })
            ->orderByDesc('id')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.loans.index', [
            'loans'     => $loans,
            'employees' => Employee::query()->where('employment_status', 'active')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']),
            'filters'   => $filters,
        ]);
    }

    public function create(): View
    {
        return view('hr.loans.form', [
            'mode'      => 'create',
            'employees' => Employee::query()->where('employment_status', 'active')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id'            => ['required', 'exists:employees,id'],
            'principal_amount'       => ['required', 'numeric', 'min:1'],
            'interest_rate_percent'  => ['nullable', 'numeric', 'min:0', 'max:100'],
            'installment_count'      => ['required', 'integer', 'min:1', 'max:360'],
            'issued_date'            => ['required', 'date'],
            'first_installment_date' => ['nullable', 'date'],
            'remarks'                => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated): void {
            $principal      = (float) $validated['principal_amount'];
            $interestRate   = (float) ($validated['interest_rate_percent'] ?? 0);
            $installCount   = (int) $validated['installment_count'];
            $totalAmount    = $principal + ($principal * $interestRate / 100);
            $installAmount  = round($totalAmount / $installCount, 2);

            $loan = EmployeeLoan::query()->create([
                'employee_id'           => $validated['employee_id'],
                'loan_reference'        => 'LN-' . strtoupper(uniqid()),
                'principal_amount'      => $principal,
                'interest_rate_percent' => $interestRate,
                'installment_count'     => $installCount,
                'installment_amount'    => $installAmount,
                'issued_date'           => $validated['issued_date'],
                'first_installment_date'=> $validated['first_installment_date'] ?? null,
                'status'                => 'pending',
                'remarks'               => $validated['remarks'] ?? null,
            ]);

            // Generate installment schedule
            $startDate = Carbon::parse($validated['first_installment_date'] ?? $validated['issued_date'])->addMonth();
            for ($i = 1; $i <= $installCount; $i++) {
                LoanInstallment::query()->create([
                    'employee_loan_id' => $loan->id,
                    'installment_no'   => $i,
                    'due_date'         => $startDate->copy()->addMonths($i - 1)->format('Y-m-d'),
                    'amount'           => $installAmount,
                    'paid_amount'      => 0,
                    'status'           => 'pending',
                ]);
            }
        });

        return redirect()->route('loans.index')->with('success', 'Loan created with installment schedule.');
    }

    public function show(EmployeeLoan $loan): View
    {
        $loan->load(['employee:id,first_name,last_name,employee_code', 'installments']);

        return view('hr.loans.show', ['loan' => $loan]);
    }

    public function approve(EmployeeLoan $loan): RedirectResponse
    {
        $loan->update(['status' => 'active']);

        return redirect()->route('loans.show', $loan->id)->with('success', 'Loan approved and activated.');
    }

    public function payInstallment(Request $request, LoanInstallment $installment): RedirectResponse
    {
        $validated = $request->validate([
            'paid_date'   => ['required', 'date'],
            'paid_amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $installment->update([
            'paid_amount' => $validated['paid_amount'],
            'paid_date'   => $validated['paid_date'],
            'status'      => 'paid',
        ]);

        // Check if all installments paid
        $loan = $installment->loan;
        if ($loan && $loan->installments()->where('status', 'pending')->count() === 0) {
            $loan->update(['status' => 'closed']);
        }

        return redirect()->route('loans.show', $installment->employee_loan_id)->with('success', 'Installment marked as paid.');
    }
}
