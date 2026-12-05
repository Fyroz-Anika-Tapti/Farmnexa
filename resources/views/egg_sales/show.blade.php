@extends('layouts.master')

@section('title', 'Egg Sale Details')
@section('page-title', '')
@section('breadcrumb', 'Eggs / Sales / View')

@push('styles')
<style>
    .show-hero {
        background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .show-hero::before { content: '🥚'; position: absolute; font-size: 200px; opacity: 0.1; right: 30px; top: -40px; }
    .show-hero h2 { font-size: 26px; font-weight: 800; margin: 0; position: relative; }
    .show-hero .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; }

    .info-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #8b5cf6;
    }
    .info-card h5 { font-weight: 800; color: #111827; margin-bottom: 18px; }
    .info-row { padding: 8px 0; display: flex; justify-content: space-between; border-bottom: 1px dashed #f3f4f6; }
    .info-row:last-child { border-bottom: none; }
    .info-row .lbl { color: #6b7280; font-weight: 600; font-size: 13px; }
    .info-row .val { font-weight: 700; color: #111827; text-align: right; }

    .amount-hero {
        background: linear-gradient(135deg, #faf5ff, #f3e8ff);
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        border: 2px solid #8b5cf6;
    }
    .amount-hero .lbl { font-size: 12px; color: #6b21a8; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .amount-hero .val { font-size: 40px; font-weight: 800; color: #7c3aed; margin-top: 5px; letter-spacing: -1px; }

    .status-badge-lg {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 25px;
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .status-badge-lg.paid    { background: #d1fae5; color: #065f46; }
    .status-badge-lg.partial { background: #fef3c7; color: #92400e; }
    .status-badge-lg.unpaid  { background: #fee2e2; color: #991b1b; }

    .payment-history-table thead { background: #f0fdf4; }
    .payment-history-table thead th { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; color: #065f46; border: none; }
    .payment-history-table tbody td { border-color: #f0fdf4; padding: 12px 8px; }
</style>
@endpush

@section('content')

<div class="show-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🥚 {{ $eggSale->sale_number }}</h2>
            <div class="subtitle">
                {{ $eggSale->sale_date->format('d M, Y') }} · {{ $eggSale->egg_type }}
            </div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('egg-sales.invoice', $eggSale) }}" target="_blank" class="btn btn-light" style="font-weight: 700;">
                <i class="fas fa-print"></i> Print Invoice
            </a>
            <a href="{{ route('egg-sales.index') }}" class="btn btn-light" style="font-weight: 700;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="row">
    <div class="col-md-7">

        <div class="info-card">
            <h5><i class="fas fa-info-circle" style="color: #8b5cf6;"></i> Sale Information</h5>
            <div class="info-row">
                <span class="lbl">Sale Number</span>
                <span class="val">{{ $eggSale->sale_number }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Egg Type</span>
                <span class="val"><span class="badge badge-info">{{ $eggSale->egg_type }}</span></span>
            </div>
            @if($eggSale->batch)
            <div class="info-row">
                <span class="lbl">Batch</span>
                <span class="val">{{ $eggSale->batch->batch_code }}</span>
            </div>
            @endif
            <div class="info-row">
                <span class="lbl">Farm</span>
                <span class="val">{{ $eggSale->farm->farm_name ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Sale Unit</span>
                <span class="val">{{ strtoupper($eggSale->sale_unit) }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Quantity</span>
                <span class="val">{{ number_format($eggSale->quantity, 2) }} {{ $eggSale->sale_unit }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Unit Price</span>
                <span class="val">{{ number_format($eggSale->unit_price, 2) }} BDT/{{ $eggSale->sale_unit }}</span>
            </div>
        </div>

        @if($eggSale->customer_name)
        <div class="info-card" style="border-left-color: #3b82f6;">
            <h5><i class="fas fa-user text-primary"></i> Customer</h5>
            <div class="info-row">
                <span class="lbl">Name</span>
                <span class="val">{{ $eggSale->customer_name }}</span>
            </div>
            @if($eggSale->customer_phone)
            <div class="info-row">
                <span class="lbl">Phone</span>
                <span class="val">{{ $eggSale->customer_phone }}</span>
            </div>
            @endif
        </div>
        @endif

        @php
            $cleanNotes = preg_replace('/\[\[PAY:.+?\]\]\s*/', '', $eggSale->notes ?? '');
            $cleanNotes = trim($cleanNotes);
        @endphp

        @if($cleanNotes)
        <div class="info-card">
            <h5><i class="fas fa-sticky-note text-warning"></i> Notes</h5>
            <p style="color: #4b5563; margin: 0; white-space: pre-line;">{{ $cleanNotes }}</p>
        </div>
        @endif

    </div>

    <div class="col-md-5">

        <div class="amount-hero mb-3">
            <div class="lbl">Total Amount</div>
            <div class="val">{{ number_format($eggSale->total_amount, 2) }}</div>
            <div style="font-size: 13px; margin-top: 5px;">BDT</div>
        </div>

        <div class="info-card" style="border-left-color: #10b981;">
            <h5><i class="fas fa-money-bill-wave text-success"></i> Payment</h5>
            <div class="info-row">
                <span class="lbl">Total</span>
                <span class="val">{{ number_format($eggSale->total_amount, 2) }} BDT</span>
            </div>
            <div class="info-row">
                <span class="lbl">Paid</span>
                <span class="val" style="color: #10b981;">{{ number_format($eggSale->paid_amount, 2) }} BDT</span>
            </div>
            <div class="info-row">
                <span class="lbl">Due</span>
                <span class="val" style="color: #ef4444;">{{ number_format($eggSale->due_amount, 2) }} BDT</span>
            </div>
            <div class="info-row" style="border: none; padding-top: 15px;">
                <span class="lbl">Status</span>
                <span class="val"><span class="status-badge-lg {{ $eggSale->status }}">{{ ucfirst($eggSale->status) }}</span></span>
            </div>

            @if($eggSale->due_amount > 0)
                <button type="button" class="btn btn-success w-100 mt-3" data-toggle="modal" data-target="#paymentModal"
                        style="border-radius: 10px; padding: 12px; font-weight: 800;">
                    <i class="fas fa-money-bill-wave"></i> Receive Payment ({{ number_format($eggSale->due_amount, 2) }} BDT)
                </button>
            @endif
        </div>

    </div>
</div>

{{-- Payment History --}}
@php
    $paymentHistory = [];
    if ($eggSale->notes) {
        preg_match_all('/\[\[PAY:(.+?)\]\]/', $eggSale->notes, $matches);
        foreach ($matches[1] as $json) {
            $decoded = json_decode($json, true);
            if ($decoded) $paymentHistory[] = $decoded;
        }
    }
@endphp

@if(count($paymentHistory) > 0)
<div class="info-card" style="border-left-color: #10b981;">
    <h5><i class="fas fa-history text-success"></i> Payment History</h5>
    <div class="table-responsive">
        <table class="table table-sm payment-history-table mb-0">
            <thead>
                <tr>
                    <th>Date</th>
                    <th class="text-right">Amount</th>
                    <th>Method</th>
                    <th>Reference</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paymentHistory as $payment)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($payment['date'])->format('d M, Y') }}</td>
                        <td class="text-right"><strong style="color: #10b981;">{{ number_format($payment['amount'], 2) }}</strong> BDT</td>
                        <td><span class="badge badge-info">{{ ucfirst($payment['method']) }}</span></td>
                        <td>{{ $payment['reference'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background: #f0fdf4; font-weight: 800;">
                    <td><strong>Total Paid</strong></td>
                    <td class="text-right"><strong style="color: #10b981;">{{ number_format($eggSale->paid_amount, 2) }} BDT</strong></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endif

{{-- Payment Modal --}}
@if($eggSale->due_amount > 0)
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none;">
            <form action="{{ route('egg-sales.payment', $eggSale) }}" method="POST">
                @csrf
                <div class="modal-header" style="background: linear-gradient(135deg, #10b981, #14b8a6); color: white; border: none;">
                    <h5 class="modal-title"><i class="fas fa-money-bill-wave"></i> Receive Payment</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div style="background: #f0fdf4; border-radius: 10px; padding: 15px; margin-bottom: 18px;">
                        <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                            <span style="color: #6b7280;">Total:</span>
                            <strong>{{ number_format($eggSale->total_amount, 2) }} BDT</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                            <span style="color: #6b7280;">Already Paid:</span>
                            <strong style="color: #10b981;">{{ number_format($eggSale->paid_amount, 2) }} BDT</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 8px 0 4px 0; border-top: 1px dashed #d1fae5; margin-top: 5px;">
                            <span style="color: #6b7280; font-weight: 800;">Remaining Due:</span>
                            <strong style="color: #ef4444; font-size: 18px;">{{ number_format($eggSale->due_amount, 2) }} BDT</strong>
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="font-weight: 800; font-size: 11px; color: #6b7280; text-transform: uppercase;">Amount (BDT) *</label>
                        <input type="number" step="0.01" name="amount" class="form-control"
                               value="{{ $eggSale->due_amount }}" min="0.01" max="{{ $eggSale->due_amount }}"
                               style="font-size: 18px; font-weight: 800; border: 2px solid #10b981;" required>
                    </div>
                    <div class="form-group">
                        <label style="font-weight: 800; font-size: 11px; color: #6b7280; text-transform: uppercase;">Payment Date *</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="form-group">
                        <label style="font-weight: 800; font-size: 11px; color: #6b7280; text-transform: uppercase;">Payment Method *</label>
                        <select name="payment_method" class="form-control" required>
                            <option value="cash">💵 Cash</option>
                            <option value="bkash">📱 bKash</option>
                            <option value="nagad">📱 Nagad</option>
                            <option value="rocket">📱 Rocket</option>
                            <option value="bank">🏦 Bank</option>
                            <option value="cheque">📝 Cheque</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label style="font-weight: 800; font-size: 11px; color: #6b7280; text-transform: uppercase;">Reference No</label>
                        <input type="text" name="reference_no" class="form-control" placeholder="Trx ID / Cheque #">
                    </div>
                </div>
                <div class="modal-footer" style="background: #f9fafb; border: none;">
                    <button type="button" class="btn btn-light" data-dismiss="modal" style="font-weight: 700;">Cancel</button>
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #10b981, #14b8a6); color: white; font-weight: 800; padding: 10px 30px; border-radius: 8px;">
                        <i class="fas fa-check"></i> Save Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection