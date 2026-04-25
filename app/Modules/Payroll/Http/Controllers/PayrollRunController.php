<?php

namespace App\Modules\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PayrollRun;
use App\Modules\Payroll\Repositories\PayrollRepository;
use App\Modules\Payroll\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollRunController extends Controller
{
    public function __construct(
        private readonly PayrollRepository $payrollRepository,
        private readonly PayrollService $payrollService
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'year'     => (int) $request->input('year', now()->year),
            'month'    => (int) $request->input('month', 0),
            'status'   => (string) $request->input('status', ''),
            'per_page' => max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        return view('hr.payroll.runs.index', [
            'runs'    => $this->payrollRepository->paginateRuns($filters),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('hr.payroll.runs.generate', [
            'currentYear'  => (int) now()->year,
            'currentMonth' => (int) now()->month,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'payroll_year'  => ['required', 'integer', 'min:2020', 'max:2100'],
            'payroll_month' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $run = $this->payrollService->generateMonthlyPayroll([
            'payroll_year'  => $validated['payroll_year'],
            'payroll_month' => $validated['payroll_month'],
            'processed_by'  => $request->user()?->id,
        ]);

        return redirect()->route('payroll-runs.show', $run->id)->with('success', 'Payroll generated successfully for ' . now()->setYear((int) $validated['payroll_year'])->setMonth((int) $validated['payroll_month'])->format('F Y') . '.');
    }

    public function show(Request $request, PayrollRun $payrollRun): View
    {
        $filters = [
            'q'        => (string) $request->input('q', ''),
            'per_page' => max(10, min(100, (int) $request->input('per_page', 50))),
        ];

        return view('hr.payroll.runs.show', [
            'run'     => $payrollRun,
            'items'   => $this->payrollRepository->paginateItems($payrollRun->id, $filters),
            'filters' => $filters,
        ]);
    }

    public function approve(PayrollRun $payrollRun): RedirectResponse
    {
        $this->payrollService->approveRun($payrollRun);

        return redirect()->route('payroll-runs.show', $payrollRun->id)->with('success', 'Payroll approved.');
    }

    public function markPaid(PayrollRun $payrollRun): RedirectResponse
    {
        $this->payrollService->markPaid($payrollRun);

        return redirect()->route('payroll-runs.show', $payrollRun->id)->with('success', 'Payroll marked as paid.');
    }
}
