@extends('layouts.backend')
@section('title', 'Attendance Report')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-chart"></i> Attendance Report</h1>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-3">
                            <select name="employee_id" class="form-control js-example-basic-single">
                                <option value="0">All Employees</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ $filters['employee_id'] === $emp->id ? 'selected' : '' }}>
                                        {{ trim($emp->first_name . ' ' . $emp->last_name) }} ({{ $emp->employee_code }})
                                    </option>
                                @endforeach
                            </select>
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
                            <input type="date" name="from_date" value="{{ $filters['from_date'] }}" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="to_date" value="{{ $filters['to_date'] }}" class="form-control">
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('reports.attendance') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Code</th>
                                    <th>Department</th>
                                    <th>Clock In</th>
                                    <th>Clock Out</th>
                                    <th>Hours</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                    @php $emp = $log->employee @endphp
                                    <tr>
                                        <td>{{ $log->attendance_date }}</td>
                                        <td>{{ trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) }}</td>
                                        <td>{{ $emp->employee_code ?? '-' }}</td>
                                        <td>{{ $emp->department?->name ?? '-' }}</td>
                                        <td>{{ $log->clock_in ?? '-' }}</td>
                                        <td>{{ $log->clock_out ?? '-' }}</td>
                                        <td>{{ $log->total_hours ? number_format((float)$log->total_hours, 2) : '-' }}</td>
                                        <td><span class="badge bg-{{ ($log->status ?? 'present') === 'present' ? 'success' : 'secondary' }}">{{ ucfirst($log->status ?? 'present') }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="8" class="text-center">No attendance records found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $logs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
