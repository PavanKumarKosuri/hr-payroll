@extends('layouts.backend')
@section('title', $mode === 'create' ? 'Add Salary Template' : 'Edit Salary Template')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-docs"></i> {{ $mode === 'create' ? 'Add Salary Template' : 'Edit Salary Template' }}</h1>
        <a href="{{ route('salary-templates.index') }}" class="btn btn-custom-default"><i class="icon-arrow-left"></i> Back</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:30px; max-width:700px;">
                    <form method="POST" action="{{ $mode === 'create' ? route('salary-templates.store') : route('salary-templates.update', $template) }}">
                        @csrf
                        @if($mode === 'edit') @method('PUT') @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><strong>Template Name *</strong></label>
                                <input type="text" name="name" value="{{ old('name', $template->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label"><strong>Code *</strong></label>
                                <input type="text" name="code" value="{{ old('code', $template->code ?? '') }}" class="form-control @error('code') is-invalid @enderror" required maxlength="30">
                                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label"><strong>Frequency *</strong></label>
                                <select name="pay_frequency" class="form-control">
                                    @foreach(['monthly','weekly','biweekly'] as $freq)
                                        <option value="{{ $freq }}" {{ old('pay_frequency', $template->pay_frequency ?? 'monthly') === $freq ? 'selected' : '' }}>{{ ucfirst($freq) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h6 class="mt-2 mb-2"><strong>Salary Components</strong></h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Basic Salary *</label>
                                <input type="number" step="0.01" name="basic_salary" value="{{ old('basic_salary', $template->basic_salary ?? 0) }}" class="form-control @error('basic_salary') is-invalid @enderror" required min="0">
                                @error('basic_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">House Rent Allowance</label>
                                <input type="number" step="0.01" name="house_rent" value="{{ old('house_rent', $template->house_rent ?? 0) }}" class="form-control" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Medical Allowance</label>
                                <input type="number" step="0.01" name="medical_allowance" value="{{ old('medical_allowance', $template->medical_allowance ?? 0) }}" class="form-control" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Conveyance Allowance</label>
                                <input type="number" step="0.01" name="conveyance_allowance" value="{{ old('conveyance_allowance', $template->conveyance_allowance ?? 0) }}" class="form-control" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Other Allowance</label>
                                <input type="number" step="0.01" name="other_allowance" value="{{ old('other_allowance', $template->other_allowance ?? 0) }}" class="form-control" min="0">
                            </div>
                        </div>

                        <h6 class="mt-2 mb-2"><strong>Deduction Settings</strong></h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Provident Fund %</label>
                                <input type="number" step="0.01" name="provident_fund_percent" value="{{ old('provident_fund_percent', $template->provident_fund_percent ?? 0) }}" class="form-control" min="0" max="100">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tax %</label>
                                <input type="number" step="0.01" name="tax_percent" value="{{ old('tax_percent', $template->tax_percent ?? 0) }}" class="form-control" min="0" max="100">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Status</label>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" {{ old('is_active', ($template->is_active ?? true) ? '1' : '') ? 'checked' : '' }}>
                                    <label class="form-check-label">Active</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $template->notes ?? '') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-custom">{{ $mode === 'create' ? 'Create Template' : 'Update Template' }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
