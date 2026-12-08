@extends('layouts.master')

@section('title', 'Edit Fixed Asset')
@section('page-title', '')
@section('breadcrumb', 'Fixed Assets / Edit')

@push('styles')
<style>
    .fa-form-hero {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .fa-form-hero::before { content: '✏️'; position: absolute; font-size: 180px; opacity: 0.1; right: 20px; top: -30px; }
    .fa-form-hero h2 { font-size: 24px; font-weight: 800; margin: 0; position: relative; }
    .fa-form-hero .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; }
    .form-section-fa { background: white; border-radius: 16px; padding: 30px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #10b981; }
    .section-header-fa { display: flex; align-items: center; gap: 12px; margin-bottom: 22px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6; }
    .section-num-fa { width: 40px; height: 40px; background: linear-gradient(135deg, #10b981, #059669); color: white; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 16px; }
    .section-title-fa { font-size: 16px; font-weight: 800; color: #111827; margin: 0; }
    .form-group label { font-size: 11px; font-weight: 800; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; display: block; }
    .form-group .form-control { border: 2px solid #e5e7eb; border-radius: 10px; padding: 10px 14px; font-size: 14px; font-weight: 500; }
    .save-bar-fa { position: sticky; bottom: 0; background: white; border-radius: 16px 16px 0 0; padding: 20px 30px; box-shadow: 0 -4px 20px rgba(0,0,0,0.1); margin-top: 20px; display: flex; justify-content: space-between; align-items: center; }
    .btn-save-fa { background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 14px 40px; border-radius: 12px; font-weight: 800; font-size: 15px; cursor: pointer; }
</style>
@endpush

@section('content')

<div class="fa-form-hero">
    <h2>✏️ Edit Fixed Asset</h2>
    <div class="subtitle">{{ $fixedAsset->asset_name }}</div>
</div>

<form action="{{ route('fixed-assets.update', $fixedAsset) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-section-fa">
        <div class="section-header-fa">
            <div class="section-num-fa">01</div>
            <div><h3 class="section-title-fa">Basic Information</h3></div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Farm *</label>
                    <select name="farm_id" class="form-control" required>
                        @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ old('farm_id', $fixedAsset->farm_id) == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Cost Centre</label>
                    <select name="cost_centre_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($costCentres as $cc)
                            <option value="{{ $cc->id }}" {{ old('cost_centre_id', $fixedAsset->cost_centre_id) == $cc->id ? 'selected' : '' }}>{{ $cc->centre_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Asset Code *</label>
                    <input type="text" name="asset_code" class="form-control" value="{{ old('asset_code', $fixedAsset->asset_code) }}" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Asset Name *</label>
                    <input type="text" name="asset_name" class="form-control" value="{{ old('asset_name', $fixedAsset->asset_name) }}" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Type *</label>
                    <select name="asset_type" class="form-control" required>
                        @foreach(['Land','Building','Vehicle','Equipment','Furniture'] as $t)
                            <option value="{{ $t }}" {{ old('asset_type', $fixedAsset->asset_type) == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Purchase Date *</label>
                    <input type="date" name="purchase_date" class="form-control" value="{{ old('purchase_date', $fixedAsset->purchase_date->format('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" class="form-control" required>
                        @foreach(['active','disposed','sold'] as $s)
                            <option value="{{ $s }}" {{ old('status', $fixedAsset->status) == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="form-section-fa">
        <div class="section-header-fa">
            <div class="section-num-fa">02</div>
            <div><h3 class="section-title-fa">Financial Details</h3></div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Purchase Cost *</label>
                    <input type="number" step="0.01" name="purchase_cost" class="form-control" value="{{ old('purchase_cost', $fixedAsset->purchase_cost) }}" required>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Salvage Value</label>
                    <input type="number" step="0.01" name="salvage_value" class="form-control" value="{{ old('salvage_value', $fixedAsset->salvage_value) }}">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Useful Life (Years) *</label>
                    <input type="number" name="useful_life_years" class="form-control" value="{{ old('useful_life_years', $fixedAsset->useful_life_years) }}" min="1" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Depreciation Rate (%)</label>
                    <input type="number" step="0.01" name="depreciation_rate" class="form-control" value="{{ old('depreciation_rate', $fixedAsset->depreciation_rate) }}" min="0" max="100">
                </div>
            </div>
            <div class="col-md-8 mb-3">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="1">{{ old('description', $fixedAsset->description) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="save-bar-fa">
        <div style="color: #6b7280; font-size: 13px;"><i class="fas fa-info-circle"></i> Update fields and save</div>
        <div>
            <a href="{{ route('fixed-assets.index') }}" class="btn btn-light" style="border-radius: 10px; padding: 12px 25px; font-weight: 700;">Cancel</a>
            <button type="submit" class="btn-save-fa"><i class="fas fa-save"></i> Update Asset</button>
        </div>
    </div>
</form>

@endsection