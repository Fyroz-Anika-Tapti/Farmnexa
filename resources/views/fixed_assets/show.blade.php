@extends('layouts.master')

@section('title', 'Asset Details')
@section('page-title', '')
@section('breadcrumb', 'Fixed Assets / View')

@push('styles')
<style>
    .detail-hero {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .detail-hero::before { content: '🏗️'; position: absolute; font-size: 200px; opacity: 0.1; right: 20px; top: -30px; }
    .detail-hero h2 { font-size: 26px; font-weight: 800; margin: 0; position: relative; }
    .detail-hero .subtitle { opacity: 0.9; margin-top: 5px; position: relative; font-size: 13px; }

    .stat-box {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 4px solid #10b981;
    }
    .stat-box .lbl { font-size: 11px; color: #9ca3af; text-transform: uppercase; font-weight: 800; letter-spacing: 1px; }
    .stat-box .val { font-size: 24px; font-weight: 800; color: #111827; margin-top: 5px; }
    .stat-box .sub { font-size: 11px; color: #9ca3af; }

    .info-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #10b981;
    }
    .info-card h5 { font-weight: 800; color: #111827; margin-bottom: 18px; }
    .info-row { padding: 8px 0; display: flex; justify-content: space-between; border-bottom: 1px dashed #f3f4f6; }
    .info-row:last-child { border-bottom: none; }
    .info-row .lbl { color: #6b7280; font-weight: 600; font-size: 13px; }
    .info-row .val { font-weight: 700; color: #111827; text-align: right; }
</style>
@endpush

@section('content')

<div class="detail-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🏗️ {{ $fixedAsset->asset_name }}</h2>
            <div class="subtitle">
                <code style="color: white;">{{ $fixedAsset->asset_code }}</code>
                · {{ $fixedAsset->asset_type }}
                · {{ ucfirst($fixedAsset->status) }}
            </div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('fixed-assets.edit', $fixedAsset) }}" class="btn btn-light" style="font-weight: 700;">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('fixed-assets.index') }}" class="btn btn-light" style="font-weight: 700;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #3b82f6;">
            <div class="lbl">Purchase Cost</div>
            <div class="val" style="color: #3b82f6;">{{ number_format($fixedAsset->purchase_cost, 2) }}</div>
            <div class="sub">BDT</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #f59e0b;">
            <div class="lbl">Depreciation</div>
            <div class="val" style="color: #f59e0b;">{{ number_format($fixedAsset->accumulated_depreciation, 2) }}</div>
            <div class="sub">BDT</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #10b981;">
            <div class="lbl">Current Value</div>
            <div class="val" style="color: #10b981;">{{ number_format($fixedAsset->calculated_current_value, 2) }}</div>
            <div class="sub">BDT</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #8b5cf6;">
            <div class="lbl">Age</div>
            <div class="val" style="color: #8b5cf6;">{{ $fixedAsset->age_in_years }} yrs</div>
            <div class="sub">of {{ $fixedAsset->useful_life_years }} yrs life</div>
        </div>
    </div>
</div>

{{-- Depreciation Progress --}}
<div class="card mb-4" style="border-radius: 16px;">
    <div class="card-body">
        <h6 class="font-weight-bold mb-3">Depreciation Progress</h6>
        @php
            $totalDepreciable = $fixedAsset->purchase_cost - $fixedAsset->salvage_value;
            $depreciatedPct = $totalDepreciable > 0 ? ($fixedAsset->accumulated_depreciation / $totalDepreciable) * 100 : 0;
        @endphp
        <div style="height: 20px; background: #f3f4f6; border-radius: 10px; overflow: hidden;">
            <div style="height: 100%; width: {{ min(100, $depreciatedPct) }}%; background: linear-gradient(90deg, #10b981, #059669); display: flex; align-items: center; justify-content: center; color: white; font-size: 11px; font-weight: 800;">
                {{ number_format($depreciatedPct, 1) }}%
            </div>
        </div>
        <div class="d-flex justify-content-between mt-2" style="font-size: 12px; color: #6b7280;">
            <span>Depreciated: ৳ {{ number_format($fixedAsset->accumulated_depreciation, 2) }}</span>
            <span>Total Depreciable: ৳ {{ number_format($totalDepreciable, 2) }}</span>
        </div>
    </div>
</div>

{{-- Details --}}
<div class="info-card">
    <h5><i class="fas fa-info-circle text-success"></i> Asset Details</h5>
    <div class="row">
        <div class="col-md-6">
            <div class="info-row">
                <span class="lbl">Asset Code</span>
                <span class="val">{{ $fixedAsset->asset_code }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Asset Name</span>
                <span class="val">{{ $fixedAsset->asset_name }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Type</span>
                <span class="val">{{ $fixedAsset->asset_type }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Farm</span>
                <span class="val">{{ $fixedAsset->farm->farm_name ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Cost Centre</span>
                <span class="val">{{ $fixedAsset->costCentre->centre_name ?? '-' }}</span>
            </div>
        </div>
        <div class="col-md-6">
            <div class="info-row">
                <span class="lbl">Purchase Date</span>
                <span class="val">{{ $fixedAsset->purchase_date->format('d M, Y') }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Salvage Value</span>
                <span class="val">{{ number_format($fixedAsset->salvage_value, 2) }} BDT</span>
            </div>
            <div class="info-row">
                <span class="lbl">Useful Life</span>
                <span class="val">{{ $fixedAsset->useful_life_years }} years</span>
            </div>
            <div class="info-row">
                <span class="lbl">Annual Depreciation</span>
                <span class="val">{{ number_format($fixedAsset->annual_depreciation, 2) }} BDT</span>
            </div>
            <div class="info-row">
                <span class="lbl">Status</span>
                <span class="val">
                    <span class="badge badge-{{ $fixedAsset->status === 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($fixedAsset->status) }}
                    </span>
                </span>
            </div>
        </div>
    </div>

    @if($fixedAsset->description)
        <hr>
        <p class="mb-0 text-muted">{{ $fixedAsset->description }}</p>
    @endif
</div>

@endsection