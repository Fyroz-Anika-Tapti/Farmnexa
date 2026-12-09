@extends('layouts.master')

@section('title', 'Agreement Report')
@section('page-title', '')
@section('breadcrumb', 'Shed Lease / Report')

@section('content')

<div class="card" style="border-radius:16px; margin-bottom:20px;">
    <div class="card-body text-center">
        <h2 style="font-weight:800; margin:0;">📊 Agreement Report</h2>
        <p style="color:#6b7280; margin-top:5px;">{{ $shedLease->owner_name }} — {{ now()->format('d M, Y') }}</p>
        <a href="{{ route('shed-leases.show', $shedLease) }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back</a>
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print</button>
    </div>
</div>

<div class="card" style="border-radius:16px;">
    <div class="card-body">

        <h4>Owner: {{ $shedLease->owner_name }}</h4>
        <p>Phone: {{ $shedLease->owner_phone ?? '-' }}</p>
        <p>Percentage Rate: <strong>{{ $shedLease->percentage_rate }}%</strong></p>

        <hr>

        <h5>Animals Summary:</h5>
        <table class="table table-bordered">
            <thead style="background:#f3f4f6;">
                <tr>
                    <th>Code</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th class="text-right">Expense</th>
                    <th class="text-right">Sale</th>
                    <th class="text-right">My Share</th>
                    <th class="text-right">Owner Share</th>
                </tr>
            </thead>
            <tbody>
                @php $totalMy = 0; $totalOwner = 0; $totalExpense = 0; $totalSale = 0; @endphp
                @foreach($shedLease->animals as $animal)
                    @php
                        $expense = $animal->total_expense;
                        $sale = $animal->sale;
                        $myShare = $sale ? ($sale->profit_share + $sale->fixed_cost_paid) : 0;
                        $ownerShare = $sale ? $sale->owner_share : 0;
                        $totalMy += $myShare;
                        $totalOwner += $ownerShare;
                        $totalExpense += $expense;
                        $totalSale += $sale ? $sale->sale_amount : 0;
                    @endphp
                    <tr>
                        <td>{{ $animal->animal_code }}</td>
                        <td>{{ ucfirst($animal->animal_type) }}</td>
                        <td>
                            <span class="badge badge-{{ $animal->status === 'sold' ? 'success' : 'info' }}">{{ ucfirst($animal->status) }}</span>
                        </td>
                        <td class="text-right">{{ number_format($expense, 2) }}</td>
                        <td class="text-right">{{ $sale ? number_format($sale->sale_amount, 2) : '-' }}</td>
                        <td class="text-right"><strong style="color:#10b981;">{{ number_format($myShare, 2) }}</strong></td>
                        <td class="text-right">{{ number_format($ownerShare, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot style="background:#f0fdf4; font-weight:800;">
                <tr>
                    <td colspan="3">TOTAL</td>
                    <td class="text-right">{{ number_format($totalExpense, 2) }}</td>
                    <td class="text-right">{{ number_format($totalSale, 2) }}</td>
                    <td class="text-right" style="color:#10b981;">{{ number_format($totalMy, 2) }}</td>
                    <td class="text-right">{{ number_format($totalOwner, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <hr>

        <h5>Payment Status:</h5>
        <table class="table table-bordered">
            <thead style="background:#f3f4f6;">
                <tr>
                    <th>Sale Date</th>
                    <th>Animal</th>
                    <th class="text-right">Owner Share</th>
                    <th class="text-right">Paid</th>
                    <th class="text-right">Remaining</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shedLease->sales as $sale)
                    <tr>
                        <td>{{ $sale->sale_date->format('d M, Y') }}</td>
                        <td>{{ $sale->animal->animal_code }}</td>
                        <td class="text-right">{{ number_format($sale->owner_share, 2) }}</td>
                        <td class="text-right">{{ number_format($sale->paid_to_owner, 2) }}</td>
                        <td class="text-right"><strong style="color:#dc2626;">{{ number_format($sale->owner_share - $sale->paid_to_owner, 2) }}</strong></td>
                        <td><span class="badge badge-{{ $sale->status === 'paid' ? 'success' : ($sale->status === 'partial' ? 'warning' : 'danger') }}">{{ ucfirst($sale->status) }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <hr>

        <div class="row">
            <div class="col-md-6">
                <p><strong>Signature (Owner):</strong></p>
                <br><br>
                <p>_______________________</p>
            </div>
            <div class="col-md-6 text-right">
                <p><strong>Signature (Farm):</strong></p>
                <br><br>
                <p>_______________________</p>
            </div>
        </div>

    </div>
</div>

@endsection