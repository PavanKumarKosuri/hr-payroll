@extends('layouts.backend')
@section('title', 'Employee Loans')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-credit-card"></i> Employee Loans</h1>
        <a href="{{ route('loans.create') }}" class="btn btn-custom"><i class="icon-plus"></i> Add Loan</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-3">
                            <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Search reference or employee...">
                        </div>
                        <div class="col-md-2">
                            <select name="employee_id" class="form-control">
                                <option value="0">All Employees</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ $filters['employee_id'] === $emp->id ? 'selected' : '' }}>
                                        {{ trim($emp->first_name . ' ' . $emp->last_name) }} ({{ $emp->employee_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['pending','active','closed','rejected'] as $st)
                                    <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('loans.index') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Employee</th>
                                    <th>Principal</th>
                                    <th>Interest %</th>
                                    <th>Installments</th>
                                    <th>Monthly EMI</th>
                                    <th>Issued Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($loans as $loan)
                                    @php $emp = $loan->employee @endphp
                                    <tr>
                                        <td>{{ $loan->loan_reference }}</td>
                                        <td>{{ trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) }} <small class="text-muted">{{ $emp->employee_code ?? '' }}</small></td>
                                        <td>{{ number_format((float)$loan->principal_amount, 2) }}</td>
                                        <td>{{ $loan->interest_rate_percent }}%</td>
                                        <td>{{ $loan->installment_count }}</td>
                                        <td>{{ number_format((float)$loan->installment_amount, 2) }}</td>
                                        <td>{{ $loan->issued_date }}</td>
                                        <td>
                                            @php $color = match($loan->status) { 'active' => 'success', 'closed' => 'secondary', 'rejected' => 'danger', default => 'warning' } @endphp
                                            <span class="badge bg-{{ $color }}">{{ ucfirst($loan->status) }}</span>
                                        </td>
                                        <td class="action-buttons">
                                            <a href="{{ route('loans.show', $loan) }}" title="View"><i class="icon-eye"></i></a>
                                            @if($loan->status === 'pending')
                                                <form method="POST" action="{{ route('loans.approve', $loan) }}" style="display:inline;" onsubmit="return confirm('Approve this loan?')">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" title="Approve"><i class="icon-check"></i></button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" class="text-center">No loans found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $loans->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
