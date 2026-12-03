@extends('layouts.master')

@section('title', 'Sale Details')
@section('page-title', '')
@section('breadcrumb', 'Poultry / Sales / View')

@push('styles')
<style>
    .show-hero {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .show-hero::before {
        content: '🐔';
        position: absolute;
        font-size: 200px;
        opacity: 0.1;
        right: 30px;
        top: -40px;
    }
    .show-hero h2 { font-size: 26px; font-weight: 800; margin: 0; position: relative; }
    .show-hero .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; }

    .info-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #f59e0b;
    }
    .info-card h5 {
        font-weight: 800;
        color: #111827;
        margin-bottom: 18px;
    }
    .info-row {
        padding: 8px 0;
        display: flex;
        justify-content: space-between;
        border-bottom: 1px dashed #f3f4f6;
    }
    .info-row:last-child { border-bottom: none; }
    .info-row .lbl { color: #6b7280; font-weight: 600; font-size: 13px; }
    .info-row .val { font-weight: 700; color: #111827; text-align: right; }

    .amount-hero {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        border-radius: 16px;
        padding: 30px;
        text-align: center;
        border: 2px solid #f59e0b;
    }
    .amount-hero .lbl {
        font-size: 12px;
        color: #92400e;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
    }
    .amount-hero .val {
        font-size: 40px;
        font-weight: 800;
        color: #d97706;
        margin-top: 5px;
        letter-spacing: -1px;
    }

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

    .payment-history-table thead {
        background: #f0fdf4;
    }
    .payment-history-table thead th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
        color: #065f46;
        border: none;
    }
    .payment-history-table tbody td {
        border-color: #f0fdf4;
        padding: 12px 8px;
        vertical-align: middle;
    }

    .modal-content {
        border-radius: 16px;
        overflow: hidden;
        border: none;
    }
    .modal-header {
        border: none;
    }
    .modal-footer {
        border: none;
    }
    .modal-body label {
        font-weight: 800;
        font-size: 11px;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endpush

@section('content')

{{-- Show Hero --}}
<div class="show-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>💰 {{ $poultrySale->sale_number }}</h2>
            <div class="subtitle">
                {{ $poultrySale->sale_date->format('d M, Y') }}
                · {{ $poultrySale->batch->batch_code ?? '-' }}
                · {{ $poultrySale->batch->bird_type ?? '' }}
            </div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('poultry-sales.invoice', $poultrySale) }}" target="_blank" class="btn btn-light" style="font-weight: 700; border-radius: 10px;">
                <i class="fas fa-print"></i> Print Invoice
            </a>
            <a href="{{ route('poultry-sales.index') }}" class="btn btn-light" style="font-weight: 700; border-radius: 10px;">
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
    {{-- Left Column --}}
    <div class="col-md-7">

        {{-- Sale Info --}}
        <div class="info-card">
            <h5><i class="fas fa-info-circle text-warning"></i> Sale Information</h5>
            <div class="info-row">
                <span class="lbl">Sale Number</span>
                <span class="val">{{ $poultrySale->sale_number }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Batch</span>
                <span class="val">{{ $poultrySale->batch->batch_code ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Bird Type</span>
                <span class="val">{{ $poultrySale->batch->bird_type ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Farm</span>
                <span class="val">{{ $poultrySale->farm->farm_name ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Cost Centre</span>
                <span class="val">{{ $poultrySale->costCentre->centre_name ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Sale Type</span>
                <span class="val">{{ strtoupper($poultrySale->sale_type) }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Quantity</span>
                <span class="val">{{ number_format($poultrySale->quantity, 2) }} {{ $poultrySale->sale_type }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Unit Price</span>
                <span class="val">{{ number_format($poultrySale->unit_price, 2) }} BDT/{{ $poultrySale->sale_type }}</span>
            </div>
        </div>

        {{-- Customer --}}
        @if($poultrySale->customer_name)
        <div class="info-card" style="border-left-color: #3b82f6;">
            <h5><i class="fas fa-user text-primary"></i> Customer</h5>
            <div class="info-row">
                <span class="lbl">Name</span>
                <span class="val">{{ $poultrySale->customer_name }}</span>
            </div>
            @if($poultrySale->customer_phone)
            <div class="info-row">
                <span class="lbl">Phone</span>
                <span class="val">{{ $poultrySale->customer_phone }}</span>
            </div>
            @endif
        </div>
        @endif

        {{-- Clean Notes (PAY marker filter করা) --}}
        @php
            $cleanNotes = preg_replace('/\[\[PAY:.+?\]\]\s*/', '', $poultrySale->notes ?? '');
            $cleanNotes = trim($cleanNotes);
        @endphp

        @if($cleanNotes)
        <div class="info-card">
            <h5><i class="fas fa-sticky-note text-warning"></i> Notes</h5>
            <p style="color: #4b5563; margin: 0; white-space: pre-line;">{{ $cleanNotes }}</p>
        </div>
        @endif

    </div>

    {{-- Right Column --}}
    <div class="col-md-5">

        {{-- Amount Hero --}}
        <div class="amount-hero mb-3">
            <div class="lbl">Total Amount</div>
            <div class="val">{{ number_format($poultrySale->total_amount, 2) }}</div>
            <div style="font-size: 13px; margin-top: 5px;">BDT</div>
        </div>

        {{-- Payment Info --}}
        <div class="info-card" style="border-left-color: #10b981;">
            <h5><i class="fas fa-money-bill-wave text-success"></i> Payment</h5>
            <div class="info-row">
                <span class="lbl">Total</span>
                <span class="val">{{ number_format($poultrySale->total_amount, 2) }} BDT</span>
            </div>
            <div class="info-row">
                <span class="lbl">Paid</span>
                <span class="val" style="color: #10b981;">{{ number_format($poultrySale->paid_amount, 2) }} BDT</span>
            </div>
            <div class="info-row">
                <span class="lbl">Due</span>
                <span class="val" style="color: #ef4444;">{{ number_format($poultrySale->due_amount, 2) }} BDT</span>
            </div>
            <div class="info-row" style="border: none; padding-top: 15px;">
                <span class="lbl">Status</span>
                <span class="val">
                    <span class="status-badge-lg {{ $poultrySale->status }}">
                        {{ ucfirst($poultrySale->status) }}
                    </span>
                </span>
            </div>

            {{-- Due থাকলে Receive Payment বাটন --}}
            @if($poultrySale->due_amount > 0)
                <button type="button" class="btn btn-success w-100 mt-3" data-toggle="modal" data-target="#paymentModal"
                        style="border-radius: 10px; padding: 12px; font-weight: 800;">
                    <i class="fas fa-money-bill-wave"></i> Receive Payment ({{ number_format($poultrySale->due_amount, 2) }} BDT)
                </button>
            @endif
        </div>

    </div>
</div>

{{-- ========== PAYMENT HISTORY (notes থেকে parse) ========== --}}
@php
    $paymentHistory = [];
    if ($poultrySale->notes) {
        preg_match_all('/\[\[PAY:(.+?)\]\]/', $poultrySale->notes, $matches);
        foreach ($matches[1] as $json) {
            $decoded = json_decode($json, true);
            if ($decoded) {
                $paymentHistory[] = $decoded;
            }
        }
    }
@endphp

@if(count($paymentHistory) > 0)
<div class="info-card" style="border-left-color: #10b981;">
    <h5><i class="fas fa-history text-success"></i> Payment History <span class="badge badge-success">{{ count($paymentHistory) }}</span></h5>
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
                        <td class="text-right">
                            <strong style="color: #10b981;">{{ number_format($payment['amount'], 2) }}</strong> BDT
                        </td>
                        <td>
                            <span class="badge badge-info">{{ ucfirst($payment['method']) }}</span>
                        </td>
                        <td>{{ $payment['reference'] ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background: #f0fdf4; font-weight: 800;">
                    <td><strong>Total Paid</strong></td>
                    <td class="text-right"><strong style="color: #10b981;">{{ number_format($poultrySale->paid_amount, 2) }} BDT</strong></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endif

{{-- ========== PAYMENT MODAL ========== --}}
@if($poultrySale->due_amount > 0)
<div class="modal fade" id="paymentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('poultry-sales.payment', $poultrySale) }}" method="POST">
                @csrf
                <div class="modal-header" style="background: linear-gradient(135deg, #10b981, #14b8a6); color: white;">
                    <h5 class="modal-title"><i class="fas fa-money-bill-wave"></i> Receive Payment</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">

                    {{-- Summary --}}
                    <div style="background: #f0fdf4; border-radius: 10px; padding: 15px; margin-bottom: 18px;">
                        <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                            <span style="color: #6b7280;">Total:</span>
                            <strong>{{ number_format($poultrySale->total_amount, 2) }} BDT</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 4px 0;">
                            <span style="color: #6b7280;">Already Paid:</span>
                            <strong style="color: #10b981;">{{ number_format($poultrySale->paid_amount, 2) }} BDT</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 8px 0 4px 0; border-top: 1px dashed #d1fae5; margin-top: 5px;">
                            <span style="color: #6b7280; font-weight: 800;">Remaining Due:</span>
                            <strong style="color: #ef4444; font-size: 18px;">{{ number_format($poultrySale->due_amount, 2) }} BDT</strong>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Amount (BDT) *</label>
                        <input type="number" step="0.01" name="amount" class="form-control"
                               value="{{ $poultrySale->due_amount }}"
                               min="0.01"
                               max="{{ $poultrySale->due_amount }}"
                               style="font-size: 18px; font-weight: 800; border: 2px solid #10b981;" required>
                    </div>

                    <div class="form-group">
                        <label>Payment Date *</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Payment Method *</label>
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
                        <label>Reference No</label>
                        <input type="text" name="reference_no" class="form-control" placeholder="Trx ID / Cheque #">
                    </div>
                </div>
                <div class="modal-footer" style="background: #f9fafb;">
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