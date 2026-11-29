@extends('layouts.master')

@section('title', 'Milk Processing')
@section('page-title', '')
@section('breadcrumb', 'Milk / Processing')

@push('styles')
<style>
    /* 🌟 ORANGE THEME for Milk Processing Index */
    .processing-hero {
        background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 50%, #e8590c 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(255, 107, 53, 0.35);
        position: relative;
        overflow: hidden;
    }
    .processing-hero::before {
        content: '🥛';
        position: absolute;
        font-size: 220px;
        opacity: 0.1;
        right: 30px;
        top: -40px;
        transform: rotate(15deg);
    }
    .processing-hero h2 { font-size: 32px; font-weight: 800; margin: 0; letter-spacing: -1px; }
    .processing-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; }

    .processing-hero .new-btn {
        background: white;
        color: #ff6b35;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        transition: all 0.3s;
        text-decoration: none;
    }
    .processing-hero .new-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.2);
        color: #e8590c;
        text-decoration: none;
    }

    /* Stat cards */
    .stat-card-processing {
        background: white;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-top: 4px solid #ff6b35;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    .stat-card-processing:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.15);
    }
    .stat-card-processing.green { border-top-color: #28a745; }
    .stat-card-processing.blue { border-top-color: #007bff; }
    .stat-card-processing.purple { border-top-color: #6f42c1; }

    .stat-card-processing .icon-bg {
        position: absolute;
        right: -15px;
        bottom: -15px;
        font-size: 80px;
        opacity: 0.08;
    }
    .stat-card-processing .label {
        font-size: 11px;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
    }
    .stat-card-processing .value {
        font-size: 28px;
        font-weight: 800;
        color: #333;
        margin-top: 8px;
        letter-spacing: -1px;
    }

    /* Filter */
    .filter-card-processing {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 4px solid #ff6b35;
    }

    /* Batch cards — unique card-based view */
    .batch-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #ff6b35;
        transition: all 0.3s;
        position: relative;
    }
    .batch-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.15);
    }
    .batch-card.profit-positive { border-left-color: #28a745; }
    .batch-card.profit-negative { border-left-color: #dc3545; }

    .batch-card .product-badge {
        background: linear-gradient(135deg, #ff9a56, #ff6b35);
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 800;
        display: inline-block;
    }

    .batch-card .date-label {
        color: #999;
        font-size: 12px;
        font-weight: 600;
    }

    .batch-card .metric-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 13px;
        border-bottom: 1px dashed #f0f0f0;
    }
    .batch-card .metric-row:last-child { border-bottom: none; }
    .batch-card .metric-label { color: #666; }
    .batch-card .metric-value { font-weight: 700; color: #333; }

    .batch-card .profit-hero-small {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border-radius: 10px;
        padding: 12px 16px;
        margin-top: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .batch-card .profit-hero-small.loss {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
    }
    .batch-card .profit-hero-small .p-label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        color: #28a745;
    }
    .batch-card .profit-hero-small.loss .p-label {
        color: #dc3545;
    }
    .batch-card .profit-hero-small .p-value {
        font-size: 20px;
        font-weight: 800;
        color: #28a745;
    }
    .batch-card .profit-hero-small.loss .p-value {
        color: #dc3545;
    }

    .delete-btn-small {
        background: #fff5f5;
        border: 1px solid #ffcccc;
        color: #dc3545;
        padding: 6px 10px;
        border-radius: 8px;
        font-size: 12px;
        transition: all 0.2s;
        cursor: pointer;
    }
    .delete-btn-small:hover {
        background: #dc3545;
        color: white;
        border-color: #dc3545;
    }

    .empty-state-processing {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
    .empty-state-processing .icon {
        font-size: 100px;
        opacity: 0.3;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')

{{-- HERO — Orange gradient --}}
<div class="processing-hero mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🥛 Milk Processing</h2>
            <div class="subtitle">Premium products from raw milk — Track every batch, every profit</div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('milk-processings.create') }}" class="new-btn">
                <i class="fas fa-plus"></i> New Batch
            </a>
        </div>
    </div>
</div>

{{-- Summary Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card-processing">
            <div class="icon-bg">🥛</div>
            <div class="label">Total Milk Input</div>
            <div class="value">{{ number_format($totals['input_milk'], 1) }} <small style="font-size: 16px; color: #999;">L</small></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-processing blue">
            <div class="icon-bg">📦</div>
            <div class="label">Total Output</div>
            <div class="value">{{ number_format($totals['output'], 1) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-processing green">
            <div class="icon-bg">💰</div>
            <div class="label">Total Revenue</div>
            <div class="value">{{ number_format($totals['revenue'], 0) }} <small style="font-size: 14px; color: #999;">BDT</small></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-processing purple">
            <div class="icon-bg">📈</div>
            <div class="label">Total Profit (Est.)</div>
            <div class="value">{{ number_format($totals['revenue'] - $totals['cost'], 0) }} <small style="font-size: 14px; color: #999;">BDT</small></div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="filter-card-processing mb-4">
    <form method="GET" action="{{ route('milk-processings.index') }}">
        <div class="row">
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
                <label class="small font-weight-bold text-muted">SECTION</label>
                <select name="section_id" class="form-control form-control-sm">
                    <option value="">All Sections</option>
                    @foreach($sections as $section)
                        <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>{{ $section->section_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">PRODUCT</label>
                <input type="text" name="product_name" class="form-control form-control-sm" value="{{ request('product_name') }}" placeholder="e.g. Curd">
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">FROM</label>
                <input type="date" name="from_date" class="form-control form-control-sm" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <label class="small font-weight-bold text-muted">TO</label>
                <input type="date" name="to_date" class="form-control form-control-sm" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-warning btn-sm mr-1" style="flex:1;">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="{{ route('milk-processings.index') }}" class="btn btn-outline-secondary btn-sm" style="flex:1;">Clear</a>
            </div>
        </div>
    </form>
</div>

{{-- Batch Cards --}}
@forelse($processings as $proc)
<div class="batch-card {{ $proc->profit >= 0 ? 'profit-positive' : 'profit-negative' }}">
    <div class="row align-items-center">
        
        {{-- Left: Product + Date --}}
        <div class="col-md-3">
            <span class="product-badge">{{ $proc->product_name }}</span>
            <div class="date-label mt-2">
                <i class="far fa-calendar"></i> {{ $proc->processing_date->format('d M, Y') }}
            </div>
            @if($proc->farm)
                <div class="date-label" style="font-size: 11px;">{{ $proc->farm->farm_name }}</div>
            @endif
        </div>
        
        {{-- Middle: Metrics --}}
        <div class="col-md-6">
            <div class="row">
                <div class="col-3">
                    <div class="metric-row" style="border: none; padding: 0;">
                        <div>
                            <div class="metric-label" style="font-size: 11px;">INPUT</div>
                            <div class="metric-value" style="font-size: 16px;">{{ number_format($proc->input_milk_liters, 1) }} L</div>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="metric-row" style="border: none; padding: 0;">
                        <div>
                            <div class="metric-label" style="font-size: 11px;">OUTPUT</div>
                            <div class="metric-value" style="font-size: 16px;">{{ number_format($proc->output_quantity, 1) }} {{ $proc->unit }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="metric-row" style="border: none; padding: 0;">
                        <div>
                            <div class="metric-label" style="font-size: 11px;">REVENUE</div>
                            <div class="metric-value" style="font-size: 16px; color: #28a745;">{{ number_format($proc->total_value, 0) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="metric-row" style="border: none; padding: 0;">
                        <div>
                            <div class="metric-label" style="font-size: 11px;">COST</div>
                            <div class="metric-value" style="font-size: 16px; color: #dc3545;">{{ number_format($proc->total_cost, 0) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        {{-- Right: Profit + Action --}}
        <div class="col-md-3">
            <div class="profit-hero-small {{ $proc->profit < 0 ? 'loss' : '' }}">
                <div>
                    <div class="p-label">{{ $proc->profit >= 0 ? 'PROFIT' : 'LOSS' }}</div>
                    <div class="p-value">{{ number_format(abs($proc->profit), 2) }} BDT</div>
                </div>
                <form action="{{ route('milk-processings.destroy', $proc) }}" method="POST" onsubmit="return confirm('Delete this batch?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="delete-btn-small">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@empty
<div class="empty-state-processing">
    <div class="icon">🥛</div>
    <h3>No Processing Batches Yet</h3>
    <p class="text-muted">Start by creating your first batch — transform raw milk into premium products</p>
    <a href="{{ route('milk-processings.create') }}" class="btn btn-warning btn-lg mt-3" style="border-radius: 12px; padding: 14px 35px; font-weight: 700;">
        <i class="fas fa-plus"></i> Create First Batch
    </a>
</div>
@endforelse

{{-- Pagination --}}
<div class="mt-3">
    {{ $processings->withQueryString()->links() }}
</div>

@endsection