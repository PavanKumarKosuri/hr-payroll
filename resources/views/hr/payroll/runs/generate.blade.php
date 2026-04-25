@extends('layouts.backend')
@section('title', 'Generate Payroll')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-wallet"></i> Generate Payroll</h1>
        <a href="{{ route('payroll-runs.index') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:30px; max-width:500px;">
                    <form method="POST" action="{{ route('payroll-runs.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label"><strong>Payroll Year</strong></label>
                            <input type="number" name="payroll_year" value="{{ old('payroll_year', $currentYear) }}" class="form-control @error('payroll_year') is-invalid @enderror" min="2020" max="2100" required>
                            @error('payroll_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Payroll Month</strong></label>
                            <select name="payroll_month" class="form-control @error('payroll_month') is-invalid @enderror" required>
                                @foreach(range(1,12) as $m)
                                    <option value="{{ $m }}" {{ (int)old('payroll_month', $currentMonth) === $m ? 'selected' : '' }}>
                                        {{ \Carbon\Carbon::create(null, $m)->format('F') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('payroll_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="alert alert-info">
                            <i class="icon-info"></i> This will generate payroll for all active employees with an assigned salary template for the selected month. Bonuses, loan deductions, and active deductions will be included automatically.
                        </div>
                        <button type="submit" class="btn btn-custom"><i class="icon-wallet"></i> Generate Payroll</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
