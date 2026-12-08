@extends('layouts.master')

@section('title', 'Cost Centre Details')
@section('page-title', '')
@section('breadcrumb', 'Cost Centres / View')

@push('styles')
<style>
    .detail-hero {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 20px;
        position: relative;
        overflow: hidden;
    }
    .detail-hero::before { content: '💼'; position: absolute; font-size: 200px; opacity: 0.1; right: 20px; top: -30px; }
    .detail-hero h2 { font-size: 26px; font-weight: 800; margin: 0; position: relative; }
    .detail-hero .subtitle { opacity: 0.9; margin-top: 5px; position: relative; font-size: 13px; }

    .stat-box {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 4px solid #6366f1;
    }
    .stat-box .lbl { font-size: 11px; color: #9ca3af; text-transform: uppercase; font-weight: 800; letter-spacing: 1px; }
    .stat-box .val { font-size: 24px; font-weight: 800; color: #111827; margin-top: 5px; }
    .stat-box .sub { font-size: 11px; color: #9ca3af; }

    .info-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #6366f1;
    }
    .info-card h5 { font-weight: 800; color: #111827; margin-bottom: 18px; }
    .info-row { padding: 8px 0; display: flex; justify-content: space-between; border-bottom: 1px dashed #f3f4f6; }
    .info-row:last-child { border-bottom: none; }
    .info-row .lbl { color: #6b7280; font-weight: 600; font-size: 13px; }
    .info-row .val { font-weight: 700; color: #111827; text-align: right; }

    .expense-table { background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
    .expense-table thead { background: #1f2937; color: white; }
    .expense-table thead th { padding: 12px; font-size: 11px; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; border: none; }
    .expense-table tbody td { padding: 12px; border-color: #f3f4f6; vertical-align: middle; }
    .expense-table tbody tr:hover { background: #faf5ff; }

    .budget-progress {
        height: 20px;
        background: #f3f4f6;
        border-radius: 10px;
        overflow: hidden;
    }
    .budget-progress-bar {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #14b8a6);
        border-radius: 10px;
        transition: width 0.5s;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        color: white;
    }
    .budget-progress-bar.warning { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .budget-progress-bar.danger  { background: linear-gradient(90deg, #ef4444, #f87171); }
</style>
@endpush

@section('content')

<div class="detail-hero">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>💼 {{ $costCentre->centre_name }}</h2>
            <div class="subtitle">
                <code style="color: white;">{{ $costCentre->centre_code }}</code>
                · {{ $costCentre->department }}
                · {{ $costCentre->centre_type }}
                · {{ ucfirst($costCentre->status) }}
            </div>
        </div>
        <div class="col-md-4 text-right">
            <a href="{{ route('cost-centres.edit', $costCentre) }}" class="btn btn-light" style="font-weight: 700;">
                <i class="fas fa-edit"></i> Edit
            </a>
            <a href="{{ route('cost-centres.index') }}" class="btn btn-light" style="font-weight: 700;">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        {{ session('success') }}
    </div>
@endif

{{-- Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #f59e0b;">
            <div class="lbl">Monthly Budget</div>
            <div class="val" style="color: #f59e0b;">{{ number_format($costCentre->monthly_budget ?? 0, 2) }}</div>
            <div class="sub">BDT ({{ ucfirst($costCentre->budget_period ?? 'monthly') }})</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #ef4444;">
            <div class="lbl">Actual Cost</div>
            <div class="val" style="color: #ef4444;">{{ number_format($costCentre->actual_cost, 2) }}</div>
            <div class="sub">BDT</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #10b981;">
            <div class="lbl">Remaining</div>
            <div class="val" style="color: #10b981;">{{ number_format($costCentre->budget_remaining, 2) }}</div>
            <div class="sub">BDT</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #8b5cf6;">
            <div class="lbl">Budget Used</div>
            <div class="val" style="color: #8b5cf6;">{{ number_format($costCentre->budget_used_percent, 1) }}%</div>
        </div>
    </div>
</div>

{{-- Budget Progress Bar --}}
<div class="card mb-4" style="border-radius: 16px;">
    <div class="card-body">
        <h6 class="font-weight-bold mb-3">Budget Usage</h6>
        @php
            $usedPct = $costCentre->budget_used_percent;
            $barClass = $usedPct >= 100 ? 'danger' : ($usedPct >= 75 ? 'warning' : '');
        @endphp
        <div class="budget-progress">
            <div class="budget-progress-bar {{ $barClass }}" style="width: {{ min(100, $usedPct) }}%;">
                {{ number_format($usedPct, 1) }}%
            </div>
        </div>
        <div class="d-flex justify-content-between mt-2" style="font-size: 12px; color: #6b7280;">
            <span>Spent: ৳ {{ number_format($costCentre->actual_cost, 2) }}</span>
            <span>Budget: ৳ {{ number_format($costCentre->monthly_budget ?? 0, 2) }}</span>
        </div>
    </div>
</div>

<div class="row">
    {{-- Details --}}
    <div class="col-md-4">
        <div class="info-card">
            <h5><i class="fas fa-info-circle text-primary"></i> Details</h5>
            <div class="info-row">
                <span class="lbl">Code</span>
                <span class="val">{{ $costCentre->centre_code }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Name</span>
                <span class="val">{{ $costCentre->centre_name }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Department</span>
                <span class="val">{{ $costCentre->department }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Type</span>
                <span class="val">{{ $costCentre->centre_type }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Farm</span>
                <span class="val">{{ $costCentre->farm->farm_name ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Responsible</span>
                <span class="val">{{ $costCentre->responsible_person ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Status</span>
                <span class="val">
                    <span class="badge badge-{{ $costCentre->status === 'active' ? 'success' : 'secondary' }}">
                        {{ ucfirst($costCentre->status) }}
                    </span>
                </span>
            </div>
        </div>
    </div>

    {{-- Expenses --}}
    <div class="col-md-8">

        {{-- Add Expense Form --}}
        <div class="card mb-3" style="border-radius: 16px;">
            <div class="card-header" style="background: linear-gradient(135deg, #10b981, #14b8a6); color: white; border-radius: 16px 16px 0 0;">
                <h5 style="margin: 0; font-weight: 800;"><i class="fas fa-plus"></i> Add Expense</h5>
            </div>
            <form action="{{ route('cost-centres.expense.store', $costCentre) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">DATE *</label>
                            <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">TYPE *</label>
                            <select name="expense_type" class="form-control" required>
                                <option value="">-- Select --</option>
                                <option value="Labor">Labor</option>
                                <option value="Utilities">Utilities</option>
                                <option value="Rent">Rent</option>
                                <option value="Maintenance">Maintenance</option>
                                <option value="Transport">Transport</option>
                                <option value="Office">Office</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">AMOUNT *</label>
                            <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold text-muted">REFERENCE</label>
                            <input type="text" name="reference_no" class="form-control" placeholder="Optional">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label class="small font-weight-bold text-muted">DESCRIPTION</label>
                            <input type="text" name="description" class="form-control" placeholder="Optional notes">
                        </div>
                    </div>
                </div>
                <div class="card-footer" style="background: white;">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #10b981, #14b8a6); color: white; font-weight: 800; padding: 10px 25px; border-radius: 10px;">
                        <i class="fas fa-plus"></i> Add Expense
                    </button>
                </div>
            </form>
        </div>

        {{-- Expense List --}}
        <div class="expense-table">
            <div class="card-header" style="background: #f9fafb;">
                <h5 style="margin: 0; font-weight: 800;">
                    <i class="fas fa-list"></i> Expense History ({{ $expenses->total() }})
                </h5>
            </div>
            @if($expenses->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-receipt" style="font-size: 50px; opacity: 0.3;"></i>
                    <p class="mt-3">No expenses yet. Add your first expense above.</p>
                </div>
            @else
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Description</th>
                            <th class="text-right">Amount</th>
                            <th width="60px"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($expenses as $exp)
                            <tr>
                                <td><strong>{{ $exp->expense_date->format('d M, Y') }}</strong></td>
                                <td><span class="badge badge-info">{{ $exp->expense_type }}</span></td>
                                <td>{{ $exp->description ?? '-' }}</td>
                                <td class="text-right"><strong style="color: #ef4444;">{{ number_format($exp->amount, 2) }}</strong> BDT</td>
                                <td>
                                    <form action="{{ route('cost-centres.expense.destroy', $exp) }}" method="POST" onsubmit="return confirm('Delete?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        <div class="mt-3">{{ $expenses->links() }}</div>
    </div>
</div>

@endsection