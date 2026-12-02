@extends('layouts.master')

@section('title', 'Poultry Sales')
@section('page-title', '')
@section('breadcrumb', 'Poultry / Sales')

@push('styles')
<style>
    .sales-hero {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .sales-hero::before { content: '💰'; position: absolute; font-size: 200px; opacity: 0.1; right: 30px; top: -40px; }
    .sales-hero h2 { font-size: 30px; font-weight: 800; margin: 0; position: relative; }
    .sales-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; position: relative; }

    .new-sale-btn {
        background: white;
        color: #f59e0b;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        transition: all 0.3s;
        display: inline-block;
    }
    .new-sale-btn:hover { transform: translateY(-2px); color: #d97706; text-decoration: none; }

    .stat-card-sale {
        background: white;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #f59e0b;
        position: relative;
        overflow: hidden;
    }
    .stat-card-sale.green { border-left-color: #10b981; }
    .stat-card-sale.red   { border-left-color: #ef4444; }
    .stat-card-sale.blue  { border-left-color: #3b82f6; }
    .stat-card-sale .label { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .stat-card-sale .value { font-size: 26px; font-weight: 800; color: #111827; margin-top: 8px; letter-spacing: -1px; }
    .stat-card-sale .icon-bg { position: absolute; right: -10px; bottom: -10px; font-size: 70px; opacity: 0.08; }

    .filter-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #f97316;
    }

    .sales-table {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
    .sales-table thead { background: #1f2937; color: white; }
    .sales-table thead th { padding: 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; border: none; }
    .sales-table tbody td { padding: 14px; border-color: #f3f4f6; vertical-align: middle; }
    .sales-table tbody tr:hover { background: #fffbeb; }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .status-badge.paid    { background: #d1fae5; color: #065f46; }
    .status-badge.partial { background: #fef3c7; color: #92400e; }
    .status-badge.unpaid  { background: #fee2e2; color: #991b1b; }

    .action-btn {
        width: 32px; height: 32px;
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
    .action-btn.view { background: #dbeafe; color: #2563eb; }
    .action-btn.view:hover { background: #2563eb; color: white; }
    .action-btn.print { background: #fef3c7; color: #d97706; }
    .action-btn.print:hover { background: #d97706; color: white; }
    .action-btn.del { background: #fee2e2; color: #dc2626; }
    .action-btn.del:hover { background: #dc2626; color: white; }

    .empty-state-sales {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
</style>
@endpush

@section('content')

<div class="sales-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🐔 Poultry Sales</h2>
            <div class="subtitle">Track all poultry sales with payment status</div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('poultry-sales.create') }}" class="new-sale-btn">
                <i class="fas fa-plus"></i> New Sale
            </a>
        </div>
    </div>
</div>

{{-- Summary --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card-sale blue">
            <div class="icon-bg">📊</div>
            <div class="label">Total Sales</div>
            <div class="value">{{ $totals['count'] }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-sale">
            <div class="icon-bg">💰</div>
            <div class="label">Total Amount</div>
            <div class="value" style="color: #f59e0b;">{{ number_format($totals['total'], 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-sale green">
            <div class="icon-bg">✅</div>
            <div class="label">Total Paid</div>
            <div class="value" style="color: #10b981;">{{ number_format($totals['paid'], 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-sale red">
            <div class="icon-bg">⏳</div>
            <div class="label">Total Due</div>
            <div class="value" style="color: #ef4444;">{{ number_format($totals['due'], 0) }}</div>
            <small style="color: #9ca3af; font-size: 11px;">BDT</small>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card">
    <form method="GET" action="{{ route('poultry-sales.index') }}">
        <div class="row align-items-end">
            <div class="col-md-3">
                <label class="small font-weight-bold text-muted">SEARCH</label>
                <input type="text" name="search" class="form-control form-control-sm" placeholder="🔍 Sale # or customer..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">STATUS</label>
                <select name="status" class="form-control form-control-sm">
                    <option value="">All Status</option>
                    <option value="paid"    {{ request('status') == 'paid' ? 'selected' : '' }}>✅ Paid</option>
                    <option value="partial" {{ request('status') == 'partial' ? 'selected' : '' }}>🟡 Partial</option>
                    <option value="unpaid"  {{ request('status') == 'unpaid' ? 'selected' : '' }}>🔴 Unpaid</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">FROM</label>
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">TO</label>
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-warning btn-sm" style="font-weight: 700;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="{{ route('poultry-sales.index') }}" class="btn btn-outline-secondary btn-sm" style="font-weight: 700;">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </div>
    </form>
</div>

{{-- Table --}}
@if($sales->isEmpty())
    <div class="empty-state-sales">
        <div style="font-size: 80px; opacity: 0.3;">🐔</div>
        <h3 style="font-weight: 800; color: #f59e0b;">No Sales Yet</h3>
        <p style="color: #6b7280;">Record your first poultry sale</p>
        <a href="{{ route('poultry-sales.create') }}" class="btn mt-3" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white; font-weight: 800; padding: 14px 35px; border-radius: 12px;">
            <i class="fas fa-plus"></i> Create First Sale
        </a>
    </div>
@else
    <div class="sales-table">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Sale #</th>
                    <th>Date</th>
                    <th>Batch</th>
                    <th>Customer</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Total</th>
                    <th class="text-right">Paid</th>
                    <th class="text-right">Due</th>
                    <th>Status</th>
                    <th width="120px" class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sales as $sale)
                    <tr>
                        <td><strong style="color: #f59e0b;">{{ $sale->sale_number }}</strong></td>
                        <td>{{ $sale->sale_date->format('d M, Y') }}</td>
                        <td>
                            <strong>{{ $sale->batch->batch_code ?? '-' }}</strong><br>
                            <small class="text-muted">{{ $sale->batch->bird_type ?? '' }}</small>
                        </td>
                        <td>
                            {{ $sale->customer_name ?? '-' }}
                            @if($sale->customer_phone)
                                <br><small class="text-muted">{{ $sale->customer_phone }}</small>
                            @endif
                        </td>
                        <td class="text-right">{{ number_format($sale->quantity, 2) }} {{ $sale->sale_type }}</td>
                        <td class="text-right"><strong>{{ number_format($sale->total_amount, 2) }}</strong></td>
                        <td class="text-right text-success">{{ number_format($sale->paid_amount, 2) }}</td>
                        <td class="text-right text-danger">{{ number_format($sale->due_amount, 2) }}</td>
                        <td>
                            <span class="status-badge {{ $sale->status }}">
                                {{ ucfirst($sale->status) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('poultry-sales.show', $sale) }}" class="action-btn view" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('poultry-sales.invoice', $sale) }}" class="action-btn print" target="_blank" title="Print Invoice">
                                <i class="fas fa-print"></i>
                            </a>
                            <form action="{{ route('poultry-sales.destroy', $sale) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this sale?')">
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

    <div class="mt-3">{{ $sales->withQueryString()->links() }}</div>
@endif

@endsection