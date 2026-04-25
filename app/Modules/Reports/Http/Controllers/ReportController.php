<?php

namespace App\Modules\Reports\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function attendance(Request $request): View
    {
        $filters = [
            'employee_id'  => (int) $request->input('employee_id', 0),
            'department_id'=> (int) $request->input('department_id', 0),
            'from_date'    => (string) $request->input('from_date', now()->startOfMonth()->format('Y-m-d')),
            'to_date'      => (string) $request->input('to_date', now()->format('Y-m-d')),
            'per_page'     => max(10, min(100, (int) $request->input('per_page', 50))),
        ];

        $logs = AttendanceLog::query()
            ->with(['employee:id,first_name,last_name,employee_code,department_id', 'employee.department:id,name'])
            ->when($filters['employee_id'] > 0, fn ($q) => $q->where('employee_id', $filters['employee_id']))
            ->when($filters['department_id'] > 0, fn ($q) => $q->whereHas('employee', fn ($eq) => $eq->where('department_id', $filters['department_id'])))
            ->when($filters['from_date'] !== '', fn ($q) => $q->whereDate('attendance_date', '>=', $filters['from_date']))
            ->when($filters['to_date'] !== '', fn ($q) => $q->whereDate('attendance_date', '<=', $filters['to_date']))
            ->orderByDesc('attendance_date')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.reports.attendance', [
            'logs'        => $logs,
            'employees'   => Employee::query()->where('employment_status', 'active')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']),
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'filters'     => $filters,
        ]);
    }

    public function employee(Request $request): View
    {
        $filters = [
            'q'             => (string) $request->input('q', ''),
            'department_id' => (int) $request->input('department_id', 0),
            'status'        => (string) $request->input('status', 'active'),
            'per_page'      => max(10, min(100, (int) $request->input('per_page', 50))),
        ];

        $employees = Employee::query()
            ->with(['department:id,name', 'designation:id,name', 'salaryGrade:id,grade_name'])
            ->when($filters['status'] !== '', fn ($q) => $q->where('employment_status', $filters['status']))
            ->when($filters['department_id'] > 0, fn ($q) => $q->where('department_id', $filters['department_id']))
            ->when($filters['q'] !== '', function ($q) use ($filters): void {
                $search = '%' . $filters['q'] . '%';
                $q->where('first_name', 'like', $search)->orWhere('last_name', 'like', $search)->orWhere('employee_code', 'like', $search)->orWhere('work_email', 'like', $search);
            })
            ->orderBy('first_name')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.reports.employee', [
            'employees'   => $employees,
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'filters'     => $filters,
        ]);
    }

    public function payroll(Request $request): View
    {
        $filters = [
            'year'    => (int) $request->input('year', now()->year),
            'month'   => (int) $request->input('month', 0),
            'status'  => (string) $request->input('status', ''),
            'per_page'=> max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        $runs = PayrollRun::query()
            ->withCount('items')
            ->when($filters['year'] > 0, fn ($q) => $q->where('payroll_year', $filters['year']))
            ->when($filters['month'] > 0, fn ($q) => $q->where('payroll_month', $filters['month']))
            ->when($filters['status'] !== '', fn ($q) => $q->where('status', $filters['status']))
            ->orderByDesc('period_start')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.reports.payroll', [
            'runs'    => $runs,
            'filters' => $filters,
        ]);
    }

    public function exportEmployeeCsv(Request $request): StreamedResponse
    {
        $filters = [
            'department_id' => (int) $request->input('department_id', 0),
            'status'        => (string) $request->input('status', 'active'),
        ];

        $employees = Employee::query()
            ->with(['department:id,name', 'designation:id,name', 'salaryGrade:id,grade_name'])
            ->when($filters['status'] !== '', fn ($q) => $q->where('employment_status', $filters['status']))
            ->when($filters['department_id'] > 0, fn ($q) => $q->where('department_id', $filters['department_id']))
            ->orderBy('first_name')
            ->get();

        return response()->streamDownload(static function () use ($employees): void {
            $output = fopen('php://output', 'w');
            if (!$output) return;
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Employee Code', 'First Name', 'Last Name', 'Email', 'Department', 'Designation', 'Salary Grade', 'Status', 'Joining Date']);
            foreach ($employees as $emp) {
                fputcsv($output, [
                    $emp->employee_code,
                    $emp->first_name,
                    $emp->last_name,
                    $emp->work_email ?? '',
                    $emp->department?->name ?? '',
                    $emp->designation?->name ?? '',
                    $emp->salaryGrade?->grade_name ?? '',
                    $emp->status,
                    $emp->joining_date ?? '',
                ]);
            }
            fclose($output);
        }, 'employees_' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
