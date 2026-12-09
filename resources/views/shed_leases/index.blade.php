@extends('layouts.master')

@section('title', 'Shed Lease')
@section('page-title', '')
@section('breadcrumb', 'Shed Lease')

@push('styles')
<style>
    .sl-hero {
        background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .sl-hero::before { content: '🏠'; position: absolute; font-size: 200px; opacity: 0.1; right: 30px; top: -40px; }
    .sl-hero h2 { font-size: 30px; font-weight: 800; margin: 0; position: relative; }
    .sl-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; position: relative; }
    .hero-btn { background: white; color: #8b5cf6; padding: 12px 25px; border-radius: 10px; font-weight: 800; text-decoration: none; display: inline-block; box-shadow: 0 6px 20px rgba(0,0,0,0.15); }
    .hero-btn:hover { transform: translateY(-2px); color: #7c3aed; text-decoration: none; }
    .stat-card { background: white; border-radius: 16px; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #8b5cf6; position: relative; overflow: hidden; }
    .stat-card.green { border-left-color: #10b981; }
    .stat-card.blue  { border-left-color: #3b82f6; }
    .stat-card.orange { border-left-color: #f59e0b; }
    .stat-card .label { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .stat-card .value { font-size: 26px; font-weight: 800; color: #111827; margin-top: 8px; }
    .stat-card .icon-bg { position: absolute; right: -10px; bottom: -10px; font-size: 70px; opacity: 0.08; }
    .filter-card { background: white; border-radius: 16px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #6366f1; }
    .sl-table { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
    .sl-table thead { background: #1f2937; color: white; }
    .sl-table thead th { padding: 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; border: none; }
    .sl-table tbody td { padding: 14px; border-color: #f3f4f6; vertical-align: middle; }
    .sl-table tbody tr:hover { background: #faf5ff; }
    .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 10px; font-weight: 800; text-transform: uppercase; }
    .status-pill.active    { background: #d1fae5; color: #065f46; }
    .status-pill.completed { background: #cce5ff; color: #004085; }
    .status-pill.cancelled { background: #fee2e2; color: #991b1b; }
    .action-btn { width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; transition: all 0.2s; font-size: 13px; text-decoration: none; }
    .action-btn.view { background: #ede9fe; color: #8b5cf6; }
    .action-btn.view:hover { background: #8b5cf6; color: white; }
    .action-btn.edit { background: #dbeafe; color: #2563eb; }
    .action-btn.edit:hover { background: #2563eb; color: white; }
    .action-btn.del  { background: #fee2e2; color: #dc2626; }
    .action-btn.del:hover  { background: #dc2626; color: white; }
    .empty-state { text-align: center; padding: 80px 20px; background: white; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
</style>
@endpush

@section('content')

<div class="sl-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🏠 Shed Lease Agreements</h2>
            <div class="subtitle">Manage leased animals with profit sharing</div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('shed-leases.create') }}" class="hero-btn"><i class="fas fa-plus"></i> New Agreement</a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('success') }}
    </div>
@endif

{{-- Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="icon-bg">📋</div>
            <div class="label">Total Agreements</div>
            <div class="value">{{ $totals['count'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card green">
            <div class="icon-bg">🟢</div>
            <div class="label">Active</div>
            <div class="value" style="color:#10b981;">{{ $totals['active'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="icon-bg">🐄</div>
            <div class="label">Total Animals</div>
            <div class="value" style="color:#3b82f6;">{{ $totals['animals'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card orange">
            <div class="icon-bg">💰</div>
            <div class="label">My Earnings</div>
            <div class="value" style="color:#f59e0b;">{{ number_format($totals['earnings'], 0) }}</div>
            <small style="color:#9ca3af;">BDT</small>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('shed-leases.index') }}">
        <div class="row align-items-end">
            <div class="col-md-5">
                <label class="small font-weight-bold text-muted">SEARCH</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="🔍 Owner name or phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="small font-weight-bold text-muted">STATUS</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">All Status</option>
                    <option value="active"    {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-sm" style="background:#8b5cf6; color:white; font-weight:700;"><i class="fas fa-filter"></i> Filter</button>
                <a href="{{ route('shed-leases.index') }}" class="btn btn-outline-secondary btn-sm" style="font-weight:700;"><i class="fas fa-times"></i> Clear</a>
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
@if($agreements->isEmpty())
    <div class="empty-state">
        <div style="font-size:80px; opacity:0.3;">🏠</div>
        <h3 style="font-weight:800; color:#8b5cf6;">No Agreements Yet</h3>
        <p style="color:#6b7280;">Create your first shed lease agreement</p>
        <a href="{{ route('shed-leases.create') }}" class="btn mt-3" style="background:#8b5cf6; color:white; font-weight:800; padding:14px 35px; border-radius:12px;"><i class="fas fa-plus"></i> Create First Agreement</a>
    </div>
@else
    <div class="sl-table">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Owner</th>
                    <th>Animals</th>
                    <th>Percentage</th>
                    <th class="text-right">Total Sale</th>
                    <th class="text-right">My Earnings</th>
                    <th>Status</th>
                    <th width="140px" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($agreements as $a)
                    <tr>
                        <td>
                            <strong>{{ $a->owner_name }}</strong><br>
                            <small class="text-muted">{{ $a->owner_phone ?? '-' }}</small>
                        </td>
                        <td>{{ $a->total_animals }} animals</td>
                        <td><span class="badge badge-info">{{ $a->percentage_rate }}%</span></td>
                        <td class="text-right">{{ number_format($a->total_sale_amount, 2) }} BDT</td>
                        <td class="text-right"><strong style="color:#10b981;">{{ number_format($a->my_total_earnings, 2) }}</strong> BDT</td>
                        <td><span class="status-pill {{ $a->status }}">{{ ucfirst($a->status) }}</span></td>
                        <td class="text-center">
                            <a href="{{ route('shed-leases.show', $a) }}" class="action-btn view" title="View"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('shed-leases.edit', $a) }}" class="action-btn edit" title="Edit"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('shed-leases.destroy', $a) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn del"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $agreements->withQueryString()->links() }}</div>
@endif

@endsection