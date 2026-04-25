@extends('layouts.backend')
@section('title', 'Performance Reviews')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-graph"></i> Performance Reviews</h1>
        <a href="{{ route('hrms.performance.create') }}" class="btn btn-custom"><i class="icon-plus"></i> Add Review</a>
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
                                @foreach(['draft','submitted','acknowledged'] as $status)
                                    <option value="{{ $status }}" {{ $filters['status'] === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('hrms.performance') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Department</th>
                                    <th>Reviewer</th>
                                    <th>Period</th>
                                    <th>Review Date</th>
                                    <th>Overall Score</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reviews as $review)
                                    <tr>
                                        <td>{{ $review->employee ? trim($review->employee->first_name . ' ' . $review->employee->last_name) : '-' }}</td>
                                        <td>{{ $review->employee?->department?->name ?? '-' }}</td>
                                        <td>{{ $review->reviewer ? trim($review->reviewer->first_name . ' ' . $review->reviewer->last_name) : '-' }}</td>
                                        <td>{{ $review->review_period }}</td>
                                        <td>{{ $review->review_date?->format('Y-m-d') ?? '-' }}</td>
                                        <td>{{ $review->overall_score ?? '-' }}</td>
                                        <td><span class="badge bg-secondary">{{ ucfirst($review->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center">No performance reviews found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $reviews->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection