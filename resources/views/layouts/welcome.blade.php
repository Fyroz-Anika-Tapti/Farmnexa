@extends('layouts.master')

@section('title', 'Dashboard')
@section('page-title', '')
@section('breadcrumb', 'Dashboard')

@push('styles')
<style>
    .dash-kpi {
        border-radius: 14px;
        color: white;
        padding: 22px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        position: relative;
        overflow: hidden;
        transition: all 0.3s;
    }
    .dash-kpi:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.18); }
    .dash-kpi.milk  { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .dash-kpi.egg   { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .dash-kpi.bird  { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .dash-kpi.sale  { background: linear-gradient(135deg, #10b981, #059669); }
    .dash-kpi h3 { font-size: 32px; font-weight: 800; margin: 0; letter-spacing: -1px; }
    .dash-kpi p { font-size: 13px; margin: 5px 0 0 0; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; font-weight: 600; }
    .dash-kpi .icon-bg {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 90px;
        opacity: 0.15;
    }

    .info-box-custom {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s;
    }
    .info-box-custom:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
    .info-box-custom .icon-circle {
        width: 55px;
        height: 55px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }
    .info-box-custom .icon-circle.farms   { background: #eff6ff; color: #3b82f6; }
    .info-box-custom .icon-circle.animals { background: #dcfce7; color: #10b981; }
    .info-box-custom .icon-circle.batches { background: #fef3c7; color: #f59e0b; }
    .info-box-custom .icon-circle.users   { background: #fee2e2; color: #ef4444; }
    .info-box-custom .details .num {
        font-size: 26px;
        font-weight: 800;
        color: #111827;
        line-height: 1;
    }
    .info-box-custom .details .lbl {
        font-size: 12px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 4px;
        font-weight: 600;
    }

    .quick-action-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 22px;
        border-radius: 10px;
        font-weight: 700;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.2s;
        margin: 5px;
        color: white;
    }
    .quick-action-btn:hover { transform: translateY(-2px); color: white; text-decoration: none; }
    .qa-milk  { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .qa-egg   { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .qa-sale  { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .qa-batch { background: linear-gradient(135deg, #10b981, #059669); }
    .qa-animal{ background: linear-gradient(135deg, #ef4444, #dc2626); }

    .recent-item {
        padding: 12px 0;
        border-bottom: 1px dashed #f3f4f6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .recent-item:last-child { border-bottom: none; }
    .recent-item .info .title { font-weight: 700; color: #111; font-size: 13px; }
    .recent-item .info .sub   { font-size: 11px; color: #9ca3af; margin-top: 2px; }
    .recent-item .amt { font-weight: 800; color: #10b981; font-size: 14px; }

    .low-stock-alert {
        padding: 12px 15px;
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        border-radius: 8px;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .welcome-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 20px;
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.35);
        position: relative;
        overflow: hidden;
    }
    .welcome-card::before {
        content: '🌾';
        position: absolute;
        font-size: 200px;
        opacity: 0.1;
        right: 30px;
        top: -40px;
    }
    .welcome-card h3 { font-size: 26px; font-weight: 800; margin: 0; position: relative; }
    .welcome-card p { font-size: 14px; opacity: 0.9; margin-top: 5px; position: relative; }
</style>
@endpush

@section('content')
<section class="content">
    <div class="container-fluid">

        {{-- Welcome Card --}}
        <div class="welcome-card">
            <h3>👋 Welcome back, {{ auth()->user()->name }}!</h3>
            <p>Here's your farm overview for {{ now()->format('l, d M Y') }}</p>
        </div>

        {{-- KPI Cards --}}
        <div class="row mb-3">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="dash-kpi milk">
                    <div class="icon-bg">🥛</div>
                    <h3>{{ number_format($milkToday, 1) }} L</h3>
                    <p>Milk Today</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="dash-kpi egg">
                    <div class="icon-bg">🥚</div>
                    <h3>{{ number_format($eggsToday) }}</h3>
                    <p>Eggs Today</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="dash-kpi bird">
                    <div class="icon-bg">🐔</div>
                    <h3>{{ number_format($birdsActive) }}</h3>
                    <p>Active Birds</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="dash-kpi sale">
                    <div class="icon-bg">💰</div>
                    <h3>৳ {{ number_format($salesToday, 0) }}</h3>
                    <p>Sales Today</p>
                </div>
            </div>
        </div>

        {{-- Farm Stats --}}
        <div class="row mb-3">
            <div class="col-md-3 col-6 mb-3">
                <div class="info-box-custom">
                    <div class="icon-circle farms"><i class="fas fa-tractor"></i></div>
                    <div class="details">
                        <div class="num">{{ $totalFarms }}</div>
                        <div class="lbl">Farms</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="info-box-custom">
                    <div class="icon-circle animals"><i class="fas fa-cow"></i></div>
                    <div class="details">
                        <div class="num">{{ $totalAnimals }}</div>
                        <div class="lbl">Animals</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="info-box-custom">
                    <div class="icon-circle batches"><i class="fas fa-drumstick-bite"></i></div>
                    <div class="details">
                        <div class="num">{{ $totalBatches }}</div>
                        <div class="lbl">Active Batches</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="info-box-custom">
                    <div class="icon-circle users"><i class="fas fa-users"></i></div>
                    <div class="details">
                        <div class="num">{{ $totalUsers }}</div>
                        <div class="lbl">Users</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="card mb-3" style="border-radius: 14px;">
            <div class="card-header" style="background: white; border-bottom: 2px solid #f3f4f6;">
                <h5 style="font-weight: 800; margin: 0;">🚀 Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('milk-productions.create') }}" class="quick-action-btn qa-milk">
                    <i class="fas fa-plus"></i> Add Milk
                </a>
                <a href="{{ route('egg-productions.create') }}" class="quick-action-btn qa-egg">
                    <i class="fas fa-plus"></i> Add Eggs
                </a>
                <a href="{{ route('poultry-sales.create') }}" class="quick-action-btn qa-sale">
                    <i class="fas fa-plus"></i> New Poultry Sale
                </a>
                <a href="{{ route('egg-sales.create') }}" class="quick-action-btn qa-egg">
                    <i class="fas fa-plus"></i> New Egg Sale
                </a>
                <a href="{{ route('poultry-batches.create') }}" class="quick-action-btn qa-batch">
                    <i class="fas fa-plus"></i> New Batch
                </a>
                <a href="{{ route('animals.create') }}" class="quick-action-btn qa-animal">
                    <i class="fas fa-plus"></i> New Animal
                </a>
            </div>
        </div>

        {{-- Recent Activity --}}
        <div class="row">
            {{-- Recent Poultry Sales --}}
            <div class="col-md-6 mb-3">
                <div class="card" style="border-radius: 14px;">
                    <div class="card-header" style="background: white; border-bottom: 2px solid #f3f4f6;">
                        <h5 style="font-weight: 800; margin: 0;">
                            <i class="fas fa-history text-warning"></i> Recent Poultry Sales
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($recentPoultrySales as $sale)
                            <div class="recent-item">
                                <div class="info">
                                    <div class="title">{{ $sale->sale_number }}</div>
                                    <div class="sub">
                                        {{ $sale->batch->batch_code ?? 'N/A' }} · 
                                        {{ $sale->customer_name ?? 'Walk-in' }} · 
                                        {{ $sale->sale_date->format('d M') }}
                                    </div>
                                </div>
                                <div class="amt">{{ number_format($sale->total_amount, 0) }}৳</div>
                            </div>
                        @empty
                            <p class="text-muted mb-0 text-center py-3">No sales yet</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Low Stock --}}
            <div class="col-md-6 mb-3">
                <div class="card" style="border-radius: 14px;">
                    <div class="card-header" style="background: white; border-bottom: 2px solid #f3f4f6;">
                        <h5 style="font-weight: 800; margin: 0;">
                            <i class="fas fa-exclamation-triangle text-danger"></i> Low Stock Alerts
                        </h5>
                    </div>
                    <div class="card-body">
                        @forelse($lowStockItems as $item)
                            <div class="low-stock-alert">
                                <strong>{{ $item->item_name }}</strong> — 
                                Stock: {{ number_format($item->current_stock, 1) }} {{ $item->unit }}
                                (Reorder: {{ number_format($item->reorder_level, 1) }})
                            </div>
                        @empty
                            <p class="text-success mb-0 text-center py-3">
                                ✅ All stock levels are healthy
                            </p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection