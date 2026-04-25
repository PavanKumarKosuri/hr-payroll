<?php

namespace App\Modules\Hrms\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\OnboardingTask;
use App\Models\PerformanceReview;
use App\Models\RecruitmentOpening;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HrmsOperationsController extends Controller
{
    public function recruitments(Request $request): View
    {
        $filters = [
            'status' => (string) $request->input('status', ''),
            'department_id' => (int) $request->input('department_id', 0),
            'per_page' => max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        $openings = RecruitmentOpening::query()
            ->with(['department:id,name', 'hiringManager:id,first_name,last_name,employee_code'])
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['department_id'] > 0, fn ($query) => $query->where('department_id', $filters['department_id']))
            ->orderByDesc('created_at')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.hrms.recruitments.index', [
            'openings' => $openings,
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'filters' => $filters,
        ]);
    }

    public function recruitmentsCreate(): View
    {
        return view('hr.hrms.recruitments.create', [
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'managers' => Employee::query()->where('employment_status', 'active')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']),
        ]);
    }

    public function recruitmentsStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'department_id' => ['nullable', 'exists:departments,id'],
            'hiring_manager_employee_id' => ['nullable', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:160'],
            'employment_type' => ['required', 'string', 'max:40'],
            'openings' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:open,interviewing,offer,closed'],
            'target_start_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        RecruitmentOpening::query()->create($validated);

        return redirect()->route('hrms.recruitments')->with('success', 'Recruitment opening created.');
    }

    public function onboarding(Request $request): View
    {
        $filters = [
            'status' => (string) $request->input('status', ''),
            'employee_id' => (int) $request->input('employee_id', 0),
            'per_page' => max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        $tasks = OnboardingTask::query()
            ->with(['employee:id,first_name,last_name,employee_code', 'assignee:id,first_name,last_name,employee_code'])
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['employee_id'] > 0, fn ($query) => $query->where('employee_id', $filters['employee_id']))
            ->orderBy('status')
            ->orderBy('due_date')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.hrms.onboarding.index', [
            'tasks' => $tasks,
            'employees' => Employee::query()->where('employment_status', 'active')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']),
            'filters' => $filters,
        ]);
    }

    public function onboardingCreate(): View
    {
        $employees = Employee::query()
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'employee_code']);

        return view('hr.hrms.onboarding.create', [
            'employees' => $employees,
        ]);
    }

    public function onboardingStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'assigned_to_employee_id' => ['nullable', 'exists:employees,id'],
            'title' => ['required', 'string', 'max:180'],
            'task_type' => ['required', 'string', 'max:80'],
            'due_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,in_progress,completed'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($validated['status'] === 'completed') {
            $validated['completed_at'] = now();
        }

        OnboardingTask::query()->create($validated);

        return redirect()->route('hrms.onboarding')->with('success', 'Onboarding task created.');
    }

    public function performance(Request $request): View
    {
        $filters = [
            'status' => (string) $request->input('status', ''),
            'employee_id' => (int) $request->input('employee_id', 0),
            'per_page' => max(10, min(100, (int) $request->input('per_page', 20))),
        ];

        $reviews = PerformanceReview::query()
            ->with(['employee:id,first_name,last_name,employee_code,department_id', 'employee.department:id,name', 'reviewer:id,first_name,last_name,employee_code'])
            ->when($filters['status'] !== '', fn ($query) => $query->where('status', $filters['status']))
            ->when($filters['employee_id'] > 0, fn ($query) => $query->where('employee_id', $filters['employee_id']))
            ->orderByDesc('review_date')
            ->paginate($filters['per_page'])
            ->withQueryString();

        return view('hr.hrms.performance.index', [
            'reviews' => $reviews,
            'employees' => Employee::query()->where('employment_status', 'active')->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'employee_code']),
            'filters' => $filters,
        ]);
    }

    public function performanceCreate(): View
    {
        $employees = Employee::query()
            ->where('employment_status', 'active')
            ->orderBy('first_name')
            ->get(['id', 'first_name', 'last_name', 'employee_code']);

        return view('hr.hrms.performance.create', [
            'employees' => $employees,
        ]);
    }

    public function performanceStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'reviewer_employee_id' => ['nullable', 'exists:employees,id'],
            'review_period' => ['required', 'string', 'max:40'],
            'review_date' => ['required', 'date'],
            'attendance_score' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'goal_score' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'behavior_score' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'overall_score' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'status' => ['required', 'in:draft,submitted,acknowledged'],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        if (empty($validated['overall_score'])) {
            $parts = array_filter([
                $validated['attendance_score'] ?? null,
                $validated['goal_score'] ?? null,
                $validated['behavior_score'] ?? null,
            ], fn ($value) => $value !== null);

            if ($parts !== []) {
                $validated['overall_score'] = round(array_sum($parts) / count($parts), 2);
            }
        }

        PerformanceReview::query()->create($validated);

        return redirect()->route('hrms.performance')->with('success', 'Performance review created.');
    }
}