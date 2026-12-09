@extends('layouts.master')

@section('title', 'Agreement Details')
@section('page-title', '')
@section('breadcrumb', 'Shed Lease / Details')

@push('styles')
<style>
    .sl-hero { background: linear-gradient(135deg, #8b5cf6, #6366f1); color: white; padding: 30px; border-radius: 20px; margin-bottom: 24px; position: relative; overflow: hidden; }
    .sl-hero::before { content: '🏠'; position: absolute; font-size: 200px; opacity: 0.1; right: 30px; top: -40px; }
    .sl-hero h2 { font-size: 28px; font-weight: 800; margin: 0; position: relative; }
    .sl-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; position: relative; }

    .stat-card { background: white; border-radius: 16px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-left: 5px solid #8b5cf6; }
    .stat-card.green  { border-left-color: #10b981; }
    .stat-card.blue   { border-left-color: #3b82f6; }
    .stat-card.orange { border-left-color: #f59e0b; }
    .stat-card .label { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .stat-card .value { font-size: 24px; font-weight: 800; color: #111827; margin-top: 5px; }

    .section-card { background: white; border-radius: 16px; padding: 25px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
    .section-card h5 { font-weight: 800; color: #111827; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6; }

    .animal-card { background: #faf5ff; border: 2px solid #e9d5ff; border-radius: 12px; padding: 18px; margin-bottom: 15px; }
    .animal-card.sold { background: #f0fdf4; border-color: #bbf7d0; }
    .animal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
    .animal-code { font-weight: 800; font-size: 16px; color: #6b21a8; }
    .animal-code.sold { color: #065f46; }

    .expense-row { padding: 8px 0; border-bottom: 1px dashed #e5e7eb; display: flex; justify-content: space-between; align-items: center; font-size: 13px; }
    .expense-row:last-child { border-bottom: none; }

    .action-btn { width: 30px; height: 30px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; border: none; cursor: pointer; font-size: 12px; text-decoration: none; transition: all 0.2s; }
    .action-btn.del { background: #fee2e2; color: #dc2626; }
    .action-btn.del:hover { background: #dc2626; color: white; }
    .action-btn.sell { background: #fef3c7; color: #d97706; padding: 0 12px; width: auto; font-weight: 700; }
    .action-btn.sell:hover { background: #d97706; color: white; }

    .modal-content { border-radius: 16px; overflow: hidden; border: none; }
    .form-group label { font-size: 11px; font-weight: 800; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; display: block; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<div class="sl-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🏠 {{ $shedLease->owner_name }}</h2>
            <div class="subtitle">
                📞 {{ $shedLease->owner_phone ?? '-' }}
                · {{ $shedLease->percentage_rate }}% Profit Share
                · Started {{ $shedLease->start_date->format('d M, Y') }}
            </div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('shed-leases.report', $shedLease) }}" class="btn btn-light" style="font-weight:700;">
                <i class="fas fa-chart-bar"></i> Report
            </a>
            <a href="{{ route('shed-leases.edit', $shedLease) }}" class="btn btn-light" style="font-weight:700;">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('shed-leases.index') }}" class="btn btn-light" style="font-weight:700;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius:12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius:12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

{{-- Provisional Alert --}}
@if($shedLease->provisional_alert)
    <div class="alert alert-warning" style="border-radius:12px;">
        ⚠️ <strong>Provisional Alert!</strong> 
        Actual expense exceeded the provisional estimate. 
        (Actual: {{ number_format($shedLease->total_actual_expense, 2) }} BDT vs Provisional: {{ number_format($shedLease->provisional_fixed_cost * $shedLease->total_animals, 2) }} BDT)
    </div>
@endif

{{-- Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="label">Total Animals</div>
            <div class="value" style="color:#3b82f6;">{{ $shedLease->total_animals }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card orange">
            <div class="label">Total Expense</div>
            <div class="value" style="color:#f59e0b;">{{ number_format($shedLease->total_actual_expense, 0) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="label">Total Sale</div>
            <div class="value" style="color:#8b5cf6;">{{ number_format($shedLease->total_sale_amount, 0) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card green">
            <div class="label">My Total Earnings</div>
            <div class="value" style="color:#10b981;">{{ number_format($shedLease->my_total_earnings, 0) }}</div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Left: Animals + Expenses --}}
    <div class="col-md-8">
        <div class="section-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 style="margin:0; border:none; padding:0;">🐄 Animals ({{ $shedLease->animals->count() }})</h5>
                <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#addAnimalModal">
                    <i class="fas fa-plus"></i> Add Animal
                </button>
            </div>

            @forelse($shedLease->animals as $animal)
                <div class="animal-card {{ $animal->status === 'sold' ? 'sold' : '' }}">
                    <div class="animal-header">
                        <div>
                            <span class="animal-code {{ $animal->status === 'sold' ? 'sold' : '' }}">{{ $animal->animal_code }}</span>
                            <span class="badge badge-{{ $animal->status === 'sold' ? 'success' : 'info' }} ml-2">{{ ucfirst($animal->status) }}</span>
                        </div>
                        <div>
                            @if($animal->status === 'active')
                                <button class="action-btn sell" data-toggle="modal" data-target="#sellModal{{ $animal->id }}">
                                    <i class="fas fa-dollar-sign"></i> Sell
                                </button>
                                <form action="{{ route('shed-leases.animals.destroy', $animal) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="action-btn del"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <small class="text-muted">Type</small><br>
                            <strong>{{ ucfirst($animal->animal_type) }}</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Estimated Value</small><br>
                            <strong>{{ number_format($animal->estimated_value, 2) }} BDT</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Actual Expense</small><br>
                            <strong style="color:#ef4444;">{{ number_format($animal->total_expense, 2) }} BDT</strong>
                        </div>
                    </div>

                    @if($animal->status === 'active')
                        {{-- Expenses --}}
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>💰 Expenses</strong>
                            <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#addExpenseModal{{ $animal->id }}">
                                <i class="fas fa-plus"></i> Add
                            </button>
                        </div>
                        @forelse($animal->expenses as $exp)
                            <div class="expense-row">
                                <span>{{ $exp->expense_date->format('d M') }} — {{ $exp->expense_type }}</span>
                                <div>
                                    <strong style="color:#ef4444;">{{ number_format($exp->amount, 2) }}</strong> BDT
                                    <form action="{{ route('shed-leases.expenses.destroy', $exp) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-btn del"><i class="fas fa-times"></i></button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted text-center mb-0 py-2" style="font-size:13px;">No expenses yet</p>
                        @endforelse
                    @else
                        <hr>
                        <div class="alert alert-success mb-0" style="border-radius:8px;">
                            <strong>Sold:</strong> {{ number_format($animal->sale_price, 2) }} BDT on {{ $animal->sale_date->format('d M, Y') }}
                        </div>
                    @endif
                </div>

                {{-- Add Expense Modal --}}
                @if($animal->status === 'active')
                <div class="modal fade" id="addExpenseModal{{ $animal->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('shed-leases.expenses.store', $animal) }}" method="POST">
                                @csrf
                                <div class="modal-header bg-primary text-white">
                                    <h5 class="modal-title">Add Expense: {{ $animal->animal_code }}</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label>Date *</label>
                                        <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Type *</label>
                                        <select name="expense_type" class="form-control" required>
                                            <option value="Feed">Feed</option>
                                            <option value="Medicine">Medicine</option>
                                            <option value="Labor">Labor</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Amount (BDT) *</label>
                                        <input type="number" step="0.01" name="amount" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Description</label>
                                        <input type="text" name="description" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Sell Modal --}}
                <div class="modal fade" id="sellModal{{ $animal->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="{{ route('shed-leases.sales.store', $animal) }}" method="POST">
                                @csrf
                                <div class="modal-header bg-success text-white">
                                    <h5 class="modal-title">Sell: {{ $animal->animal_code }}</h5>
                                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body">
                                    <div class="alert alert-info" style="font-size:13px;">
                                        <strong>Actual Expense:</strong> {{ number_format($animal->total_expense, 2) }} BDT<br>
                                        <strong>Percentage:</strong> {{ $shedLease->percentage_rate }}%<br>
                                        <small>My Total = Actual Expense + (Sale × {{ $shedLease->percentage_rate }}%)</small>
                                    </div>
                                    <div class="form-group">
                                        <label>Sale Date *</label>
                                        <input type="date" name="sale_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Sale Amount (BDT) *</label>
                                        <input type="number" step="0.01" name="sale_amount" class="form-control" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Notes</label>
                                        <textarea name="notes" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-success">Confirm Sale</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            @empty
                <p class="text-muted text-center py-4">No animals yet. Click "Add Animal" to start.</p>
            @endforelse
        </div>

        {{-- Sales --}}
        @if($shedLease->sales->count() > 0)
        <div class="section-card">
            <h5>💵 Sales ({{ $shedLease->sales->count() }})</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Animal</th>
                            <th class="text-right">Sale</th>
                            <th class="text-right">My Share</th>
                            <th class="text-right">Owner Share</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shedLease->sales as $sale)
                            <tr>
                                <td>{{ $sale->sale_date->format('d M') }}</td>
                                <td>{{ $sale->animal->animal_code }}</td>
                                <td class="text-right"><strong>{{ number_format($sale->sale_amount, 2) }}</strong></td>
                                <td class="text-right"><strong style="color:#10b981;">{{ number_format($sale->profit_share + $sale->fixed_cost_paid, 2) }}</strong></td>
                                <td class="text-right">{{ number_format($sale->owner_share, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $sale->status === 'paid' ? 'success' : ($sale->status === 'partial' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($sale->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($sale->status !== 'paid')
                                        <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#payModal{{ $sale->id }}">
                                            <i class="fas fa-money-bill"></i> Pay
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pay Modals --}}
        @foreach($shedLease->sales as $sale)
            @if($sale->status !== 'paid')
            <div class="modal fade" id="payModal{{ $sale->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('shed-leases.sales.pay', $sale) }}" method="POST">
                            @csrf
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title">Pay Owner</h5>
                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-info" style="font-size:13px;">
                                    <strong>Owner Share:</strong> {{ number_format($sale->owner_share, 2) }} BDT<br>
                                    <strong>Already Paid:</strong> {{ number_format($sale->paid_to_owner, 2) }} BDT<br>
                                    <strong>Remaining:</strong> {{ number_format($sale->owner_share - $sale->paid_to_owner, 2) }} BDT
                                </div>
                                <div class="form-group">
                                    <label>Amount (BDT) *</label>
                                    <input type="number" step="0.01" name="amount" class="form-control" value="{{ $sale->owner_share - $sale->paid_to_owner }}" max="{{ $sale->owner_share - $sale->paid_to_owner }}" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-success">Pay</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
        @endif
    </div>

    {{-- Right: Summary --}}
    <div class="col-md-4">
        <div class="section-card">
            <h5>📊 Financial Summary</h5>
            <table class="table table-sm mb-0">
                <tr>
                    <td>Total Sale:</td>
                    <td class="text-right"><strong>{{ number_format($shedLease->total_sale_amount, 2) }}</strong></td>
                </tr>
                <tr>
                    <td>Total Expense:</td>
                    <td class="text-right"><strong style="color:#ef4444;">{{ number_format($shedLease->total_actual_expense, 2) }}</strong></td>
                </tr>
                <tr style="background:#f0fdf4;">
                    <td><strong>My Earnings:</strong></td>
                    <td class="text-right"><strong style="color:#10b981; font-size:16px;">{{ number_format($shedLease->my_total_earnings, 2) }}</strong></td>
                </tr>
                <tr>
                    <td>Owner Share:</td>
                    <td class="text-right"><strong>{{ number_format($shedLease->total_owner_share, 2) }}</strong></td>
                </tr>
                <tr>
                    <td>Paid to Owner:</td>
                    <td class="text-right"><strong style="color:#f59e0b;">{{ number_format($shedLease->total_paid_to_owner, 2) }}</strong></td>
                </tr>
                <tr style="background:#fef2f2;">
                    <td><strong>Remaining to Owner:</strong></td>
                    <td class="text-right"><strong style="color:#dc2626;">{{ number_format($shedLease->total_owner_share - $shedLease->total_paid_to_owner, 2) }}</strong></td>
                </tr>
            </table>
        </div>

        <div class="section-card">
            <h5>📋 Agreement Info</h5>
            <div style="font-size:13px; line-height:1.8;">
                <strong>Percentage:</strong> {{ $shedLease->percentage_rate }}%<br>
                <strong>Provisional/animal:</strong> {{ number_format($shedLease->provisional_fixed_cost, 2) }} BDT<br>
                <strong>Status:</strong> <span class="badge badge-{{ $shedLease->status === 'active' ? 'success' : 'secondary' }}">{{ ucfirst($shedLease->status) }}</span><br>
                <strong>Start:</strong> {{ $shedLease->start_date->format('d M, Y') }}<br>
                @if($shedLease->end_date)
                    <strong>End:</strong> {{ $shedLease->end_date->format('d M, Y') }}<br>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Add Animal Modal --}}
<div class="modal fade" id="addAnimalModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('shed-leases.animals.store', $shedLease) }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Add Animal</h5>
                    <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Animal Code *</label>
                        <input type="text" name="animal_code" class="form-control" placeholder="e.g. CAT-L001" required>
                    </div>
                    <div class="form-group">
                        <label>Type *</label>
                        <select name="animal_type" class="form-control" required>
                            <option value="cattle">Cattle</option>
                            <option value="goat">Goat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Estimated Value (BDT) *</label>
                        <input type="number" step="0.01" name="estimated_value" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection