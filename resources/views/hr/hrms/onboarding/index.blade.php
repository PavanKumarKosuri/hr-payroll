@extends('layouts.backend')
@section('title', 'Onboarding Tasks')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-check"></i> Onboarding Tasks</h1>
        <a href="{{ route('hrms.onboarding.create') }}" class="btn btn-custom"><i class="icon-plus"></i> Add Task</a>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-4">
                            <select name="employee_id" class="form-control">
                                <option value="0">All Employees</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ $filters['employee_id'] === $employee->id ? 'selected' : '' }}>
                                        {{ trim($employee->first_name . ' ' . $employee->last_name) }} ({{ $employee->employee_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['pending','in_progress','completed'] as $status)
                                    <option value="{{ $status }}" {{ $filters['status'] === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('hrms.onboarding') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Task</th>
                                    <th>Type</th>
                                    <th>Assignee</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tasks as $task)
                                    <tr>
                                        <td>{{ $task->employee ? trim($task->employee->first_name . ' ' . $task->employee->last_name) : '-' }}</td>
                                        <td>{{ $task->title }}</td>
                                        <td>{{ ucfirst($task->task_type) }}</td>
                                        <td>{{ $task->assignee ? trim($task->assignee->first_name . ' ' . $task->assignee->last_name) : '-' }}</td>
                                        <td>{{ $task->due_date?->format('Y-m-d') ?? '-' }}</td>
                                        <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">No onboarding tasks found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $tasks->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection