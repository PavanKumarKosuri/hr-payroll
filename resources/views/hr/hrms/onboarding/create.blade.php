@extends('layouts.backend')
@section('title', 'Add Onboarding Task')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-plus"></i> Add Onboarding Task</h1>
        <a href="{{ route('hrms.onboarding') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:30px; max-width:700px;">
                    <form method="POST" action="{{ route('hrms.onboarding.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Employee *</strong></label>
                                <select name="employee_id" class="form-control js-example-basic-single" required>
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ (string) old('employee_id') === (string) $employee->id ? 'selected' : '' }}>
                                            {{ trim($employee->first_name . ' ' . $employee->last_name) }} ({{ $employee->employee_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Assign To</label>
                                <select name="assigned_to_employee_id" class="form-control js-example-basic-single">
                                    <option value="">Select Assignee</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ (string) old('assigned_to_employee_id') === (string) $employee->id ? 'selected' : '' }}>
                                            {{ trim($employee->first_name . ' ' . $employee->last_name) }} ({{ $employee->employee_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Task Title *</strong></label>
                                <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label"><strong>Task Type *</strong></label>
                                <select name="task_type" class="form-control" required>
                                    @foreach(['documentation','it-access','orientation','payroll-setup','general'] as $type)
                                        <option value="{{ $type }}" {{ old('task_type', 'general') === $type ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $type)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label"><strong>Status *</strong></label>
                                <select name="status" class="form-control" required>
                                    @foreach(['pending','in_progress','completed'] as $status)
                                        <option value="{{ $status }}" {{ old('status', 'pending') === $status ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Due Date</label>
                                <input type="date" name="due_date" value="{{ old('due_date') }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-custom"><i class="icon-check"></i> Save Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection