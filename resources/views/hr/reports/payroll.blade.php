@extends('layouts.backend')
@section('title', 'Payroll Report')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-wallet"></i> Payroll Report</h1>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-2">
                            <input type="number" name="year" value="{{ $filters['year'] }}" class="form-control" placeholder="Year" min="2020" max="2100">
                        </div>
                        <div class="col-md-2">
                            <select name="month" class="form-control">
                                <option value="0">All Months</option>
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ $filters['month'] === $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create(null, $m)->format('F') }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['draft','generated','approved','paid'] as $st)
                                    <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('reports.payroll') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Period</th>
                                    <th>Employees</th>
                                    <th>Gross Total</th>
                                    <th>Total Deductions</th>
                                    <th>Net Payable</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($runs as $run)
                                    <tr>
                                        <td>{{ $run->period_label ?? $run->period_start }}</td>
                                        <td>{{ $run->items_count }}</td>
                                        <td>{{ number_format((float)$run->gross_total, 2) }}</td>
                                        <td class="text-danger">{{ number_format((float)$run->deduction_total, 2) }}</td>
                                        <td><strong>{{ number_format((float)$run->net_total, 2) }}</strong></td>
                                        <td>
                                            @php $color = match($run->status) { 'paid' => 'success', 'approved' => 'primary', 'generated' => 'info', default => 'secondary' } @endphp
                                            <span class="badge bg-{{ $color }}">{{ ucfirst($run->status) }}</span>
                                        </td>
                                        <td><a href="{{ route('payroll-runs.show', $run) }}" class="btn btn-sm btn-outline-primary">View Details</a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center">No payroll records found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $runs->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
