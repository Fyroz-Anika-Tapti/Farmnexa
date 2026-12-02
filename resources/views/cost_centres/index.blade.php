@extends('layouts.master')

@section('title', 'Cost Centres')
@section('page-title', '')
@section('breadcrumb', 'Cost Centre Management')

@push('styles')
<style>
    .cc-hero {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);
    }
    .cc-hero::before {
        content: '💼';
        position: absolute;
        font-size: 200px;
        opacity: 0.1;
        right: 30px;
        top: -40px;
    }
    .cc-hero h2 { font-size: 30px; font-weight: 800; margin: 0; position: relative; }
    .cc-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; position: relative; }

    .hero-new-btn {
        background: white;
        color: #6366f1;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 14px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        text-decoration: none;
        transition: all 0.3s;
        display: inline-block;
    }
    .hero-new-btn:hover { transform: translateY(-2px); color: #4f46e5; text-decoration: none; }

    .summary-card {
        background: white;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #6366f1;
        position: relative;
        overflow: hidden;
        transition: all 0.3s;
    }
    .summary-card:hover { transform: translateY(-3px); }
    .summary-card.green  { border-left-color: #10b981; }
    .summary-card.red    { border-left-color: #ef4444; }
    .summary-card.orange { border-left-color: #f59e0b; }
    .summary-card .label { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .summary-card .value { font-size: 26px; font-weight: 800; color: #111827; margin-top: 8px; letter-spacing: -1px; }
    .summary-card .icon-bg { position: absolute; right: -10px; bottom: -10px; font-size: 70px; opacity: 0.08; }

    .filter-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #8b5cf6;
    }

    .cc-table {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
    .cc-table thead { background: #1f2937; color: white; }
    .cc-table thead th {
        padding: 14px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
        border: none;
    }
    .cc-table tbody td { padding: 14px; border-color: #f3f4f6; vertical-align: middle; }
    .cc-table tbody tr:hover { background: #faf5ff; }

    .code-badge { font-weight: 800; color: #6366f1; font-size: 14px; }
    .type-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
    }
    .type-badge.operational    { background: #dbeafe; color: #1e40af; }
    .type-badge.production     { background: #dcfce7; color: #166534; }
    .type-badge.administrative { background: #fef3c7; color: #92400e; }
    .type-badge.support        { background: #e0e7ff; color: #4338ca; }
    .type-badge.maintenance    { background: #fee2e2; color: #991b1b; }

    .budget-bar {
        height: 6px;
        background: #f3f4f6;
        border-radius: 10px;
        overflow: hidden;
        margin-top: 5px;
    }
    .budget-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #14b8a6);
        border-radius: 10px;
        transition: width 0.5s;
    }
    .budget-bar-fill.warning { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .budget-bar-fill.danger  { background: linear-gradient(90deg, #ef4444, #f87171); }

    .status-badge-sm {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
    }
    .status-badge-sm.active   { background: #d1fae5; color: #065f46; }
    .status-badge-sm.inactive { background: #e5e7eb; color: #374151; }

    .action-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 13px;
        text-decoration: none;
    }
    .action-btn.view { background: #ede9fe; color: #6366f1; }
    .action-btn.view:hover { background: #6366f1; color: white; }
    .action-btn.edit { background: #dbeafe; color: #2563eb; }
    .action-btn.edit:hover { background: #2563eb; color: white; }
    .action-btn.del  { background: #fee2e2; color: #dc2626; }
    .action-btn.del:hover  { background: #dc2626; color: white; }

    .empty-state-cc {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
</style>
@endpush

@section('content')

{{-- HERO --}}
<div class="cc-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>💼 Cost Centre Management</h2>
            <div class="subtitle">Manage and monitor operational cost allocation across departments</div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('cost-centres.create') }}" class="hero-new-btn">
                <i class="fas fa-plus"></i> Create Cost Centre
            </a>
        </div>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="summary-card">
            <div class="icon-bg">📊</div>
            <div class="label">Total Cost Centres</div>
            <div class="value">{{ $totalCount }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card green">
            <div class="icon-bg">🟢</div>
            <div class="label">Active Centres</div>
            <div class="value" style="color:#10b981;">{{ $activeCount }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card orange">
            <div class="icon-bg">💰</div>
            <div class="label">Total Budget</div>
            <div class="value" style="color:#f59e0b;">{{ number_format($totalBudget, 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="summary-card red">
            <div class="icon-bg">📉</div>
            <div class="label">Total Actual Cost</div>
            <div class="value" style="color:#ef4444;">{{ number_format($totalActual, 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('cost-centres.index') }}">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label class="small font-weight-bold text-muted">SEARCH</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="🔍 Centre name or code..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">TYPE</label>
                <select name="centre_type" class="form-control form-control-sm">
                    <option value="">All Types</option>
                    <option value="Operational"    {{ request('centre_type') == 'Operational' ? 'selected' : '' }}>Operational</option>
                    <option value="Production"     {{ request('centre_type') == 'Production' ? 'selected' : '' }}>Production</option>
                    <option value="Administrative" {{ request('centre_type') == 'Administrative' ? 'selected' : '' }}>Administrative</option>
                    <option value="Support"        {{ request('centre_type') == 'Support' ? 'selected' : '' }}>Support</option>
                    <option value="Maintenance"    {{ request('centre_type') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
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
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-sm" style="background: #6366f1; border-color: #6366f1; font-weight: 700;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="{{ route('cost-centres.index') }}" class="btn btn-outline-secondary btn-sm" style="font-weight: 700;">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
@if($costCentres->isEmpty())
    <div class="empty-state-cc">
        <div style="font-size: 80px; opacity: 0.3;">💼</div>
        <h3 style="font-weight: 800; color: #6366f1;">No Cost Centres Yet</h3>
        <p style="color: #6b7280;">Create your first cost centre to track expenses</p>
        <a href="{{ route('cost-centres.create') }}" class="btn mt-3" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; font-weight: 800; padding: 14px 35px; border-radius: 12px;">
            <i class="fas fa-plus"></i> Create First Cost Centre
        </a>
    </div>
@else
    <div class="cc-table">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Type</th>
                    <th class="text-right">Budget</th>
                    <th class="text-right">Actual</th>
                    <th>Used</th>
                    <th>Status</th>
                    <th width="140px" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($costCentres as $cc)
                    @php
                        $usedPct = $cc->budget_used_pct;
                        $barClass = $usedPct >= 100 ? 'danger' : ($usedPct >= 75 ? 'warning' : '');
                    @endphp
                    <tr>
                        <td><span class="code-badge">{{ $cc->centre_code }}</span></td>
                        <td><strong>{{ $cc->centre_name }}</strong></td>
                        <td>
                            <span class="badge badge-info">{{ $cc->department }}</span>
                        </td>
                        <td>
                            <span class="type-badge {{ strtolower($cc->centre_type ?? 'operational') }}">
                                {{ $cc->centre_type ?? 'Operational' }}
                            </span>
                        </td>
                        <td class="text-right"><strong>{{ number_format($cc->monthly_budget ?? 0, 0) }}</strong> BDT</td>
                        <td class="text-right" style="color: #ef4444;">
                            <strong>{{ number_format($cc->actual_cost, 0) }}</strong> BDT
                        </td>
                        <td style="min-width: 100px;">
                            <div class="budget-bar">
                                <div class="budget-bar-fill {{ $barClass }}" style="width: {{ $usedPct }}%;"></div>
                            </div>
                            <small style="color: #9ca3af; font-size: 10px;">{{ number_format($usedPct, 1) }}%</small>
                        </td>
                        <td>
                            <span class="status-badge-sm {{ $cc->status }}">
                                {{ ucfirst($cc->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('cost-centres.show', $cc) }}" class="action-btn view" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('cost-centres.edit', $cc) }}" class="action-btn edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('cost-centres.destroy', $cc) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this cost centre?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn del" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $costCentres->withQueryString()->links() }}
    </div>
@endif

@endsection