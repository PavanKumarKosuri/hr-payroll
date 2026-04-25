@extends('layouts.backend')
@section('title', 'Payroll Run Details')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-wallet"></i> Payroll — {{ $run->period_label ?? $run->period_start }}</h1>
        <a href="{{ route('payroll-runs.index') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">

            {{-- Summary Cards --}}
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h5>Gross Total</h5>
                        <h3 class="text-primary">{{ number_format((float)$run->gross_total, 2) }}</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h5>Total Deductions</h5>
                        <h3 class="text-danger">{{ number_format((float)$run->deduction_total, 2) }}</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h5>Net Payable</h5>
                        <h3 class="text-success">{{ number_format((float)$run->net_total, 2) }}</h3>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h5>Status</h5>
                        @php $color = match($run->status) { 'paid' => 'success', 'approved' => 'primary', 'generated' => 'info', default => 'secondary' } @endphp
                        <span class="badge bg-{{ $color }} fs-6">{{ ucfirst($run->status) }}</span>
                        <div class="mt-2">
                            @if($run->status === 'generated')
                                <form method="POST" action="{{ route('payroll-runs.approve', $run) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-primary">Approve</button>
                                </form>
                            @elseif($run->status === 'approved')
                                <form method="POST" action="{{ route('payroll-runs.mark-paid', $run) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-success">Mark Paid</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-4">
                            <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Search employee...">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Code</th>
                                    <th>Department</th>
                                    <th>Basic</th>
                                    <th>Allowances</th>
                                    <th>Bonus</th>
                                    <th>Deductions</th>
                                    <th>Net Payable</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    @php $emp = $item->employee @endphp
                                    <tr>
                                        <td>{{ trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) }}</td>
                                        <td>{{ $emp->employee_code ?? '-' }}</td>
                                        <td>{{ $emp->department?->name ?? '-' }}</td>
                                        <td>{{ number_format((float)$item->basic_salary, 2) }}</td>
                                        <td>{{ number_format((float)$item->allowance_total, 2) }}</td>
                                        <td>{{ number_format((float)$item->bonus_total, 2) }}</td>
                                        <td class="text-danger">{{ number_format((float)$item->total_deduction, 2) }}</td>
                                        <td><strong>{{ number_format((float)$item->net_payable, 2) }}</strong></td>
                                        <td><span class="badge bg-{{ $item->payment_status === 'paid' ? 'success' : ($item->payment_status === 'approved' ? 'primary' : 'secondary') }}">{{ ucfirst($item->payment_status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="text-center">No payroll items found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $items->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
