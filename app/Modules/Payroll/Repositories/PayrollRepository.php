<?php

namespace App\Modules\Payroll\Repositories;

use App\Models\Employee;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Models\SalaryTemplate;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PayrollRepository
{
    /** @param array<string, mixed> $filters */
    public function paginateRuns(array $filters): LengthAwarePaginator
    {
        $perPage = max(10, min(100, (int) ($filters['per_page'] ?? 20)));

        return PayrollRun::query()
            ->with('processor:id,name')
            ->withCount('items')
            ->when(!empty($filters['year']), fn ($q) => $q->where('payroll_year', (int) $filters['year']))
            ->when(!empty($filters['month']), fn ($q) => $q->where('payroll_month', (int) $filters['month']))
            ->when(!empty($filters['status']), fn ($q) => $q->where('status', $filters['status']))
            ->orderByDesc('period_start')
            ->paginate($perPage)
            ->withQueryString();
    }

    /** @param array<string, mixed> $filters */
    public function paginateItems(int $payrollRunId, array $filters): LengthAwarePaginator
    {
        $perPage = max(10, min(100, (int) ($filters['per_page'] ?? 20)));

        return PayrollItem::query()
            ->where('payroll_run_id', $payrollRunId)
            ->with(['employee:id,first_name,last_name,employee_code,department_id,designation_id', 'employee.department:id,name', 'employee.designation:id,name'])
            ->when(!empty($filters['q']), function ($q) use ($filters): void {
                $search = '%' . $filters['q'] . '%';
                $q->whereHas('employee', fn ($eq) => $eq->where('first_name', 'like', $search)->orWhere('last_name', 'like', $search)->orWhere('employee_code', 'like', $search));
            })
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findRun(int $id): ?PayrollRun
    {
        return PayrollRun::query()->with('processor:id,name')->find($id);
    }

    public function listSalaryTemplates(): Collection
    {
        return SalaryTemplate::query()->where('is_active', true)->orderBy('name')->get();
    }

    public function listActiveEmployees(): Collection
    {
        return Employee::query()
            ->where('status', 'active')
            ->with(['department:id,name', 'designation:id,name'])
            ->orderBy('first_name')
            ->get();
    }

    /** @param array<string, mixed> $filters */
    public function paginateSalaryTemplates(array $filters): LengthAwarePaginator
    {
        $perPage = max(10, min(100, (int) ($filters['per_page'] ?? 20)));

        return SalaryTemplate::query()
            ->withCount('employees')
            ->when(!empty($filters['q']), function ($q) use ($filters): void {
                $search = '%' . $filters['q'] . '%';
                $q->where('name', 'like', $search)->orWhere('code', 'like', $search);
            })
            ->when(isset($filters['status']) && $filters['status'] !== '', fn ($q) => $q->where('is_active', $filters['status'] === 'active'))
            ->orderBy('name')
            ->paginate($perPage)
            ->withQueryString();
    }

    /** @param array<string, mixed> $data */
    public function createRun(array $data): PayrollRun
    {
        return PayrollRun::query()->create($data);
    }

    /** @param array<string, mixed> $data */
    public function createSalaryTemplate(array $data): SalaryTemplate
    {
        return SalaryTemplate::query()->create($data);
    }

    public function updateSalaryTemplate(SalaryTemplate $template, array $data): void
    {
        $template->update($data);
    }

    public function deleteSalaryTemplate(SalaryTemplate $template): void
    {
        $template->delete();
    }
}
