@extends('layouts.master')

@section('title', 'Egg Prices')
@section('page-title', '')
@section('breadcrumb', 'Eggs / Daily Prices')

@push('styles')
<style>
    .price-hero {
        background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 50%, #d946ef 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .price-hero::before { content: '🥚'; position: absolute; font-size: 200px; opacity: 0.1; right: 30px; top: -40px; }
    .price-hero h2 { font-size: 30px; font-weight: 800; margin: 0; position: relative; }
    .price-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; position: relative; }

    .price-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #8b5cf6;
    }

    .egg-row {
        display: flex;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .egg-row:last-child { border-bottom: none; }
    .egg-icon-lg {
        width: 50px; height: 50px;
        background: linear-gradient(135deg, #ede9fe, #f3e8ff);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 26px;
        flex-shrink: 0;
    }
    .egg-name-lg { font-weight: 800; font-size: 16px; color: #111827; margin-left: 15px; }
    .egg-name-lg small { font-size: 11px; color: #6b7280; display: block; font-weight: 500; }

    .price-input-group { position: relative; }
    .price-input-group input {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 45px 10px 12px;
        font-size: 14px;
        font-weight: 700;
        color: #111827;
        text-align: right;
        transition: all 0.2s;
    }
    .price-input-group input:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
    }
    .price-input-group .suffix {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 11px;
        color: #9ca3af;
        font-weight: 600;
        pointer-events: none;
    }

    .save-all-btn {
        background: linear-gradient(135deg, #8b5cf6, #a855f7);
        color: white;
        border: none;
        padding: 16px 45px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 15px;
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
        transition: all 0.3s;
        cursor: pointer;
    }
    .save-all-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(139, 92, 246, 0.4); }

    .history-table { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
    .history-table thead { background: #1f2937; color: white; }
    .history-table thead th { padding: 14px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; border: none; }
    .history-table tbody td { padding: 12px 14px; border-color: #f3f4f6; }
    .history-table tbody tr:hover { background: #faf5ff; }
</style>
@endpush

@section('content')

<div class="price-hero">
    <h2>🥚 Daily Egg Prices</h2>
    <div class="subtitle">Set today's selling prices for each egg type</div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

<form action="{{ route('egg-prices.store') }}" method="POST">
    @csrf

    <div class="price-card">
        <div class="mb-4" style="display: flex; align-items: center; gap: 15px;">
            <label style="font-weight: 800; color: #6b7280; text-transform: uppercase; font-size: 11px; letter-spacing: 1px; margin: 0;">📅 PRICE DATE</label>
            <input type="date" name="price_date" class="form-control" style="max-width: 250px; border: 2px solid #8b5cf6; border-radius: 10px; font-weight: 700;" value="{{ $selectedDate }}" onchange="window.location.href='{{ route('egg-prices.index') }}?date='+this.value">
        </div>

        <hr>

        @php
            $eggTypes = [
                'Layer'       => '🥚',
                'Sonali'      => '🐓',
                'Hash'        => '🦆',
                'Quail'       => '🐦',
                'Double Yolk' => '🥚🥚',
            ];
        @endphp

        @foreach($eggTypes as $type => $icon)
            @php $price = $prices[$type] ?? null; @endphp
            <div class="egg-row">
                <div class="egg-icon-lg">{{ $icon }}</div>
                <div class="egg-name-lg">
                    {{ $type }}
                    <small>Tray / Dozen / Piece</small>
                </div>
                <input type="hidden" name="prices[{{ $loop->index }}][egg_type]" value="{{ $type }}">

                <div class="row ml-auto" style="width: 65%;">
                    <div class="col-md-4">
                        <div class="price-input-group">
                            <input type="number" step="0.01" name="prices[{{ $loop->index }}][rate_per_tray]" value="{{ $price?->rate_per_tray ?? 0 }}" placeholder="0.00" min="0">
                            <span class="suffix">/tray</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="price-input-group">
                            <input type="number" step="0.01" name="prices[{{ $loop->index }}][rate_per_dozen]" value="{{ $price?->rate_per_dozen ?? 0 }}" placeholder="0.00" min="0">
                            <span class="suffix">/dozen</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="price-input-group">
                            <input type="number" step="0.01" name="prices[{{ $loop->index }}][rate_per_piece]" value="{{ $price?->rate_per_piece ?? 0 }}" placeholder="0.00" min="0">
                            <span class="suffix">/pc</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <hr>

        <div class="text-right">
            <button type="submit" class="save-all-btn">
                <i class="fas fa-save"></i> Save All Prices
            </button>
        </div>
    </div>
</form>

{{-- History --}}
<div class="mt-4">
    <h5 style="font-weight: 800; color: #111827;">
        <i class="fas fa-history" style="color: #8b5cf6;"></i> Price History
    </h5>
    @if($history->isEmpty())
        <div class="alert alert-info" style="border-radius: 12px;">No price history yet. Set your first prices above.</div>
    @else
        <div class="history-table">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Egg Type</th>
                        <th class="text-right">Per Tray</th>
                        <th class="text-right">Per Dozen</th>
                        <th class="text-right">Per Piece</th>
                        <th width="60px"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($history as $h)
                        <tr>
                            <td><strong>{{ $h->price_date->format('d M, Y') }}</strong></td>
                            <td><span class="badge badge-info" style="padding: 5px 12px; font-size: 12px;">{{ $h->egg_type }}</span></td>
                            <td class="text-right"><strong style="color: #8b5cf6;">{{ number_format($h->rate_per_tray, 2) }}</strong></td>
                            <td class="text-right"><strong style="color: #a855f7;">{{ number_format($h->rate_per_dozen, 2) }}</strong></td>
                            <td class="text-right"><strong style="color: #d946ef;">{{ number_format($h->rate_per_piece, 2) }}</strong></td>
                            <td>
                                <form action="{{ route('egg-prices.destroy', $h) }}" method="POST" onsubmit="return confirm('Delete?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $history->withQueryString()->links() }}</div>
    @endif
</div>

@endsection