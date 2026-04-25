<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeDeduction;
use App\Models\EmployeeDocument;
use App\Models\EmployeeExitRecord;
use App\Models\EmployeeStatusHistory;
use App\Models\OnboardingTask;
use App\Models\PerformanceReview;
use App\Models\RecruitmentOpening;
use Illuminate\Database\Seeder;

class HrmsModuleSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::query()->where('employment_status', 'active')->orderBy('id')->get();
        $departments = Department::query()->orderBy('id')->get();

        if ($employees->isEmpty() || $departments->isEmpty()) {
            return;
        }

        foreach ($departments as $index => $department) {
            $manager = $employees[$index % $employees->count()];
            RecruitmentOpening::query()->firstOrCreate(
                [
                    'department_id' => $department->id,
                    'title' => $department->name . ' Associate',
                ],
                [
                    'hiring_manager_employee_id' => $manager->id,
                    'employment_type' => $index % 3 === 0 ? 'contract' : 'full-time',
                    'openings' => ($index % 4) + 1,
                    'status' => ['open', 'interviewing', 'offer', 'closed'][$index % 4],
                    'target_start_date' => now()->addDays(($index + 1) * 10)->toDateString(),
                    'notes' => 'Auto-seeded recruitment opening for staffing coverage.',
                ]
            );
        }

        foreach ($employees->take(24) as $index => $employee) {
            $assignee = $employees[($index + 1) % $employees->count()];

            OnboardingTask::query()->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'title' => 'Complete document verification',
                ],
                [
                    'assigned_to_employee_id' => $assignee->id,
                    'task_type' => 'documentation',
                    'due_date' => now()->addDays(7 + $index)->toDateString(),
                    'status' => ['pending', 'in_progress', 'completed'][$index % 3],
                    'completed_at' => $index % 3 === 2 ? now()->subDays(2) : null,
                    'notes' => 'Seeded onboarding documentation checklist task.',
                ]
            );

            OnboardingTask::query()->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'title' => 'Payroll profile setup',
                ],
                [
                    'assigned_to_employee_id' => $assignee->id,
                    'task_type' => 'payroll-setup',
                    'due_date' => now()->addDays(10 + $index)->toDateString(),
                    'status' => ['pending', 'in_progress', 'completed'][($index + 1) % 3],
                    'completed_at' => ($index + 1) % 3 === 2 ? now()->subDay() : null,
                    'notes' => 'Seeded onboarding payroll setup task.',
                ]
            );
        }

        foreach ($employees->take(20) as $index => $employee) {
            $reviewer = $employees[($index + 2) % $employees->count()];
            $attendance = round(3.2 + (($index % 7) * 0.2), 2);
            $goal = round(3.1 + (($index % 6) * 0.25), 2);
            $behavior = round(3.3 + (($index % 5) * 0.2), 2);

            PerformanceReview::query()->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'review_period' => now()->format('Y') . ' H1',
                ],
                [
                    'reviewer_employee_id' => $reviewer->id,
                    'review_date' => now()->subDays(15 + $index)->toDateString(),
                    'attendance_score' => $attendance,
                    'goal_score' => $goal,
                    'behavior_score' => $behavior,
                    'overall_score' => round(($attendance + $goal + $behavior) / 3, 2),
                    'status' => ['submitted', 'acknowledged', 'draft'][$index % 3],
                    'remarks' => 'Seeded performance review entry for module testing.',
                ]
            );
        }

        foreach ($employees->take(20) as $index => $employee) {
            EmployeeDocument::query()->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'title' => 'Government ID Card',
                ],
                [
                    'document_type' => 'id',
                    'document_number' => 'ID-' . str_pad((string) $employee->id, 6, '0', STR_PAD_LEFT),
                    'file_path' => 'assets/uploads/settings/sample_document_' . $employee->id . '.pdf',
                    'file_mime' => 'application/pdf',
                    'file_size' => 102400,
                    'issued_date' => now()->subYears(3)->toDateString(),
                    'expiry_date' => now()->addYears(2)->toDateString(),
                    'verification_status' => $index % 4 === 0 ? 'pending' : 'verified',
                    'uploaded_by' => $employee->user_id,
                ]
            );

            EmployeeStatusHistory::query()->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'status_from' => 'probation',
                    'status_to' => 'active',
                    'effective_date' => $employee->date_of_joining ?? now()->subMonths(8)->toDateString(),
                ],
                [
                    'reason' => 'Probation complete',
                    'comments' => 'Auto-seeded lifecycle history for reporting.',
                    'changed_by' => $employee->user_id,
                ]
            );

            EmployeeDeduction::query()->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'deduction_type' => 'PF',
                ],
                [
                    'calculation_type' => 'percentage',
                    'amount' => 12,
                    'effective_from' => now()->startOfYear()->toDateString(),
                    'frequency' => 'monthly',
                    'reason' => 'Provident fund contribution',
                    'comments' => 'Seeded PF enablement',
                    'is_active' => true,
                ]
            );

            if ($index % 2 === 0) {
                EmployeeDeduction::query()->firstOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'deduction_type' => 'ESI',
                    ],
                    [
                        'calculation_type' => 'percentage',
                        'amount' => 1.75,
                        'effective_from' => now()->startOfYear()->toDateString(),
                        'frequency' => 'monthly',
                        'reason' => 'Employee state insurance',
                        'comments' => 'Seeded ESI enablement',
                        'is_active' => true,
                    ]
                );
            }
        }

        $exitEmployees = $employees->whereIn('employment_status', ['resigned', 'terminated'])->take(5);
        if ($exitEmployees->isEmpty()) {
            $exitEmployees = $employees->take(5);
        }

        foreach ($exitEmployees as $employee) {
            EmployeeExitRecord::query()->firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'exit_type' => 'resignation',
                ],
                [
                    'notice_date' => now()->subMonths(2)->toDateString(),
                    'last_working_day' => now()->subMonth()->toDateString(),
                    'exit_date' => now()->subMonth()->toDateString(),
                    'reason' => 'Personal',
                    'remarks' => 'Seeded exit record for lifecycle reports.',
                    'settlement_status' => 'completed',
                    'approved_by' => $employee->user_id,
                    'approved_at' => now()->subMonth(),
                ]
            );
        }
    }
}