@extends('layouts.master')

@section('title', 'Fixed Assets')
@section('page-title', '')
@section('breadcrumb', 'Fixed Assets')

@push('styles')
<style>
    .fa-hero {
        background: linear-gradient(135deg, #10b981 0%, #059669 50%, #047857 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
    }
    .fa-hero::before { content: '🏗️'; position: absolute; font-size: 200px; opacity: 0.1; right: 30px; top: -40px; }
    .fa-hero h2 { font-size: 30px; font-weight: 800; margin: 0; position: relative; }
    .fa-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; position: relative; }
    .hero-new-btn { background: white; color: #10b981; padding: 12px 25px; border-radius: 10px; font-weight: 800; font-size: 14px; box-shadow: 0 6px 20px rgba(0,0,0,0.15); text-decoration: none; display: inline-block; }
    .hero-new-btn:hover { transform: translateY(-2px); color: #059669; text-decoration: none; }
    .summary-card { background: white; border-radius: 16px; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #10b981; position: relative; overflow: hidden; transition: all 0.3s; }
    .summary-card:hover { transform: translateY(-3px); }
    .summary-card.blue   { border-left-color: #3b82f6; }
    .summary-card.red    { border-left-color: #ef4444; }
    .summary-card.orange { border-left-color: #f59e0b; }
    .summary-card .label { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .summary-card .value { font-size: 24px; font-weight: 800; color: #111827; margin-top: 8px; letter-spacing: -1px; }
    .summary-card .icon-bg { position: absolute; right: -10px; bottom: -10px; font-size: 70px; opacity: 0.08; }
    .filter-card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #059669; }
    .fa-table { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
    .fa-table thead { background: #1f2937; color: white; }
    .fa-table thead th { padding: 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; border: none; }
    .fa-table tbody td { padding: 14px; border-color: #f3f4f6; vertical-align: middle; }
    .fa-table tbody tr:hover { background: #f0fdf4; }
    .code-badge { font-weight: 800; color: #10b981; font-size: 14px; }
    .type-badge { display: inline-block; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; }
    .type-badge.land      { background: #dcfce7; color: #166534; }
    .type-badge.building  { background: #dbeafe; color: #1e40af; }
    .type-badge.vehicle   { background: #fef3c7; color: #92400e; }
    .type-badge.equipment { background: #e0e7ff; color: #4338ca; }
    .type-badge.furniture { background: #fee2e2; color: #991b1b; }
    .status-badge-sm { padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: 800; text-transform: uppercase; }
    .status-badge-sm.active   { background: #d1fae5; color: #065f46; }
    .status-badge-sm.disposed { background: #e5e7eb; color: #374151; }
    .status-badge-sm.sold     { background: #cce5ff; color: #004085; }
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; font-size: 13px; text-decoration: none; }
    .action-btn.view { background: #d1fae5; color: #10b981; }
    .action-btn.view:hover { background: #10b981; color: white; }
    .action-btn.edit { background: #dbeafe; color: #2563eb; }
    .action-btn.edit:hover { background: #2563eb; color: white; }
    .action-btn.del  { background: #fee2e2; color: #dc2626; }
    .action-btn.del:hover  { background: #dc2626; color: white; }
    .empty-state-fa { text-align: center; padding: 80px 20px; background: white; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
</style>
@endpush

@section('content')

<div class="fa-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🏗️ Fixed Assets Management</h2>
            <div class="subtitle">Track land, buildings, vehicles, and equipment</div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('fixed-assets.create') }}" class="hero-new-btn">
                <i class="fas fa-plus"></i> Add Asset
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('success') }}
    </div>
@endif

{{-- Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="summary-card blue">
            <div class="icon-bg">📊</div>
            <div class="label">Total Assets</div>
            <div class="value">{{ $totals['count'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card">
            <div class="icon-bg">💰</div>
            <div class="label">Total Purchase Cost</div>
            <div class="value" style="color:#10b981;">{{ number_format($totals['cost'], 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card orange">
            <div class="icon-bg">📉</div>
            <div class="label">Depreciation</div>
            <div class="value" style="color:#f59e0b;">{{ number_format($totals['depreciation'], 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card red">
            <div class="icon-bg">💎</div>
            <div class="label">Current Value</div>
            <div class="value" style="color:#ef4444;">{{ number_format($totals['current'], 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('fixed-assets.index') }}">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label class="small font-weight-bold text-muted">SEARCH</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="🔍 Asset name or code..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">TYPE</label>
                <select name="asset_type" class="form-control form-control-sm">
                    <option value="">All Types</option>
                    <option value="Land"      {{ request('asset_type') == 'Land' ? 'selected' : '' }}>Land</option>
                    <option value="Building"  {{ request('asset_type') == 'Building' ? 'selected' : '' }}>Building</option>
                    <option value="Vehicle"   {{ request('asset_type') == 'Vehicle' ? 'selected' : '' }}>Vehicle</option>
                    <option value="Equipment" {{ request('asset_type') == 'Equipment' ? 'selected' : '' }}>Equipment</option>
                    <option value="Furniture" {{ request('asset_type') == 'Furniture' ? 'selected' : '' }}>Furniture</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">FARM</label>
                <select name="farm_id" class="form-control form-control-sm">
                    <option value="">All Farms</option>
                    @foreach($farms as $farm)
                        <option value="{{ $farm->id }}" {{ request('farm_id') == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">STATUS</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">All Status</option>
                    <option value="active"   {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
                    <option value="sold"     {{ request('status') == 'sold' ? 'selected' : '' }}>Sold</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-success btn-sm" style="font-weight: 700;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="{{ route('fixed-assets.index') }}" class="btn btn-outline-secondary btn-sm" style="font-weight: 700;">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
@if($assets->isEmpty())
    <div class="empty-state-fa">
        <div style="font-size: 80px; opacity: 0.3;">🏗️</div>
        <h3 style="font-weight: 800; color: #10b981;">No Fixed Assets Yet</h3>
        <p style="color: #6b7280;">Add your first asset to start tracking</p>
        <a href="{{ route('fixed-assets.create') }}" class="btn mt-3" style="background: linear-gradient(135deg, #10b981, #059669); color: white; font-weight: 800; padding: 14px 35px; border-radius: 12px;">
            <i class="fas fa-plus"></i> Add First Asset
        </a>
    </div>
@else
    <div class="fa-table">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Purchase Date</th>
                    <th class="text-right">Cost</th>
                    <th class="text-right">Current Value</th>
                    <th>Status</th>
                    <th width="140px" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assets as $asset)
                    <tr>
                        <td><span class="code-badge">{{ $asset->asset_code }}</span></td>
                        <td><strong>{{ $asset->asset_name }}</strong></td>
                        <td><span class="type-badge {{ strtolower($asset->asset_type) }}">{{ $asset->asset_type }}</span></td>
                        <td>{{ $asset->purchase_date->format('d M, Y') }}</td>
                        <td class="text-right"><strong>{{ number_format($asset->purchase_cost, 2) }}</strong></td>
                        <td class="text-right"><strong style="color: #10b981;">{{ number_format($asset->calculated_current_value, 2) }}</strong></td>
                        <td><span class="status-badge-sm {{ $asset->status }}">{{ ucfirst($asset->status) }}</span></td>
                        <td class="text-center">
                            <a href="{{ route('fixed-assets.show', $asset) }}" class="action-btn view" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('fixed-assets.edit', $asset) }}" class="action-btn edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('fixed-assets.destroy', $asset) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn del"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $assets->withQueryString()->links() }}</div>
@endif

@endsection