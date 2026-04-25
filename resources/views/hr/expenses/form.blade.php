@extends('layouts.backend')
@section('title', 'Submit Expense')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-tag"></i> Submit Expense Claim</h1>
        <a href="{{ route('expenses.index') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>
    @include('partials.flash')
    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:30px; max-width:600px;">
                    <form method="POST" action="{{ route('expenses.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Category *</strong></label>
                                <select name="category" class="form-control @error('category') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                    @endforeach
                                </select>
                                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vendor / Payee</label>
                                <input type="text" name="vendor" value="{{ old('vendor') }}" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Expense Date *</strong></label>
                                <input type="date" name="expense_date" value="{{ old('expense_date', now()->format('Y-m-d')) }}" class="form-control @error('expense_date') is-invalid @enderror" required>
                                @error('expense_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Amount *</strong></label>
                                <input type="number" step="0.01" name="amount" value="{{ old('amount') }}" class="form-control @error('amount') is-invalid @enderror" required min="0.01">
                                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-custom"><i class="icon-tag"></i> Submit Claim</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
