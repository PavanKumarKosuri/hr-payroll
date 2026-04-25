<?php

namespace App\Modules\Expenses\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q'           => (string) $request->input('q', ''),
            'status'      => (string) $request->input('status', ''),
            'category'    => (string) $request->input('category', ''),
            'employee_id' => (int) $request->input('employee_id', 0),
            'from_date'   => (string) $request->input('from_date', ''),
            'to_date'     => (string) $request->input('to_date', ''),
            'per_page'    => max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        $user = $request->user();
        $isHr = $user?->hasAnyRole(['super-admin', 'hr-manager']);

        $expenses = Expense::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->when(!$isHr && $user?->employee, fn ($q) => $q->where('employee_id', $user->employee->id))
            ->when($filters['status'] !== '', fn ($q) => $q->where('status', $filters['status']))
            ->when($filters['category'] !== '', fn ($q) => $q->where('category', $filters['category']))
            ->when($filters['employee_id'] > 0, fn ($q) => $q->where('employee_id', $filters['employee_id']))
            ->when($filters['from_date'] !== '', fn ($q) => $q->whereDate('expense_date', '>=', $filters['from_date']))
            ->when($filters['to_date'] !== '', fn ($q) => $q->whereDate('expense_date', '<=', $filters['to_date']))
            ->when($filters['q'] !== '', function ($q) use ($filters): void {
                $search = '%' . $filters['q'] . '%';
                $q->where('expense_number', 'like', $search)->orWhere('vendor', 'like', $search)->orWhere('description', 'like', $search);
            })
            ->orderByDesc('expense_date')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.expenses.index', [
            'expenses'   => $expenses,
            'employees'  => $isHr ? Employee::query()->where('employment_status', 'active')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']) : collect(),
            'categories' => $this->categories(),
            'filters'    => $filters,
            'isHr'       => $isHr,
        ]);
    }

    public function create(Request $request): View
    {
        return view('hr.expenses.form', [
            'mode'       => 'create',
            'categories' => $this->categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category'     => ['required', 'string', 'max:80'],
            'vendor'       => ['nullable', 'string', 'max:191'],
            'expense_date' => ['required', 'date'],
            'amount'       => ['required', 'numeric', 'min:0.01'],
            'description'  => ['nullable', 'string', 'max:2000'],
        ]);

        $user     = $request->user();
        $employee = $user?->employee;

        Expense::query()->create([
            'expense_number' => 'EXP-' . strtoupper(uniqid()),
            'employee_id'    => $employee?->id,
            'category'       => $validated['category'],
            'vendor'         => $validated['vendor'] ?? null,
            'expense_date'   => $validated['expense_date'],
            'amount'         => $validated['amount'],
            'description'    => $validated['description'] ?? null,
            'status'         => 'submitted',
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense claim submitted.');
    }

    public function approve(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update([
            'status'      => 'approved',
            'approved_by' => $request->user()?->id,
            'approved_at' => now(),
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense approved.');
    }

    public function reject(Expense $expense): RedirectResponse
    {
        $expense->update(['status' => 'rejected']);

        return redirect()->route('expenses.index')->with('success', 'Expense rejected.');
    }

    public function markPaid(Expense $expense): RedirectResponse
    {
        $expense->update(['status' => 'paid']);

        return redirect()->route('expenses.index')->with('success', 'Expense marked as paid.');
    }

    /** @return array<string> */
    private function categories(): array
    {
        return ['Travel', 'Accommodation', 'Meals', 'Office Supplies', 'Medical', 'Training', 'Equipment', 'Communication', 'Utilities', 'Entertainment', 'Marketing', 'Other'];
    }
}
