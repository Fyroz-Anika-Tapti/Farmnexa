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
    .detail-hero .subtitle { opacity: 0.9; margin-top: 5px; position: relative; }

    .stat-box {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 4px solid #6366f1;
    }
    .stat-box .lbl { font-size: 11px; color: #9ca3af; text-transform: uppercase; font-weight: 800; letter-spacing: 1px; }
    .stat-box .val { font-size: 24px; font-weight: 800; color: #111827; margin-top: 5px; }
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

{{-- Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-box">
            <div class="lbl">Monthly Budget</div>
            <div class="val" style="color: #f59e0b;">{{ number_format($costCentre->monthly_budget ?? 0, 2) }}</div>
            <small class="text-muted">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #ef4444;">
            <div class="lbl">Actual Cost</div>
            <div class="val" style="color: #ef4444;">{{ number_format($costCentre->actual_cost, 2) }}</div>
            <small class="text-muted">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #10b981;">
            <div class="lbl">Remaining</div>
            <div class="val" style="color: #10b981;">{{ number_format($costCentre->budget_remaining, 2) }}</div>
            <small class="text-muted">BDT</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box" style="border-left-color: #8b5cf6;">
            <div class="lbl">Budget Used</div>
            <div class="val" style="color: #8b5cf6;">{{ number_format($costCentre->budget_used_percent, 1) }}%</div>
        </div>
    </div>
</div>

{{-- Add Expense Form --}}
<div class="card" style="border-radius: 16px; margin-bottom: 20px;">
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
                        <option value="Utilities">Utilities (Electricity/Water)</option>
                        <option value="Rent">Rent</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="Transport">Transport</option>
                        <option value="Office">Office Expenses</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold text-muted">AMOUNT (BDT) *</label>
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
<div class="card" style="border-radius: 16px;">
    <div class="card-header" style="background: #f9fafb;">
        <h5 style="margin: 0; font-weight: 800;">
            <i class="fas fa-list"></i> Expense History ({{ $expenses->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        @if($expenses->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="fas fa-receipt" style="font-size: 50px; opacity: 0.3;"></i>
                <p class="mt-3">No expenses yet. Add your first expense above.</p>
            </div>
        @else
            <table class="table mb-0">
                <thead style="background: #f9fafb;">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Reference</th>
                        <th class="text-right">Amount</th>
                        <th width="80px">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $exp)
                        <tr>
                            <td><strong>{{ $exp->expense_date->format('d M, Y') }}</strong></td>
                            <td><span class="badge badge-info">{{ $exp->expense_type }}</span></td>
                            <td>{{ $exp->description ?? '-' }}</td>
                            <td><small class="text-muted">{{ $exp->reference_no ?? '-' }}</small></td>
                            <td class="text-right"><strong style="color: #ef4444;">{{ number_format($exp->amount, 2) }}</strong> BDT</td>
                            <td>
                                <form action="{{ route('cost-centres.expense.destroy', $exp) }}" method="POST" onsubmit="return confirm('Delete this expense?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

<div class="mt-3">{{ $expenses->links() }}</div>

@endsection