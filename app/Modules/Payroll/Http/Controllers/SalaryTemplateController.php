<?php

namespace App\Modules\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SalaryTemplate;
use App\Modules\Payroll\Repositories\PayrollRepository;
use App\Modules\Payroll\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalaryTemplateController extends Controller
{
    public function __construct(
        private readonly PayrollRepository $payrollRepository,
        private readonly PayrollService $payrollService
    ) {}

    public function index(Request $request): View
    {
        $filters = [
            'q'        => (string) $request->input('q', ''),
            'status'   => (string) $request->input('status', ''),
            'per_page' => max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        return view('hr.payroll.salary_templates.index', [
            'templates' => $this->payrollRepository->paginateSalaryTemplates($filters),
            'filters'   => $filters,
        ]);
    }

    public function create(): View
    {
        return view('hr.payroll.salary_templates.form', ['mode' => 'create']);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'                    => ['required', 'string', 'max:191', 'unique:salary_templates,name'],
            'code'                    => ['required', 'string', 'max:30', 'unique:salary_templates,code'],
            'pay_frequency'           => ['required', 'in:monthly,weekly,biweekly'],
            'basic_salary'            => ['required', 'numeric', 'min:0'],
            'house_rent'              => ['nullable', 'numeric', 'min:0'],
            'medical_allowance'       => ['nullable', 'numeric', 'min:0'],
            'conveyance_allowance'    => ['nullable', 'numeric', 'min:0'],
            'other_allowance'         => ['nullable', 'numeric', 'min:0'],
            'provident_fund_percent'  => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tax_percent'             => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes'                   => ['nullable', 'string', 'max:2000'],
            'is_active'               => ['nullable', 'boolean'],
        ]);

        $this->payrollService->createSalaryTemplate(array_merge($validated, ['is_active' => $request->boolean('is_active', true)]));

        return redirect()->route('salary-templates.index')->with('success', 'Salary template created.');
    }

    public function edit(SalaryTemplate $salaryTemplate): View
    {
        return view('hr.payroll.salary_templates.form', [
            'mode'     => 'edit',
            'template' => $salaryTemplate,
        ]);
    }

    public function update(Request $request, SalaryTemplate $salaryTemplate): RedirectResponse
    {
        $validated = $request->validate([
            'name'                   => ['required', 'string', 'max:191', 'unique:salary_templates,name,' . $salaryTemplate->id],
            'code'                   => ['required', 'string', 'max:30', 'unique:salary_templates,code,' . $salaryTemplate->id],
            'pay_frequency'          => ['required', 'in:monthly,weekly,biweekly'],
            'basic_salary'           => ['required', 'numeric', 'min:0'],
            'house_rent'             => ['nullable', 'numeric', 'min:0'],
            'medical_allowance'      => ['nullable', 'numeric', 'min:0'],
            'conveyance_allowance'   => ['nullable', 'numeric', 'min:0'],
            'other_allowance'        => ['nullable', 'numeric', 'min:0'],
            'provident_fund_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tax_percent'            => ['nullable', 'numeric', 'min:0', 'max:100'],
            'notes'                  => ['nullable', 'string', 'max:2000'],
            'is_active'              => ['nullable', 'boolean'],
        ]);

        $this->payrollService->updateSalaryTemplate($salaryTemplate, array_merge($validated, ['is_active' => $request->boolean('is_active', true)]));

        return redirect()->route('salary-templates.index')->with('success', 'Salary template updated.');
    }

    public function destroy(SalaryTemplate $salaryTemplate): RedirectResponse
    {
        $this->payrollService->deleteSalaryTemplate($salaryTemplate);

        return redirect()->route('salary-templates.index')->with('success', 'Salary template deleted.');
    }
}
