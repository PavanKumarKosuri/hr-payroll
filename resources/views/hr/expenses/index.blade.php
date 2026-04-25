@extends('layouts.backend')
@section('title', 'Expense Claims')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-tag"></i> Expense Claims</h1>
        <a href="{{ route('expenses.create') }}" class="btn btn-custom"><i class="icon-plus"></i> Submit Expense</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-2">
                            <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Search...">
                        </div>
                        @if($isHr)
                        <div class="col-md-2">
                            <select name="employee_id" class="form-control">
                                <option value="0">All Employees</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ $filters['employee_id'] === $emp->id ? 'selected' : '' }}>
                                        {{ trim($emp->first_name . ' ' . $emp->last_name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @endif
                        <div class="col-md-2">
                            <select name="category" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ $filters['category'] === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                @foreach(['submitted','approved','rejected','paid'] as $st)
                                    <option value="{{ $st }}" {{ $filters['status'] === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="from_date" value="{{ $filters['from_date'] }}" class="form-control" placeholder="From">
                        </div>
                        <div class="col-md-2">
                            <input type="date" name="to_date" value="{{ $filters['to_date'] }}" class="form-control" placeholder="To">
                        </div>
                        <div class="col-md-12 d-flex gap-2 mt-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('expenses.index') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Ref No</th>
                                    <th>Employee</th>
                                    <th>Category</th>
                                    <th>Vendor</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    @if($isHr)<th>Actions</th>@endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->expense_number }}</td>
                                        <td>{{ trim(($expense->employee->first_name ?? '') . ' ' . ($expense->employee->last_name ?? '')) ?: '-' }}</td>
                                        <td>{{ $expense->category }}</td>
                                        <td>{{ $expense->vendor ?: '-' }}</td>
                                        <td>{{ $expense->expense_date }}</td>
                                        <td>{{ number_format((float)$expense->amount, 2) }}</td>
                                        <td>
                                            @php $color = match($expense->status) { 'approved' => 'primary', 'paid' => 'success', 'rejected' => 'danger', default => 'warning' } @endphp
                                            <span class="badge bg-{{ $color }}">{{ ucfirst($expense->status) }}</span>
                                        </td>
                                        @if($isHr)
                                        <td class="action-buttons">
                                            @if($expense->status === 'submitted')
                                                <form method="POST" action="{{ route('expenses.approve', $expense) }}" style="display:inline;" onsubmit="return confirm('Approve expense?')">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" title="Approve"><i class="icon-check"></i></button>
                                                </form>
                                                <form method="POST" action="{{ route('expenses.reject', $expense) }}" style="display:inline;" onsubmit="return confirm('Reject expense?')">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" title="Reject"><i class="icon-close"></i></button>
                                                </form>
                                            @elseif($expense->status === 'approved')
                                                <form method="POST" action="{{ route('expenses.mark-paid', $expense) }}" style="display:inline;">
                                                    @csrf @method('PATCH')
                                                    <button type="submit" title="Mark Paid"><i class="icon-credit-card"></i></button>
                                                </form>
                                            @endif
                                        </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr><td colspan="{{ $isHr ? 8 : 7 }}" class="text-center">No expenses found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $expenses->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
