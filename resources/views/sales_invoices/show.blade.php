@extends('layouts.master')

@section('title', 'Invoice Details')
@section('page-title', 'Sales Invoice')
@section('breadcrumb', 'Sales / Invoices / View')

@section('content')
<style>
    .print-only { display: none; }
    @media print {
        .main-header, .main-sidebar, .main-footer, .content-header, .card-tools, .card-header { display: none !important; }
        .content-wrapper { margin: 0 !important; padding: 0 !important; }
        .card { border: none !important; box-shadow: none !important; }
        body { background: white !important; }
        .container-fluid { padding: 0 !important; }
        .no-print, .admin-only { display: none !important; }
        .print-only { display: block !important; }
        .invoice-print-header { border-bottom: 3px solid #81c408; margin-bottom: 20px; padding-bottom: 12px; }
        .invoice-print-brand { color: #81c408; font-size: 28px; font-weight: bold; }
        .invoice-print-title { font-size: 18px; font-weight: bold; margin-top: 8px; }
        .invoice-print-details { margin-top: 15px; }
        .invoice-print-details td { border: 0 !important; padding: 3px 8px !important; }
        .invoice-print-summary { width: 55%; margin-left: auto; }
        .invoice-print-summary td { padding: 5px 8px !important; }
        .invoice-print-payment { border-top: 1px solid #ddd; margin-top: 18px; padding-top: 12px; }
        .invoice-print-footer { border-top: 1px solid #ddd; margin-top: 25px; padding-top: 10px; text-align: center; color: #666; }
        table { page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
    }
</style>
<div class="card">
    <div class="card-header">
    <h3 class="card-title">Invoice: {{ $salesInvoice->invoice_number }}</h3>
    <div class="card-tools">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="fas fa-print"></i> Print
        </button>
        <a href="{{ route('sales-invoices.index') }}" class="btn btn-default btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>
    <div class="card-body">
    <div class="print-only invoice-print-header">
        <div class="invoice-print-brand">Safe Protein</div>
        <div class="invoice-print-title">CUSTOMER INVOICE</div>
        <table class="invoice-print-details">
            <tr>
                <td><strong>Invoice No:</strong> {{ $salesInvoice->invoice_number }}</td>
                <td><strong>Invoice Date:</strong> {{ $salesInvoice->invoice_date->format('d M, Y') }}</td>
            </tr>
            <tr>
                <td><strong>Customer:</strong> {{ $salesInvoice->customer->customer_name }}</td>
                <td><strong>Customer Type:</strong> {{ ucfirst($salesInvoice->customer->customer_type ?: 'retail') }}</td>
            </tr>
            <tr>
                <td><strong>Phone:</strong> {{ $salesInvoice->customer_phone ?: ($salesInvoice->customer->phone ?: '-') }}</td>
                <td><strong>Email:</strong> {{ $salesInvoice->customer->email ?: '-' }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>Delivery Address:</strong> {{ $salesInvoice->shipping_address ?: ($salesInvoice->customer->address ?: '-') }}</td>
            </tr>
        </table>
    </div>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <div class="row no-print">
            <div class="col-md-6">
                <p><strong>Customer:</strong> {{ $salesInvoice->customer->customer_name }}</p>
                <p><strong>Customer Type:</strong> {{ ucfirst($salesInvoice->customer->customer_type ?: 'retail') }}</p>
                <p><strong>Farm:</strong> {{ $salesInvoice->farm->farm_name }}</p>
                <p><strong>Invoice Date:</strong> {{ $salesInvoice->invoice_date->format('d M, Y') }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Status:</strong>
                    <span class="badge badge-{{ $salesInvoice->status === 'paid' ? 'success' : ($salesInvoice->status === 'partial' ? 'warning' : 'danger') }}">
                        {{ ucfirst($salesInvoice->status) }}
                    </span>
                </p>
                <p><strong>Due Date:</strong> {{ $salesInvoice->due_date?->format('d M, Y') ?? '-' }}</p>
                <p><strong>Created By:</strong> {{ $salesInvoice->createdBy->name ?? '-' }}</p>
            </div>
        </div>
        <hr class="no-print">
        <div class="row admin-only">
            <div class="col-md-6">
                <h5>Customer Order Status</h5>
                <form method="POST" action="{{ route('sales-invoices.order-status', $salesInvoice) }}">
                    @csrf
                    <div class="form-group">
                        <label>Status</label>
                        <select name="order_status" class="form-control" required>
                            @foreach(['Order Placed', 'Order Confirmed', 'Processing', 'Packed', 'Shipped', 'Out for Delivery', 'Delivered', 'Cancelled'] as $status)
                                <option value="{{ $status }}" {{ $salesInvoice->order_status === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Update Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Update Order Status</button>
                </form>
            </div>
            <div class="col-md-6">
                <h5>Tracking Timeline</h5>
                @if($salesInvoice->statusHistory->isEmpty())
                    <p class="text-muted">No tracking updates yet.</p>
                @else
                    @foreach($salesInvoice->statusHistory as $history)
                        <div class="mb-2">
                            <strong>{{ $history->status }}</strong>
                            <small class="text-muted d-block">{{ $history->created_at->format('d M, Y h:i A') }} by {{ $history->createdBy->name ?? 'System' }}</small>
                            @if($history->notes)<div class="small">{{ $history->notes }}</div>@endif
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
        <hr class="no-print">
        <h5>Items</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Line Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salesInvoice->lines as $line)
                <tr>
                    <td>{{ $line->product_name ?: (optional($line->product)->product_name ?: 'Unknown Product') }}</td>
                    <td>{{ number_format($line->quantity, 2) }} {{ $line->product_unit ?: (optional($line->product)->unit ?: '-') }}</td>
                    <td>{{ number_format($line->unit_price, 2) }} BDT</td>
                    <td>{{ number_format($line->line_total, 2) }} BDT</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="row mt-3">
            <div class="col-md-4 offset-md-8">
                <table class="table">
                    <tr><td>Subtotal:</td><td>{{ number_format($salesInvoice->subtotal, 2) }} BDT</td></tr>
                    <tr><td>Tax:</td><td>{{ number_format($salesInvoice->tax_amount, 2) }} BDT</td></tr>
                    <tr><td>Delivery Charge:</td><td>{{ number_format($salesInvoice->shipping_amount, 2) }} BDT</td></tr>
                    <tr><td>Discount:</td><td>{{ number_format($salesInvoice->discount_amount, 2) }} BDT</td></tr>
                    <tr><td><strong>Total:</strong></td><td><strong>{{ number_format($salesInvoice->total_amount, 2) }} BDT</strong></td></tr>
                    <tr><td>Paid:</td><td class="text-success">{{ number_format($salesInvoice->paid_amount, 2) }} BDT</td></tr>
                    <tr><td><strong>Due:</strong></td><td class="text-danger"><strong>{{ number_format($salesInvoice->due_amount, 2) }} BDT</strong></td></tr>
                </table>
            </div>
        </div>
        <div class="print-only invoice-print-payment">
            <p><strong>Payment Method:</strong> {{ $salesInvoice->payment_method ?: '-' }}</p>
            <p><strong>Payment Status:</strong>
                @if($salesInvoice->payment_method === 'Cash on Delivery' && $salesInvoice->status === 'unpaid')
                    Pending until collected
                @elseif($salesInvoice->status === 'paid')
                    Paid
                @elseif($salesInvoice->status === 'partial')
                    Partially Paid
                @else
                    Unpaid
                @endif
            </p>
            <p><strong>Paid Amount:</strong> {{ number_format($salesInvoice->paid_amount, 2) }} BDT</p>
            <p><strong>Due Amount:</strong> {{ number_format($salesInvoice->due_amount, 2) }} BDT</p>
        </div>
        <div class="print-only invoice-print-footer">
            Thank you for shopping with Safe Protein.
        </div>
    </div>
                <hr class="admin-only">
            <div class="admin-only">
            <h5><i class="fas fa-money-bill-wave"></i> Record Payment</h5>
            @if($salesInvoice->due_amount > 0)
                <form method="POST" action="{{ route('sales-invoices.payment', $salesInvoice) }}" class="mb-4">
                    @csrf
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Amount (Due: {{ number_format($salesInvoice->due_amount, 2) }} BDT)</label>
                                <input type="number" name="amount" step="0.01" min="0.01" max="{{ $salesInvoice->due_amount }}" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Method</label>
                                <select name="payment_method" class="form-control" required>
                                    <option value="cash">Cash</option>
                                    <option value="bank">Bank</option>
                                    <option value="mobile banking">Mobile Banking</option>
                                    <option value="card">Card</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Reference</label>
                                <input type="text" name="reference_no" maxlength="100" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Notes</label>
                                <input type="text" name="notes" class="form-control">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm">Record Payment</button>
                </form>
            @else
                <p class="text-success">This invoice is fully paid.</p>
            @endif
            <h5><i class="fas fa-money-bill-wave"></i> Payment History</h5>
            @if($salesInvoice->payments->isEmpty())
                <p class="text-muted">No payments yet.</p>
            @else
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Payment #</th>
                            <th>Date</th>
                            <th class="text-right">Amount</th>
                            <th>Method</th>
                            <th>Reference</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($salesInvoice->payments as $pay)
                        <tr>
                            <td>{{ $pay->payment_number }}</td>
                            <td>{{ $pay->payment_date->format('d M, Y') }}</td>
                            <td class="text-right">{{ number_format($pay->amount, 2) }} BDT</td>
                            <td><span class="badge badge-info">{{ ucfirst($pay->payment_method) }}</span></td>
                            <td>{{ $pay->reference_no ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
            </div>
</div>
@endsection