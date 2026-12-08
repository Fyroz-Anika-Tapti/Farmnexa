@extends('layouts.master')

@section('title', 'Edit Cost Centre')
@section('page-title', '')
@section('breadcrumb', 'Cost Centres / Edit')

@push('styles')
<style>
    .form-header-cc {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .form-header-cc::before { content: '✏️'; position: absolute; font-size: 180px; opacity: 0.1; right: 20px; top: -30px; }
    .form-header-cc h2 { font-size: 24px; font-weight: 800; margin: 0; position: relative; }
    .form-header-cc .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; }
    .form-section-cc { background: white; border-radius: 16px; padding: 30px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #6366f1; }
    .section-header-cc { display: flex; align-items: center; gap: 12px; margin-bottom: 22px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6; }
    .section-num { width: 40px; height: 40px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; }
    .section-title-cc { font-size: 16px; font-weight: 800; color: #111827; margin: 0; }
    .section-sub-cc { font-size: 12px; color: #6b7280; margin: 2px 0 0; }
    .form-group label { font-size: 11px; font-weight: 800; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; display: block; }
    .form-group .form-control { border: 2px solid #e5e7eb; border-radius: 10px; padding: 10px 14px; font-size: 14px; font-weight: 500; transition: all 0.2s; }
    .form-group .form-control:focus { border-color: #6366f1; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }
    .save-bar-cc { position: sticky; bottom: 0; background: white; border-radius: 16px 16px 0 0; padding: 20px 30px; box-shadow: 0 -4px 20px rgba(0,0,0,0.1); margin-top: 20px; display: flex; justify-content: space-between; align-items: center; z-index: 10; }
    .btn-save-cc { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; border: none; padding: 14px 40px; border-radius: 12px; font-weight: 800; font-size: 15px; box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3); transition: all 0.3s; cursor: pointer; }
    .btn-save-cc:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(99, 102, 241, 0.4); }
</style>
@endpush

@section('content')

<div class="form-header-cc">
    <h2>✏️ Edit Cost Centre</h2>
    <div class="subtitle">Update details for: {{ $costCentre->centre_name }}</div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('cost-centres.update', $costCentre) }}" method="POST">
    @csrf
    @method('PUT')

    {{-- Section 1: Basic Info --}}
    <div class="form-section-cc">
        <div class="section-header-cc">
            <div class="section-num">01</div>
            <div>
                <h3 class="section-title-cc">Basic Information</h3>
                <p class="section-sub-cc">Update basic details</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Farm *</label>
                    <select name="farm_id" class="form-control" required>
                        @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ old('farm_id', $costCentre->farm_id) == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Section / Department</label>
                    <select name="section_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ old('section_id', $costCentre->section_id) == $section->id ? 'selected' : '' }}>{{ $section->section_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Cost Centre Code *</label>
                    <input type="text" name="centre_code" class="form-control" value="{{ old('centre_code', $costCentre->centre_code) }}" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Cost Centre Name *</label>
                    <input type="text" name="centre_name" class="form-control" value="{{ old('centre_name', $costCentre->centre_name) }}" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Type *</label>
                    <select name="centre_type" class="form-control" required>
                        @foreach(['Operational','Production','Administrative','Support','Maintenance'] as $t)
                            <option value="{{ $t }}" {{ old('centre_type', $costCentre->centre_type) == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active"   {{ old('status', $costCentre->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $costCentre->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $costCentre->description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Budget --}}
    <div class="form-section-cc">
        <div class="section-header-cc">
            <div class="section-num">02</div>
            <div>
                <h3 class="section-title-cc">Budget & Allocation</h3>
                <p class="section-sub-cc">Financial limit</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Monthly Budget (BDT)</label>
                    <input type="number" step="0.01" name="monthly_budget" class="form-control" value="{{ old('monthly_budget', $costCentre->monthly_budget) }}" min="0">
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Budget Period</label>
                    <select name="budget_period" class="form-control">
                        @foreach(['monthly','quarterly','yearly'] as $p)
                            <option value="{{ $p }}" {{ old('budget_period', $costCentre->budget_period) == $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Operational --}}
    <div class="form-section-cc">
        <div class="section-header-cc">
            <div class="section-num">03</div>
            <div>
                <h3 class="section-title-cc">Operational Settings</h3>
                <p class="section-sub-cc">Responsibility</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Responsible Person</label>
                    <input type="text" name="responsible_person" class="form-control" value="{{ old('responsible_person', $costCentre->responsible_person) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Save Bar --}}
    <div class="save-bar-cc">
        <div style="color: #6b7280; font-size: 13px;">
            <i class="fas fa-info-circle"></i> Update the fields and save
        </div>
        <div>
            <a href="{{ route('cost-centres.index') }}" class="btn btn-light" style="border-radius: 10px; padding: 12px 25px; font-weight: 700;">Cancel</a>
            <button type="submit" class="btn-save-cc"><i class="fas fa-save"></i> Update Cost Centre</button>
        </div>
    </div>
</form>

@endsection