@extends('layouts.master')

@section('title', 'Edit Cost Centre')
@section('page-title', '')
@section('breadcrumb', 'Cost Centres / Edit')

@section('content')
<div class="card" style="border-radius: 16px;">
    <div class="card-header" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 16px 16px 0 0;">
        <h4 style="margin: 0; font-weight: 800;">✏️ Edit: {{ $costCentre->centre_name }}</h4>
    </div>
    <form action="{{ route('cost-centres.update', $costCentre) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">FARM *</label>
                    <select name="farm_id" class="form-control" required>
                        @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ old('farm_id', $costCentre->farm_id) == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">SECTION</label>
                    <select name="section_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ old('section_id', $costCentre->section_id) == $section->id ? 'selected' : '' }}>{{ $section->section_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">CODE *</label>
                    <input type="text" name="centre_code" class="form-control" value="{{ old('centre_code', $costCentre->centre_code) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">NAME *</label>
                    <input type="text" name="centre_name" class="form-control" value="{{ old('centre_name', $costCentre->centre_name) }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">TYPE *</label>
                    <select name="centre_type" class="form-control" required>
                        @foreach(['Operational','Production','Administrative','Support','Maintenance'] as $t)
                            <option value="{{ $t }}" {{ old('centre_type', $costCentre->centre_type) == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">STATUS *</label>
                    <select name="status" class="form-control" required>
                        <option value="active"   {{ old('status', $costCentre->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $costCentre->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">MONTHLY BUDGET</label>
                    <input type="number" step="0.01" name="monthly_budget" class="form-control" value="{{ old('monthly_budget', $costCentre->monthly_budget) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">BUDGET PERIOD</label>
                    <select name="budget_period" class="form-control">
                        @foreach(['monthly','quarterly','yearly'] as $p)
                            <option value="{{ $p }}" {{ old('budget_period', $costCentre->budget_period) == $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">RESPONSIBLE PERSON</label>
                    <input type="text" name="responsible_person" class="form-control" value="{{ old('responsible_person', $costCentre->responsible_person) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="small font-weight-bold text-muted">DESCRIPTION</label>
                    <textarea name="description" class="form-control" rows="1">{{ old('description', $costCentre->description) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer" style="background: white;">
            <button type="submit" class="btn" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-weight: 800; padding: 12px 30px; border-radius: 10px;">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('cost-centres.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </form>
</div>
@endsection