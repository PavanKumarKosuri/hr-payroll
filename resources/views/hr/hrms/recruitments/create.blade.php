@extends('layouts.backend')
@section('title', 'Add Recruitment Opening')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-plus"></i> Add Recruitment Opening</h1>
        <a href="{{ route('hrms.recruitments') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:30px; max-width:700px;">
                    <form method="POST" action="{{ route('hrms.recruitments.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Position Title *</strong></label>
                                <input type="text" name="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Department</strong></label>
                                <select name="department_id" class="form-control">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ (string) old('department_id') === (string) $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label"><strong>Employment Type *</strong></label>
                                <select name="employment_type" class="form-control" required>
                                    @foreach(['full-time','part-time','contract'] as $type)
                                        <option value="{{ $type }}" {{ old('employment_type', 'full-time') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label"><strong>Openings *</strong></label>
                                <input type="number" name="openings" value="{{ old('openings', 1) }}" class="form-control @error('openings') is-invalid @enderror" min="1" required>
                                @error('openings')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label"><strong>Status *</strong></label>
                                <select name="status" class="form-control" required>
                                    @foreach(['open','interviewing','offer','closed'] as $status)
                                        <option value="{{ $status }}" {{ old('status', 'open') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Hiring Manager</label>
                                <select name="hiring_manager_employee_id" class="form-control js-example-basic-single">
                                    <option value="">Select Manager</option>
                                    @foreach($managers as $manager)
                                        <option value="{{ $manager->id }}" {{ (string) old('hiring_manager_employee_id') === (string) $manager->id ? 'selected' : '' }}>
                                            {{ trim($manager->first_name . ' ' . $manager->last_name) }} ({{ $manager->employee_code }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Target Start Date</label>
                                <input type="date" name="target_start_date" value="{{ old('target_start_date') }}" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-custom"><i class="icon-check"></i> Save Opening</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection