@extends('layouts.backend')
@section('title', 'Loan Details')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-credit-card"></i> Loan: {{ $loan->loan_reference }}</h1>
        <a href="{{ route('loans.index') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4">
                    <div class="card p-4">
                        <h5>Loan Summary</h5>
                        <table class="table table-sm">
                            <tr><th>Employee</th><td>{{ trim(($loan->employee->first_name ?? '') . ' ' . ($loan->employee->last_name ?? '')) }} ({{ $loan->employee->employee_code ?? '' }})</td></tr>
                            <tr><th>Reference</th><td>{{ $loan->loan_reference }}</td></tr>
                            <tr><th>Principal</th><td>{{ number_format((float)$loan->principal_amount, 2) }}</td></tr>
                            <tr><th>Interest Rate</th><td>{{ $loan->interest_rate_percent }}%</td></tr>
                            <tr><th>Installments</th><td>{{ $loan->installment_count }}</td></tr>
                            <tr><th>Monthly EMI</th><td>{{ number_format((float)$loan->installment_amount, 2) }}</td></tr>
                            <tr><th>Issue Date</th><td>{{ $loan->issued_date }}</td></tr>
                            <tr><th>Status</th><td>
                                @php $color = match($loan->status) { 'active' => 'success', 'closed' => 'secondary', 'rejected' => 'danger', default => 'warning' } @endphp
                                <span class="badge bg-{{ $color }}">{{ ucfirst($loan->status) }}</span>
                            </td></tr>
                        </table>
                        @if($loan->status === 'pending')
                            <form method="POST" action="{{ route('loans.approve', $loan) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-success btn-sm w-100">Approve Loan</button>
                            </form>
                        @endif
                        @if($loan->remarks)
                            <p class="mt-2 text-muted"><strong>Remarks:</strong> {{ $loan->remarks }}</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card no-border">
                        <div class="content_wrapper" style="padding:20px;">
                            <h5>Installment Schedule</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Due Date</th>
                                            <th>Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Paid Date</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($loan->installments as $installment)
                                            <tr>
                                                <td>{{ $installment->installment_no }}</td>
                                                <td>{{ $installment->due_date }}</td>
                                                <td>{{ number_format((float)$installment->amount, 2) }}</td>
                                                <td>{{ number_format((float)$installment->paid_amount, 2) }}</td>
                                                <td>{{ $installment->paid_date ?? '-' }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $installment->status === 'paid' ? 'success' : ($installment->status === 'overdue' ? 'danger' : 'warning') }}">
                                                        {{ ucfirst($installment->status) }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($installment->status === 'pending' && $loan->status === 'active')
                                                        <button type="button" class="btn btn-sm btn-outline-success"
                                                            onclick="document.getElementById('pay-form-{{ $installment->id }}').style.display='block'">Pay</button>
                                                        <form id="pay-form-{{ $installment->id }}" method="POST"
                                                            action="{{ route('loan-installments.pay', $installment) }}" style="display:none; margin-top:5px;">
                                                            @csrf @method('PATCH')
                                                            <input type="date" name="paid_date" value="{{ now()->format('Y-m-d') }}" class="form-control form-control-sm mb-1" required>
                                                            <input type="number" name="paid_amount" value="{{ $installment->amount }}" step="0.01" class="form-control form-control-sm mb-1" required>
                                                            <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
