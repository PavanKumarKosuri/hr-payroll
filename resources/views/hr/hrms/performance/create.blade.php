@extends('layouts.backend')
@section('title', 'Add Performance Review')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-plus"></i> Add Performance Review</h1>
        <a href="{{ route('hrms.performance') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:30px; max-width:760px;">
                    <form method="POST" action="{{ route('hrms.performance.store') }}">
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
                                <label class="form-label">Reviewer</label>
                                <select name="reviewer_employee_id" class="form-control js-example-basic-single">
                                    <option value="">Select Reviewer</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ (string) old('reviewer_employee_id') === (string) $employee->id ? 'selected' : '' }}>
                                            {{ trim($employee->first_name . ' ' . $employee->last_name) }} ({{ $employee->employee_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label"><strong>Review Period *</strong></label>
                                <input type="text" name="review_period" value="{{ old('review_period', now()->format('Y') . ' H1') }}" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label"><strong>Review Date *</strong></label>
                                <input type="date" name="review_date" value="{{ old('review_date', now()->format('Y-m-d')) }}" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label"><strong>Status *</strong></label>
                                <select name="status" class="form-control" required>
                                    @foreach(['draft','submitted','acknowledged'] as $status)
                                        <option value="{{ $status }}" {{ old('status', 'submitted') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Attendance Score</label>
                                <input type="number" step="0.01" min="0" max="5" name="attendance_score" value="{{ old('attendance_score') }}" class="form-control">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Goal Score</label>
                                <input type="number" step="0.01" min="0" max="5" name="goal_score" value="{{ old('goal_score') }}" class="form-control">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Behavior Score</label>
                                <input type="number" step="0.01" min="0" max="5" name="behavior_score" value="{{ old('behavior_score') }}" class="form-control">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Overall Score</label>
                                <input type="number" step="0.01" min="0" max="5" name="overall_score" value="{{ old('overall_score') }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="3">{{ old('remarks') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-custom"><i class="icon-check"></i> Save Review</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection