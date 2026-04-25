@extends('layouts.backend')
@section('title', 'Recruitments')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-briefcase"></i> Recruitments</h1>
        <a href="{{ route('hrms.recruitments.create') }}" class="btn btn-custom"><i class="icon-plus"></i> Add Opening</a>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-3">
                            <select name="department_id" class="form-control">
                                <option value="0">All Departments</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" {{ $filters['department_id'] === $department->id ? 'selected' : '' }}>{{ $department->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['open','interviewing','offer','closed'] as $status)
                                    <option value="{{ $status }}" {{ $filters['status'] === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('hrms.recruitments') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Department</th>
                                    <th>Employment Type</th>
                                    <th>Openings</th>
                                    <th>Manager</th>
                                    <th>Target Start</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($openings as $opening)
                                    <tr>
                                        <td>{{ $opening->title }}</td>
                                        <td>{{ $opening->department?->name ?? '-' }}</td>
                                        <td>{{ ucfirst($opening->employment_type) }}</td>
                                        <td>{{ $opening->openings }}</td>
                                        <td>{{ $opening->hiringManager ? trim($opening->hiringManager->first_name . ' ' . $opening->hiringManager->last_name) : '-' }}</td>
                                        <td>{{ $opening->target_start_date?->format('Y-m-d') ?? '-' }}</td>
                                        <td><span class="badge bg-info">{{ ucfirst($opening->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center">No recruitment openings found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $openings->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection