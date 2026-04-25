@extends('layouts.backend')
@section('title', 'Employee Report')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-people"></i> Employee Report</h1>
        <a href="{{ route('reports.employee.export') }}" class="btn btn-custom-default"><i class="icon-cloud-download"></i> Export CSV</a>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-3">
                            <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Search name, code, email...">
                        </div>
                        <div class="col-md-2">
                            <select name="department_id" class="form-control">
                                <option value="0">All Departments</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ $filters['department_id'] === $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['active','inactive','terminated','resigned'] as $st)
                                    <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('reports.employee') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Salary Grade</th>
                                    <th>Joining Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees as $emp)
                                    <tr>
                                        <td>{{ $emp->employee_code }}</td>
                                        <td>{{ trim($emp->first_name . ' ' . $emp->last_name) }}</td>
                                        <td>{{ $emp->work_email ?? '-' }}</td>
                                        <td>{{ $emp->department?->name ?? '-' }}</td>
                                        <td>{{ $emp->designation?->name ?? '-' }}</td>
                                        <td>{{ $emp->salaryGrade?->grade_name ?? '-' }}</td>
                                        <td>{{ $emp->joining_date ?? '-' }}</td>
                                        <td><span class="badge bg-{{ $emp->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($emp->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center">No employees found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $employees->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
