<?php

namespace App\Http\Controllers;

use App\Models\AttendanceLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeDeduction;
use App\Models\EmployeeDocument;
use App\Models\EmployeeExitRecord;
use App\Models\EmployeeLoan;
use App\Models\EmployeeStatusHistory;
use App\Models\LeaveApplication;
use App\Models\PayrollItem;
use App\Models\PayrollRun;
use App\Models\Role;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HrmsModuleController extends Controller
{
    public function recruitments(): View
    {
        $departments = Department::query()
            ->with(['head:id,first_name,last_name'])
            ->withCount([
                'employees as active_employees_count' => fn ($query) => $query->where('employment_status', 'active'),
            ])
            ->orderByDesc('active_employees_count')
            ->orderBy('name')
            ->get();

        $recentHires = Employee::query()
            ->with(['department:id,name', 'designation:id,name'])
            ->whereDate('date_of_joining', '>=', now()->subDays(120)->toDateString())
            ->orderByDesc('date_of_joining')
            ->limit(8)
            ->get();

        $rows = $departments
            ->take(8)
            ->map(function (Department $department): array {
                $recommendedOpenings = max(0, 6 - (int) $department->active_employees_count);

                return [
                    'Department' => $department->name,
                    'Current Headcount' => (string) $department->active_employees_count,
                    'Recommended Openings' => (string) $recommendedOpenings,
                    'Hiring Owner' => $department->head ? trim($department->head->first_name . ' ' . $department->head->last_name) : 'Unassigned',
                ];
            })
            ->values()
            ->all();

        return $this->renderModule(
            'Recruitments',
            'Recruitment planning dashboard built from current headcount and recent hiring activity.',
            [
                ['label' => 'Active Headcount', 'value' => (string) Employee::query()->where('employment_status', 'active')->count(), 'note' => 'Current active employees'],
                ['label' => 'Departments Hiring', 'value' => (string) $departments->filter(fn ($department) => $department->active_employees_count < 6)->count(), 'note' => 'Departments below target staffing'],
                ['label' => 'Recent Joinees', 'value' => (string) $recentHires->count(), 'note' => 'Joined in the last 120 days'],
                ['label' => 'Role Slots', 'value' => (string) max(0, $departments->count() * 6 - $departments->sum('active_employees_count')), 'note' => 'Suggested openings from staffing gaps'],
            ],
            [
                [
                    'title' => 'Department Hiring Queue',
                    'description' => 'Suggested recruitment priorities based on current department size.',
                    'rows' => $rows,
                ],
                [
                    'title' => 'Recent Joinees',
                    'description' => 'Latest hires already onboarded into the organization.',
                    'rows' => $recentHires->map(function (Employee $employee): array {
                        return [
                            'Employee' => trim($employee->first_name . ' ' . $employee->last_name),
                            'Department' => $employee->department?->name ?? '-',
                            'Designation' => $employee->designation?->name ?? '-',
                            'Joining Date' => (string) $employee->date_of_joining,
                        ];
                    })->all(),
                ],
            ],
            [
                ['label' => 'Departments', 'route' => 'departments.index'],
                ['label' => 'Employees List', 'route' => 'employees.index'],
            ]
        );
    }

    public function onboarding(): View
    {
        $newJoiners = Employee::query()
            ->with(['department:id,name', 'designation:id,name', 'manager:id,first_name,last_name'])
            ->withCount('documents')
            ->whereDate('date_of_joining', '>=', now()->subDays(90)->toDateString())
            ->orderByDesc('date_of_joining')
            ->limit(12)
            ->get();

        $pendingManagerAssignments = Employee::query()
            ->where('employment_status', 'active')
            ->whereNull('reports_to_id')
            ->count();

        $probationEnding = Employee::query()
            ->where('employment_status', 'active')
            ->whereDate('probation_end_date', '>=', now()->toDateString())
            ->whereDate('probation_end_date', '<=', now()->addDays(45)->toDateString())
            ->count();

        return $this->renderModule(
            'Onboarding',
            'Track recent joiners, document completion, reporting setup, and probation milestones.',
            [
                ['label' => 'New Joiners', 'value' => (string) $newJoiners->count(), 'note' => 'Joined in the last 90 days'],
                ['label' => 'Pending Managers', 'value' => (string) $pendingManagerAssignments, 'note' => 'Active employees without reporting lines'],
                ['label' => 'Probation Reviews', 'value' => (string) $probationEnding, 'note' => 'Ending in the next 45 days'],
                ['label' => 'Docs Uploaded', 'value' => (string) $newJoiners->sum('documents_count'), 'note' => 'Across recent joiners'],
            ],
            [
                [
                    'title' => 'Recent Onboarding Queue',
                    'description' => 'New employees and the current completeness of their onboarding setup.',
                    'rows' => $newJoiners->map(function (Employee $employee): array {
                        return [
                            'Employee' => trim($employee->first_name . ' ' . $employee->last_name),
                            'Department' => $employee->department?->name ?? '-',
                            'Manager' => $employee->manager ? trim($employee->manager->first_name . ' ' . $employee->manager->last_name) : 'Pending',
                            'Documents' => (string) $employee->documents_count,
                            'Probation End' => $employee->probation_end_date ? (string) $employee->probation_end_date : '-',
                        ];
                    })->all(),
                ],
            ],
            [
                ['label' => 'Employees List', 'route' => 'employees.index'],
                ['label' => 'Documents & Policies', 'route' => 'hrms.documents-policies'],
            ]
        );
    }

    public function lifecycleYtd(): View
    {
        $year = (int) now()->year;

        $lifecycleRows = EmployeeStatusHistory::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->orderByDesc('effective_date')
            ->limit(8)
            ->get()
            ->map(function (EmployeeStatusHistory $history): array {
                return [
                    'Employee' => $history->employee ? trim($history->employee->first_name . ' ' . $history->employee->last_name) : 'Unknown',
                    'Code' => $history->employee?->employee_code ?? '-',
                    'From' => (string) $history->status_from,
                    'To' => (string) $history->status_to,
                    'Effective Date' => (string) $history->effective_date,
                ];
            })
            ->all();

        $ytdPayroll = PayrollItem::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->whereHas('payrollRun', fn ($query) => $query->where('payroll_year', $year))
            ->get()
            ->groupBy('employee_id')
            ->map(function (Collection $items): array {
                /** @var PayrollItem $first */
                $first = $items->first();

                return [
                    'Employee' => $first->employee ? trim($first->employee->first_name . ' ' . $first->employee->last_name) : 'Unknown',
                    'Code' => $first->employee?->employee_code ?? '-',
                    'YTD Net Pay' => number_format((float) $items->sum('net_payable'), 2),
                    'YTD Tax' => number_format((float) $items->sum('tax_deduction'), 2),
                    'YTD PF' => number_format((float) $items->sum('provident_fund_deduction'), 2),
                ];
            })
            ->sortByDesc(fn (array $row) => (float) str_replace(',', '', $row['YTD Net Pay']))
            ->take(10)
            ->values()
            ->all();

        return $this->renderModule(
            'Employee Life-Cycle & YTD Reports',
            'Lifecycle movement and current-year payroll totals in one view for HR and finance review.',
            [
                ['label' => 'Active Employees', 'value' => (string) Employee::query()->where('employment_status', 'active')->count(), 'note' => 'Current workforce'],
                ['label' => 'Lifecycle Events', 'value' => (string) EmployeeStatusHistory::query()->whereYear('effective_date', $year)->count(), 'note' => 'Status changes this year'],
                ['label' => 'Exit Records', 'value' => (string) EmployeeExitRecord::query()->whereYear('exit_date', $year)->count(), 'note' => 'Recorded exits this year'],
                ['label' => 'YTD Payout', 'value' => number_format((float) PayrollItem::query()->whereHas('payrollRun', fn ($query) => $query->where('payroll_year', $year))->sum('net_payable'), 2), 'note' => 'Net payroll processed this year'],
            ],
            [
                [
                    'title' => 'Recent Lifecycle Events',
                    'description' => 'Latest employee status movements such as promotion, resignation, and rejoin actions.',
                    'rows' => $lifecycleRows,
                ],
                [
                    'title' => 'Top YTD Salary Payouts',
                    'description' => 'Employees with the highest YTD payroll amounts in ' . $year . '.',
                    'rows' => $ytdPayroll,
                ],
            ],
            [
                ['label' => 'Employee Report', 'route' => 'reports.employee'],
                ['label' => 'Payroll Report', 'route' => 'reports.payroll'],
            ]
        );
    }

    public function performance(): View
    {
        $attendanceRows = AttendanceLog::query()
            ->with(['employee:id,first_name,last_name,employee_code,department_id', 'employee.department:id,name'])
            ->whereDate('attendance_date', '>=', now()->subDays(60)->toDateString())
            ->get()
            ->groupBy('employee_id')
            ->map(function (Collection $logs): array {
                /** @var AttendanceLog $first */
                $first = $logs->first();
                $presentDays = $logs->where('status', 'present')->count();
                $lateDays = $logs->where('status', 'late')->count();
                $workedHours = round(((int) $logs->sum('worked_minutes')) / 60, 1);
                $score = ($presentDays * 2) + $workedHours - ($lateDays * 1.5);

                return [
                    'Employee' => $first->employee ? trim($first->employee->first_name . ' ' . $first->employee->last_name) : 'Unknown',
                    'Department' => $first->employee?->department?->name ?? '-',
                    'Present Days' => (string) $presentDays,
                    'Late Days' => (string) $lateDays,
                    'Worked Hours' => number_format($workedHours, 1),
                    '__score' => $score,
                ];
            })
            ->sortByDesc('__score')
            ->take(10)
            ->map(function (array $row): array {
                unset($row['__score']);

                return $row;
            })
            ->values()
            ->all();

        $leaveSummary = LeaveApplication::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->whereYear('created_at', now()->year)
            ->get()
            ->groupBy('employee_id')
            ->map(function (Collection $applications): array {
                /** @var LeaveApplication $first */
                $first = $applications->first();

                return [
                    'Employee' => $first->employee ? trim($first->employee->first_name . ' ' . $first->employee->last_name) : 'Unknown',
                    'Approved Leaves' => (string) $applications->where('status', 'approved')->count(),
                    'Pending Leaves' => (string) $applications->where('status', 'pending')->count(),
                    'Rejected Leaves' => (string) $applications->where('status', 'rejected')->count(),
                ];
            })
            ->sortByDesc(fn (array $row) => (int) $row['Approved Leaves'])
            ->take(8)
            ->values()
            ->all();

        return $this->renderModule(
            'Performance',
            'Operational performance view based on attendance consistency and leave behavior trends.',
            [
                ['label' => 'Tracked Employees', 'value' => (string) count($attendanceRows), 'note' => 'Attendance captured in the last 60 days'],
                ['label' => 'Avg Worked Hours', 'value' => number_format((float) AttendanceLog::query()->whereDate('attendance_date', '>=', now()->subDays(60)->toDateString())->avg('worked_minutes') / 60, 1), 'note' => 'Average hours per attendance log'],
                ['label' => 'Late Marks', 'value' => (string) AttendanceLog::query()->whereDate('attendance_date', '>=', now()->subDays(60)->toDateString())->where('status', 'late')->count(), 'note' => 'Logged in the last 60 days'],
                ['label' => 'Leave Requests', 'value' => (string) LeaveApplication::query()->whereYear('created_at', now()->year)->count(), 'note' => 'Current-year leave applications'],
            ],
            [
                [
                    'title' => 'Attendance Performance Board',
                    'description' => 'Top performers ranked from recent presence, punctuality, and worked hours.',
                    'rows' => $attendanceRows,
                ],
                [
                    'title' => 'Leave Pattern Watch',
                    'description' => 'Employees with the highest approved leave volume this year.',
                    'rows' => $leaveSummary,
                ],
            ],
            [
                ['label' => 'Shift & Attendance', 'route' => 'attendance.index'],
                ['label' => 'Leave Reports', 'route' => 'leave-reports.index'],
            ]
        );
    }

    public function advances(): View
    {
        $loans = EmployeeLoan::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->withCount('installments')
            ->orderByDesc('issued_date')
            ->limit(10)
            ->get();

        return $this->renderModule(
            'Advance Payouts & Requests',
            'Advance and payout monitoring built on the current employee loan and installment workflow.',
            [
                ['label' => 'Open Advances', 'value' => (string) EmployeeLoan::query()->whereIn('status', ['pending', 'active'])->count(), 'note' => 'Requests or approved advances'],
                ['label' => 'Pending Approval', 'value' => (string) EmployeeLoan::query()->where('status', 'pending')->count(), 'note' => 'Awaiting approval'],
                ['label' => 'Active Advances', 'value' => (string) EmployeeLoan::query()->where('status', 'active')->count(), 'note' => 'Currently being repaid'],
                ['label' => 'Outstanding Amount', 'value' => number_format((float) EmployeeLoan::query()->whereIn('status', ['pending', 'active'])->sum('principal_amount'), 2), 'note' => 'Principal value currently open'],
            ],
            [
                [
                    'title' => 'Advance Register',
                    'description' => 'Latest employee advances and payout schedules.',
                    'rows' => $loans->map(function (EmployeeLoan $loan): array {
                        return [
                            'Reference' => $loan->loan_reference,
                            'Employee' => $loan->employee ? trim($loan->employee->first_name . ' ' . $loan->employee->last_name) : 'Unknown',
                            'Issued Date' => (string) $loan->issued_date,
                            'Installments' => (string) $loan->installments_count,
                            'Amount' => number_format((float) $loan->principal_amount, 2),
                            'Status' => ucfirst((string) $loan->status),
                        ];
                    })->all(),
                ],
            ],
            [
                ['label' => 'Loans Module', 'route' => 'loans.index'],
                ['label' => 'Payroll List', 'route' => 'payroll-runs.index'],
            ]
        );
    }

    public function salaryPayouts(): View
    {
        $runs = PayrollRun::query()
            ->withCount('items')
            ->orderByDesc('period_start')
            ->limit(8)
            ->get();

        $rows = $runs->map(function (PayrollRun $run): array {
            $items = PayrollItem::query()->where('payroll_run_id', $run->id)->get();

            return [
                'Period' => $run->payroll_month . '/' . $run->payroll_year,
                'Status' => ucfirst((string) $run->status),
                'Employees' => (string) $run->items_count,
                'Net Payable' => number_format((float) $items->sum('net_payable'), 2),
                'Paid Items' => (string) $items->where('payment_status', 'paid')->count(),
                'Pending Items' => (string) $items->where('payment_status', '!=', 'paid')->count(),
            ];
        })->all();

        return $this->renderModule(
            'Salary Payouts',
            'Payout readiness and payment completion across the latest payroll runs.',
            [
                ['label' => 'Payroll Runs', 'value' => (string) PayrollRun::query()->count(), 'note' => 'Runs generated so far'],
                ['label' => 'Approved Runs', 'value' => (string) PayrollRun::query()->where('status', 'approved')->count(), 'note' => 'Ready for payout'],
                ['label' => 'Paid Salary Items', 'value' => (string) PayrollItem::query()->where('payment_status', 'paid')->count(), 'note' => 'Completed salary payouts'],
                ['label' => 'Pending Salary Items', 'value' => (string) PayrollItem::query()->where('payment_status', '!=', 'paid')->count(), 'note' => 'Still awaiting payout'],
            ],
            [
                [
                    'title' => 'Latest Payout Runs',
                    'description' => 'Recent payroll runs with payment completion detail.',
                    'rows' => $rows,
                ],
            ],
            [
                ['label' => 'Payrolls', 'route' => 'payroll-runs.index'],
                ['label' => 'Payroll Report', 'route' => 'reports.payroll'],
            ]
        );
    }

    public function taxBenefits(): View
    {
        $activeDeductions = EmployeeDeduction::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->where('is_active', true)
            ->orderBy('deduction_type')
            ->get();

        $benefitRows = $activeDeductions
            ->groupBy('employee_id')
            ->map(function (Collection $deductions): array {
                /** @var EmployeeDeduction $first */
                $first = $deductions->first();

                return [
                    'Employee' => $first->employee ? trim($first->employee->first_name . ' ' . $first->employee->last_name) : 'Unknown',
                    'Code' => $first->employee?->employee_code ?? '-',
                    'Enabled Deductions' => $deductions->pluck('deduction_type')->implode(', '),
                    'Active Rules' => (string) $deductions->count(),
                ];
            })
            ->take(10)
            ->values()
            ->all();

        $pfEmployees = $activeDeductions->filter(function (EmployeeDeduction $deduction): bool {
            $type = strtolower((string) $deduction->deduction_type);

            return str_contains($type, 'pf') || str_contains($type, 'provident');
        })->pluck('employee_id')->unique()->count();

        $esiEmployees = $activeDeductions->filter(function (EmployeeDeduction $deduction): bool {
            $type = strtolower((string) $deduction->deduction_type);

            return str_contains($type, 'esi') || str_contains($type, 'insurance');
        })->pluck('employee_id')->unique()->count();

        return $this->renderModule(
            'Tax & Benefits',
            'Review employee-level tax, PF, ESI, and benefit deduction enablement from current payroll data.',
            [
                ['label' => 'Employees with Tax ID', 'value' => (string) Employee::query()->whereNotNull('tax_id')->where('tax_id', '!=', '')->count(), 'note' => 'Tax profile completed'],
                ['label' => 'PF Enabled', 'value' => (string) $pfEmployees, 'note' => 'Employees with active PF-style deductions'],
                ['label' => 'ESI Enabled', 'value' => (string) $esiEmployees, 'note' => 'Employees with active ESI or insurance deductions'],
                ['label' => 'YTD Tax Deducted', 'value' => number_format((float) PayrollItem::query()->sum('tax_deduction'), 2), 'note' => 'Across all generated payroll items'],
            ],
            [
                [
                    'title' => 'Benefit Enablement by Employee',
                    'description' => 'Active payroll deduction rules currently assigned to employees.',
                    'rows' => $benefitRows,
                ],
            ],
            [
                ['label' => 'Salary Templates', 'route' => 'salary-templates.index'],
                ['label' => 'Salary Payouts', 'route' => 'hrms.salary-payouts'],
            ]
        );
    }

    public function documentsPolicies(): View
    {
        $documents = EmployeeDocument::query()
            ->with(['employee:id,first_name,last_name,employee_code'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $policyRows = [
            ['Policy' => 'Code of Conduct', 'Owner' => 'HR', 'Review Cycle' => 'Annual', 'Status' => 'Active'],
            ['Policy' => 'Leave & Attendance', 'Owner' => 'HR Operations', 'Review Cycle' => 'Semi-Annual', 'Status' => 'Active'],
            ['Policy' => 'Payroll & Salary Disbursement', 'Owner' => 'Finance', 'Review Cycle' => 'Annual', 'Status' => 'Active'],
            ['Policy' => 'Document Retention', 'Owner' => 'Compliance', 'Review Cycle' => 'Annual', 'Status' => 'Draft Review'],
        ];

        return $this->renderModule(
            'Documents & Policies',
            'Employee document inventory and core policy coverage for audit and compliance tracking.',
            [
                ['label' => 'Employee Documents', 'value' => (string) EmployeeDocument::query()->count(), 'note' => 'Uploaded employee records'],
                ['label' => 'Verified Documents', 'value' => (string) EmployeeDocument::query()->where('verification_status', 'verified')->count(), 'note' => 'Documents marked verified'],
                ['label' => 'Expiring Soon', 'value' => (string) EmployeeDocument::query()->whereDate('expiry_date', '>=', now()->toDateString())->whereDate('expiry_date', '<=', now()->addDays(45)->toDateString())->count(), 'note' => 'Within the next 45 days'],
                ['label' => 'Policy Sets', 'value' => (string) count($policyRows), 'note' => 'Core policy groups tracked on this screen'],
            ],
            [
                [
                    'title' => 'Latest Employee Documents',
                    'description' => 'Recently uploaded documents and their verification state.',
                    'rows' => $documents->map(function (EmployeeDocument $document): array {
                        return [
                            'Employee' => $document->employee ? trim($document->employee->first_name . ' ' . $document->employee->last_name) : 'Unknown',
                            'Type' => (string) $document->document_type,
                            'Title' => (string) $document->title,
                            'Verification' => ucfirst((string) ($document->verification_status ?: 'pending')),
                            'Expiry Date' => $document->expiry_date ? (string) $document->expiry_date : '-',
                        ];
                    })->all(),
                ],
                [
                    'title' => 'Policy Register',
                    'description' => 'Core HR and payroll policy areas currently tracked for review.',
                    'rows' => $policyRows,
                ],
            ],
            [
                ['label' => 'Onboarding', 'route' => 'hrms.onboarding'],
                ['label' => 'Settings', 'route' => 'settings.edit'],
            ]
        );
    }

    /**
     * @param  array<int, array{label:string, value:string, note:string}>  $stats
     * @param  array<int, array{title:string, description:string, rows:array<int, array<string, string>>}>  $sections
     * @param  array<int, array{label:string, route:string}>  $quickLinks
     */
    private function renderModule(string $title, string $summary, array $stats, array $sections, array $quickLinks): View
    {
        return view('hr.hrms.module', [
            'title' => $title,
            'summary' => $summary,
            'stats' => $stats,
            'sections' => $sections,
            'quickLinks' => $quickLinks,
        ]);
    }
}