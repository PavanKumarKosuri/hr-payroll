@extends('layouts.backend')
@section('title', 'Salary Templates')

@section('content')
<div class="wrapper-page">
    <div class="page-title d-flex justify-content-between align-items-center">
        <h1><i class="icon-docs"></i> Salary Templates</h1>
        <a href="{{ route('salary-templates.create') }}" class="btn btn-custom"><i class="icon-plus"></i> Add Template</a>
    </div>

    @include('partials.flash')

    <div class="page-content">
        <div class="container-fluid">
            <div class="card no-border">
                <div class="content_wrapper" style="padding:20px;">
                    <form method="GET" class="row g-2 mb-3">
                        <div class="col-md-4">
                            <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control" placeholder="Search name or code...">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">All Status</option>
                                <option value="active" {{ $filters['status'] === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $filters['status'] === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-custom"><i class="icon-magnifier"></i> Filter</button>
                            <a href="{{ route('salary-templates.index') }}" class="btn btn-custom-default"><i class="icon-refresh"></i> Reset</a>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th>Frequency</th>
                                    <th>Basic Salary</th>
                                    <th>Total Allowances</th>
                                    <th>PF %</th>
                                    <th>Tax %</th>
                                    <th>Employees</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($templates as $t)
                                    <tr>
                                        <td>{{ $t->name }}</td>
                                        <td>{{ $t->code }}</td>
                                        <td>{{ ucfirst($t->pay_frequency) }}</td>
                                        <td>{{ number_format((float)$t->basic_salary, 2) }}</td>
                                        <td>{{ number_format((float)$t->house_rent + (float)$t->medical_allowance + (float)$t->conveyance_allowance + (float)$t->other_allowance, 2) }}</td>
                                        <td>{{ $t->provident_fund_percent }}%</td>
                                        <td>{{ $t->tax_percent }}%</td>
                                        <td>{{ $t->employees_count }}</td>
                                        <td><span class="badge bg-{{ $t->is_active ? 'success' : 'secondary' }}">{{ $t->is_active ? 'Active' : 'Inactive' }}</span></td>
                                        <td class="action-buttons">
                                            <a href="{{ route('salary-templates.edit', $t) }}" title="Edit"><i class="icon-pencil"></i></a>
                                            <form method="POST" action="{{ route('salary-templates.destroy', $t) }}" style="display:inline;" onsubmit="return confirm('Delete this template?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Delete"><i class="icon-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="10" class="text-center">No salary templates found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $templates->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
