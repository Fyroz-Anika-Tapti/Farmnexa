<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $eggSale->sale_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; padding: 30px; color: #333; background: #f5f5f5; }
        .container { max-width: 850px; margin: 0 auto; background: white; padding: 45px; box-shadow: 0 2px 20px rgba(0,0,0,0.1); }

        .invoice-header { display: flex; justify-content: space-between; border-bottom: 3px solid #8b5cf6; padding-bottom: 25px; margin-bottom: 30px; }
        .brand h1 { color: #8b5cf6; font-size: 32px; font-weight: 800; letter-spacing: -1px; }
        .brand .subtitle { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 2px; margin-top: 3px; font-weight: 700; }
        .brand .company-info { font-size: 12px; color: #555; margin-top: 12px; line-height: 1.8; }
        .brand .company-info strong { color: #333; }

        .invoice-title { text-align: right; }
        .invoice-title h2 { font-size: 28px; color: #333; letter-spacing: 2px; font-weight: 800; }
        .invoice-title .invoice-number { font-size: 14px; color: #8b5cf6; font-weight: 800; margin-top: 4px; }
        .invoice-title .invoice-date { font-size: 12px; color: #666; margin-top: 4px; }
        .status-badge { display: inline-block; padding: 6px 18px; border-radius: 20px; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; }
        .status-badge.paid    { background: #d1fae5; color: #065f46; }
        .status-badge.partial { background: #fef3c7; color: #92400e; }
        .status-badge.unpaid  { background: #fee2e2; color: #991b1b; }

        .info-grid { display: flex; justify-content: space-between; margin-bottom: 35px; gap: 20px; }
        .info-box { flex: 1; }
        .info-box h4 { font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; margin-bottom: 10px; }
        .info-box p { font-size: 13px; color: #555; line-height: 1.8; }
        .info-box strong { color: #111; font-size: 14px; }

        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .items-table thead { background: #f3e8ff; }
        .items-table th { padding: 14px; text-align: left; font-size: 11px; color: #6b21a8; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
        .items-table th.right, .items-table td.right { text-align: right; }
        .items-table tbody td { padding: 16px 14px; border-bottom: 1px solid #f3f4f6; font-size: 14px; color: #333; }
        .items-table .item-name { font-weight: 700; color: #111; font-size: 15px; }

        .payment-history { margin-bottom: 25px; }
        .payment-history h4 { font-size: 11px; color: #065f46; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; margin-bottom: 12px; }
        .payment-history table { width: 100%; border-collapse: collapse; }
        .payment-history th { background: #f0fdf4; padding: 10px 14px; text-align: left; font-size: 10px; color: #065f46; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; border-bottom: 1px solid #d1fae5; }
        .payment-history th.right, .payment-history td.right { text-align: right; }
        .payment-history td { padding: 10px 14px; border-bottom: 1px dashed #e5e7eb; font-size: 12px; color: #555; }
        .payment-history .amount-col { color: #10b981; font-weight: 800; }

        .summary-wrapper { display: flex; justify-content: flex-end; margin-bottom: 30px; }
        .summary { width: 380px; }
        .summary table { width: 100%; border-collapse: collapse; }
        .summary td { padding: 10px 14px; font-size: 14px; }
        .summary td:last-child { text-align: right; }
        .summary .total-row { background: #f3e8ff; font-weight: 800; font-size: 16px; color: #6b21a8; }
        .summary .paid-row td { color: #10b981; }
        .summary .due-row td { color: #ef4444; font-weight: 800; border-top: 2px solid #f3f4f6; }

        .notes-box { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px 20px; border-radius: 6px; margin-bottom: 30px; }
        .notes-box strong { color: #92400e; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
        .notes-box p { color: #78350f; font-size: 13px; margin-top: 5px; white-space: pre-line; }

        .terms { background: #f0fdf4; border-left: 4px solid #10b981; padding: 15px 20px; border-radius: 6px; margin-bottom: 40px; }
        .terms strong { color: #065f46; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .terms p { color: #065f46; font-size: 12px; margin-top: 5px; line-height: 1.6; }

        .signature { display: flex; justify-content: space-between; margin-top: 60px; }
        .signature div { border-top: 1px solid #333; width: 220px; text-align: center; padding-top: 10px; font-size: 12px; color: #666; font-weight: 600; }

        .footer { margin-top: 50px; padding-top: 20px; border-top: 2px solid #f3f4f6; text-align: center; }
        .footer p { font-size: 11px; color: #999; line-height: 1.6; }
        .footer strong { color: #8b5cf6; }

        .no-print { text-align: right; margin-bottom: 20px; }
        .no-print button, .no-print a { padding: 12px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; margin-left: 8px; }
        .no-print button { background: #8b5cf6; color: white; }
        .no-print a { background: #6b7280; color: white; }

        @media print {
            body { background: white; padding: 0; }
            .container { box-shadow: none; padding: 20px; max-width: 100%; }
            .no-print { display: none !important; }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body>

@php
    $cleanNotes = preg_replace('/\[\[PAY:.+?\]\]\s*/', '', $eggSale->notes ?? '');
    $cleanNotes = trim($cleanNotes);

    $paymentHistory = [];
    if ($eggSale->notes) {
        preg_match_all('/\[\[PAY:(.+?)\]\]/', $eggSale->notes, $matches);
        foreach ($matches[1] as $json) {
            $decoded = json_decode($json, true);
            if ($decoded) $paymentHistory[] = $decoded;
        }
    }
@endphp

<div class="container">

    <div class="no-print">
        <button onclick="window.print()">🖨️ Print / Save as PDF</button>
        <a href="{{ route('egg-sales.show', $eggSale) }}">← Back</a>
    </div>

    <div class="invoice-header">
        <div class="brand">
            <h1>FarmNexa</h1>
            <div class="subtitle">Egg Management</div>
            <div class="company-info">
                <strong>{{ $eggSale->farm->farm_name ?? 'Farm' }}</strong><br>
                {{ $eggSale->farm->location ?? 'Bangladesh' }}<br>
                @if($eggSale->farm->phone ?? null)
                    📞 {{ $eggSale->farm->phone }}<br>
                @endif
            </div>
        </div>
        <div class="invoice-title">
            <h2>EGG INVOICE</h2>
            <div class="invoice-number">#{{ $eggSale->sale_number }}</div>
            <div class="invoice-date">Date: {{ $eggSale->sale_date->format('d M, Y') }}</div>
            <span class="status-badge {{ $eggSale->status }}">{{ strtoupper($eggSale->status) }}</span>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <h4>Bill To</h4>
            <p>
                <strong>{{ $eggSale->customer_name ?? 'Walk-in Customer' }}</strong><br>
                @if($eggSale->customer_phone)
                    📞 {{ $eggSale->customer_phone }}
                @endif
            </p>
        </div>
        <div class="info-box">
            <h4>Egg Details</h4>
            <p>
                <strong>{{ $eggSale->egg_type }}</strong><br>
                @if($eggSale->batch)
                    Batch: {{ $eggSale->batch->batch_code }}
                @endif
            </p>
        </div>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th width="40">#</th>
                <th>Description</th>
                <th class="right" width="100">Qty</th>
                <th class="right" width="120">Rate</th>
                <th class="right" width="140">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>
                    <div class="item-name">{{ $eggSale->egg_type }} Eggs</div>
                </td>
                <td class="right">{{ number_format($eggSale->quantity, 2) }} {{ $eggSale->sale_unit }}</td>
                <td class="right">{{ number_format($eggSale->unit_price, 2) }} BDT</td>
                <td class="right"><strong>{{ number_format($eggSale->total_amount, 2) }} BDT</strong></td>
            </tr>
        </tbody>
    </table>

    @if(count($paymentHistory) > 0)
    <div class="payment-history">
        <h4>💰 Payment History</h4>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Method</th>
                    <th>Reference</th>
                    <th class="right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($paymentHistory as $payment)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($payment['date'])->format('d M, Y') }}</td>
                        <td>{{ ucfirst($payment['method']) }}</td>
                        <td>{{ $payment['reference'] ?? '-' }}</td>
                        <td class="right amount-col">{{ number_format($payment['amount'], 2) }} BDT</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="summary-wrapper">
        <div class="summary">
            <table>
                <tr class="total-row">
                    <td>TOTAL:</td>
                    <td>{{ number_format($eggSale->total_amount, 2) }} BDT</td>
                </tr>
                <tr class="paid-row">
                    <td>Paid:</td>
                    <td>{{ number_format($eggSale->paid_amount, 2) }} BDT</td>
                </tr>
                <tr class="due-row">
                    <td>Due:</td>
                    <td>{{ number_format($eggSale->due_amount, 2) }} BDT</td>
                </tr>
            </table>
        </div>
    </div>

    @if($cleanNotes)
    <div class="notes-box">
        <strong>📝 Notes</strong>
        <p>{{ $cleanNotes }}</p>
    </div>
    @endif

    <div class="terms">
        <strong>✅ Thank You!</strong>
        <p>Thank you for your business. This is a computer-generated invoice.</p>
    </div>

    <div class="signature">
        <div>Customer Signature</div>
        <div>Authorized Signature</div>
    </div>

    <div class="footer">
        <p>Generated by <strong>FarmNexa</strong> on {{ now()->format('d M, Y \\a\\t h:i A') }}</p>
    </div>

</div>
</body>
</html>