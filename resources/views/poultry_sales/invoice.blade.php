<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $poultrySale->sale_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Arial', sans-serif; padding: 30px; color: #333; background: #f5f5f5; }
        .container { max-width: 850px; margin: 0 auto; background: white; padding: 45px; box-shadow: 0 2px 20px rgba(0,0,0,0.1); }

        /* ========= HEADER ========= */
        .invoice-header { display: flex; justify-content: space-between; border-bottom: 3px solid #f59e0b; padding-bottom: 25px; margin-bottom: 30px; }
        .brand h1 { color: #f59e0b; font-size: 32px; font-weight: 800; letter-spacing: -1px; }
        .brand .subtitle { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 2px; margin-top: 3px; font-weight: 700; }
        .brand .company-info { font-size: 12px; color: #555; margin-top: 12px; line-height: 1.8; }
        .brand .company-info strong { color: #333; }

        .invoice-title { text-align: right; }
        .invoice-title h2 { font-size: 28px; color: #333; letter-spacing: 2px; font-weight: 800; }
        .invoice-title .invoice-number { font-size: 14px; color: #f59e0b; font-weight: 800; margin-top: 4px; }
        .invoice-title .invoice-date { font-size: 12px; color: #666; margin-top: 4px; }
        .status-badge {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 10px;
        }
        .status-badge.paid    { background: #d1fae5; color: #065f46; }
        .status-badge.partial { background: #fef3c7; color: #92400e; }
        .status-badge.unpaid  { background: #fee2e2; color: #991b1b; }

        /* ========= INFO GRID ========= */
        .info-grid { display: flex; justify-content: space-between; margin-bottom: 35px; gap: 20px; }
        .info-box { flex: 1; }
        .info-box h4 { font-size: 10px; color: #999; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; margin-bottom: 10px; }
        .info-box p { font-size: 13px; color: #555; line-height: 1.8; }
        .info-box strong { color: #111; font-size: 14px; }

        /* ========= ITEMS TABLE ========= */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .items-table thead { background: #fef3c7; }
        .items-table th {
            padding: 14px;
            text-align: left;
            font-size: 11px;
            color: #92400e;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
        }
        .items-table th.right, .items-table td.right { text-align: right; }
        .items-table tbody td {
            padding: 16px 14px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
            color: #333;
        }
        .items-table tbody tr:last-child td { border-bottom: 2px solid #f3f4f6; }
        .items-table .item-name { font-weight: 700; color: #111; font-size: 15px; }
        .items-table .item-sub { font-size: 12px; color: #999; margin-top: 2px; }

        /* ========= PAYMENT HISTORY ========= */
        .payment-history { margin-bottom: 25px; }
        .payment-history h4 {
            font-size: 11px;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 800;
            margin-bottom: 12px;
        }
        .payment-history table { width: 100%; border-collapse: collapse; }
        .payment-history th {
            background: #f0fdf4;
            padding: 10px 14px;
            text-align: left;
            font-size: 10px;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 800;
            border-bottom: 1px solid #d1fae5;
        }
        .payment-history th.right, .payment-history td.right { text-align: right; }
        .payment-history td {
            padding: 10px 14px;
            border-bottom: 1px dashed #e5e7eb;
            font-size: 12px;
            color: #555;
        }
        .payment-history .amount-col { color: #10b981; font-weight: 800; }

        /* ========= SUMMARY ========= */
        .summary-wrapper { display: flex; justify-content: flex-end; margin-bottom: 30px; }
        .summary { width: 380px; }
        .summary table { width: 100%; border-collapse: collapse; }
        .summary td { padding: 10px 14px; font-size: 14px; }
        .summary td:last-child { text-align: right; }
        .summary .total-row { background: #fef3c7; font-weight: 800; font-size: 16px; color: #92400e; }
        .summary .paid-row td { color: #10b981; }
        .summary .due-row td { color: #ef4444; font-weight: 800; border-top: 2px solid #f3f4f6; }

        /* ========= NOTES ========= */
        .notes-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 30px;
        }
        .notes-box strong { color: #92400e; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; }
        .notes-box p { color: #78350f; font-size: 13px; margin-top: 5px; white-space: pre-line; }

        /* ========= TERMS ========= */
        .terms {
            background: #f0fdf4;
            border-left: 4px solid #10b981;
            padding: 15px 20px;
            border-radius: 6px;
            margin-bottom: 40px;
        }
        .terms strong { color: #065f46; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; }
        .terms p { color: #065f46; font-size: 12px; margin-top: 5px; line-height: 1.6; }

        /* ========= SIGNATURES ========= */
        .signature { display: flex; justify-content: space-between; margin-top: 60px; }
        .signature div {
            border-top: 1px solid #333;
            width: 220px;
            text-align: center;
            padding-top: 10px;
            font-size: 12px;
            color: #666;
            font-weight: 600;
        }

        /* ========= FOOTER ========= */
        .footer { margin-top: 50px; padding-top: 20px; border-top: 2px solid #f3f4f6; text-align: center; }
        .footer p { font-size: 11px; color: #999; line-height: 1.6; }
        .footer strong { color: #f59e0b; }

        /* ========= NO-PRINT ========= */
        .no-print { text-align: right; margin-bottom: 20px; }
        .no-print button, .no-print a {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-left: 8px;
            transition: all 0.2s;
        }
        .no-print button { background: #f59e0b; color: white; }
        .no-print button:hover { background: #d97706; }
        .no-print a { background: #6b7280; color: white; }
        .no-print a:hover { background: #4b5563; }

        /* ========= PRINT STYLES ========= */
        @media print {
            body { background: white; padding: 0; }
            .container { box-shadow: none; padding: 20px; max-width: 100%; }
            .no-print { display: none !important; }
            .notes-box, .terms, .payment-history { page-break-inside: avoid; }
            @page { margin: 15mm; }
        }
    </style>
</head>
<body>

@php
    // Notes থেকে [[PAY:...]] ফিল্টার
    $cleanNotes = preg_replace('/\[\[PAY:.+?\]\]\s*/', '', $poultrySale->notes ?? '');
    $cleanNotes = trim($cleanNotes);

    // Payment history parse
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

<div class="container">

    {{-- NO PRINT BUTTONS --}}
    <div class="no-print">
        <button onclick="window.print()">🖨️ Print / Save as PDF</button>
        <a href="{{ route('poultry-sales.show', $poultrySale) }}">← Back</a>
    </div>

    {{-- HEADER --}}
    <div class="invoice-header">
        <div class="brand">
            <h1>FarmNexa</h1>
            <div class="subtitle">Poultry Management</div>
            <div class="company-info">
                <strong>{{ $poultrySale->farm->farm_name ?? 'Farm' }}</strong><br>
                {{ $poultrySale->farm->location ?? 'Bangladesh' }}<br>
                @if($poultrySale->farm->phone ?? null)
                    📞 {{ $poultrySale->farm->phone }}<br>
                @endif
                @if($poultrySale->farm->email ?? null)
                    ✉️ {{ $poultrySale->farm->email }}
                @endif
            </div>
        </div>
        <div class="invoice-title">
            <h2>INVOICE</h2>
            <div class="invoice-number">#{{ $poultrySale->sale_number }}</div>
            <div class="invoice-date">Date: {{ $poultrySale->sale_date->format('d M, Y') }}</div>
            <span class="status-badge {{ $poultrySale->status }}">{{ strtoupper($poultrySale->status) }}</span>
        </div>
    </div>

    {{-- INFO GRID --}}
    <div class="info-grid">
        <div class="info-box">
            <h4>Bill To</h4>
            <p>
                <strong>{{ $poultrySale->customer_name ?? 'Walk-in Customer' }}</strong><br>
                @if($poultrySale->customer_phone)
                    📞 {{ $poultrySale->customer_phone }}<br>
                @endif
            </p>
        </div>
        <div class="info-box">
            <h4>Batch Details</h4>
            <p>
                <strong>{{ $poultrySale->batch->batch_code ?? '-' }}</strong><br>
                Type: {{ $poultrySale->batch->bird_type ?? '-' }}<br>
                @if($poultrySale->batch->breed ?? null)
                    Breed: {{ $poultrySale->batch->breed }}
                @endif
            </p>
        </div>
        <div class="info-box" style="text-align: right;">
            <h4>Invoice Info</h4>
            <p>
                Sale Type: <strong>{{ strtoupper($poultrySale->sale_type) }}</strong><br>
                @if($poultrySale->costCentre ?? null)
                    Cost Centre: {{ $poultrySale->costCentre->centre_name }}
                @endif
            </p>
        </div>
    </div>

    {{-- ITEMS TABLE --}}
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
                    <div class="item-name">{{ ucfirst($poultrySale->batch->bird_type ?? 'Poultry') }}</div>
                    <div class="item-sub">
                        @if($poultrySale->batch ?? null)
                            Batch: {{ $poultrySale->batch->batch_code }}
                            @if($poultrySale->batch->breed ?? null)
                                · {{ $poultrySale->batch->breed }}
                            @endif
                        @endif
                    </div>
                </td>
                <td class="right">{{ number_format($poultrySale->quantity, 2) }} {{ $poultrySale->sale_type }}</td>
                <td class="right">{{ number_format($poultrySale->unit_price, 2) }} BDT</td>
                <td class="right"><strong>{{ number_format($poultrySale->total_amount, 2) }} BDT</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- PAYMENT HISTORY --}}
    @if(count($paymentHistory) > 0)
    <div class="payment-history">
        <h4>💰 Payment History ({{ count($paymentHistory) }})</h4>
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

    {{-- SUMMARY --}}
    <div class="summary-wrapper">
        <div class="summary">
            <table>
                <tr class="total-row">
                    <td>TOTAL:</td>
                    <td>{{ number_format($poultrySale->total_amount, 2) }} BDT</td>
                </tr>
                <tr class="paid-row">
                    <td>Paid:</td>
                    <td>{{ number_format($poultrySale->paid_amount, 2) }} BDT</td>
                </tr>
                <tr class="due-row">
                    <td>Due:</td>
                    <td>{{ number_format($poultrySale->due_amount, 2) }} BDT</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- NOTES (only clean notes, no PAY markers) --}}
    @if($cleanNotes)
    <div class="notes-box">
        <strong>📝 Notes</strong>
        <p>{{ $cleanNotes }}</p>
    </div>
    @endif

    {{-- TERMS --}}
    <div class="terms">
        <strong>✅ Thank You!</strong>
        <p>Thank you for your business. This is a computer-generated invoice. For any queries, please contact us within 7 days with your invoice number.</p>
    </div>

    {{-- SIGNATURES --}}
    <div class="signature">
        <div>Customer Signature</div>
        <div>Authorized Signature</div>
    </div>

    {{-- FOOTER --}}
    <div class="footer">
        <p>Generated by <strong>FarmNexa</strong> on {{ now()->format('d M, Y \\a\\t h:i A') }}</p>
        <p>Invoice #{{ $poultrySale->sale_number }} · Page 1 of 1</p>
    </div>

</div>
</body>
</html>