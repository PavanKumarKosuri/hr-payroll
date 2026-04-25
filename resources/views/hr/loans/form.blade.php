@extends('layouts.backend')
@section('title', 'Add Loan')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-credit-card"></i> Add Employee Loan</h1>
        <a href="{{ route('loans.index') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:30px; max-width:600px;">
                    <form method="POST" action="{{ route('loans.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label"><strong>Employee *</strong></label>
                            <select name="employee_id" class="form-control js-example-basic-single @error('employee_id') is-invalid @enderror" required>
                                <option value="">Select Employee</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>
                                        {{ trim($emp->first_name . ' ' . $emp->last_name) }} ({{ $emp->employee_code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Principal Amount *</strong></label>
                                <input type="number" step="0.01" name="principal_amount" value="{{ old('principal_amount') }}" class="form-control @error('principal_amount') is-invalid @enderror" required min="1">
                                @error('principal_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Interest Rate %</label>
                                <input type="number" step="0.01" name="interest_rate_percent" value="{{ old('interest_rate_percent', 0) }}" class="form-control" min="0" max="100">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Number of Installments *</strong></label>
                                <input type="number" name="installment_count" value="{{ old('installment_count', 12) }}" class="form-control @error('installment_count') is-invalid @enderror" required min="1" max="360">
                                @error('installment_count')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Issue Date *</strong></label>
                                <input type="date" name="issued_date" value="{{ old('issued_date', now()->format('Y-m-d')) }}" class="form-control @error('issued_date') is-invalid @enderror" required>
                                @error('issued_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">First Installment Date</label>
                            <input type="date" name="first_installment_date" value="{{ old('first_installment_date') }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="3">{{ old('remarks') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-custom"><i class="icon-credit-card"></i> Create Loan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
