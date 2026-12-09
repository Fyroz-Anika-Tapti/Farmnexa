@extends('layouts.master')

@section('title', 'New Agreement')
@section('page-title', '')
@section('breadcrumb', 'Shed Lease / Create')

@push('styles')
<style>
    .sl-form-hero { background: linear-gradient(135deg, #8b5cf6, #6366f1); color: white; padding: 25px 30px; border-radius: 16px; margin-bottom: 24px; }
    .sl-form-hero h2 { font-size: 24px; font-weight: 800; margin: 0; }
    .form-section-sl { background: white; border-radius: 16px; padding: 30px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #8b5cf6; }
    .form-group label { font-size: 11px; font-weight: 800; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; display: block; }
    .form-group .form-control { border: 2px solid #e5e7eb; border-radius: 10px; padding: 10px 14px; font-size: 14px; }
    .save-bar { position: sticky; bottom: 0; background: white; border-radius: 16px 16px 0 0; padding: 20px 30px; box-shadow: 0 -4px 20px rgba(0,0,0,0.1); margin-top: 20px; display: flex; justify-content: space-between; align-items: center; }
    .btn-save { background: linear-gradient(135deg, #8b5cf6, #6366f1); color: white; border: none; padding: 14px 40px; border-radius: 12px; font-weight: 800; cursor: pointer; }
</style>
@endpush

@section('content')

<div class="sl-form-hero"><h2>🏠 New Shed Lease Agreement</h2></div>

@if($errors->any())
    <div class="alert alert-danger" style="border-radius:12px;">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('shed-leases.store') }}" method="POST">
    @csrf

    <div class="form-section-sl">
        <h5 class="mb-3 font-weight-bold">Owner Information</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Farm *</label>
                    <select name="farm_id" class="form-control" required>
                        <option value="">-- Select --</option>
                        @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Owner Name *</label>
                    <input type="text" name="owner_name" class="form-control" value="{{ old('owner_name') }}" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Owner Phone</label>
                    <input type="text" name="owner_phone" class="form-control" value="{{ old('owner_phone') }}">
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Agreement Date *</label>
                    <input type="date" name="agreement_date" class="form-control" value="{{ old('agreement_date', date('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Owner Address</label>
                    <textarea name="owner_address" class="form-control" rows="2">{{ old('owner_address') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="form-section-sl">
        <h5 class="mb-3 font-weight-bold">Agreement Terms</h5>
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="form-group">
                    <label>Percentage Rate (%) *</label>
                    <input type="number" step="0.01" name="percentage_rate" class="form-control" value="{{ old('percentage_rate', 20) }}" min="0" max="100" required>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="form-group">
                    <label>Provisional Fixed Cost *</label>
                    <input type="number" step="0.01" name="provisional_fixed_cost" class="form-control" value="{{ old('provisional_fixed_cost', 25000) }}" min="0" required>
                    <small class="text-muted">প্রতি গরুর অনুমান</small>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="form-group">
                    <label>Total Animals *</label>
                    <input type="number" name="total_animals" class="form-control" value="{{ old('total_animals', 0) }}" min="0" required>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" class="form-control" required>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Start Date *</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', date('Y-m-d')) }}" required>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="save-bar">
        <div style="color:#6b7280; font-size:13px;"><i class="fas fa-info-circle"></i> Fill all required fields</div>
        <div>
            <a href="{{ route('shed-leases.index') }}" class="btn btn-light">Cancel</a>
            <button type="submit" class="btn-save"><i class="fas fa-save"></i> Create Agreement</button>
        </div>
    </div>
</form>

@endsection