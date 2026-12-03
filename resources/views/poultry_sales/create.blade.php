@extends('layouts.master')

@section('title', 'New Poultry Sale')
@section('page-title', '')
@section('breadcrumb', 'Poultry / Sales / Create')

@push('styles')
<style>
    .sale-hero {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .sale-hero::before { content: '🐔'; position: absolute; font-size: 180px; opacity: 0.1; right: 30px; top: -30px; }
    .sale-hero h2 { font-size: 24px; font-weight: 800; margin: 0; position: relative; }
    .sale-hero .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; }

    .form-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #f59e0b;
    }

    .form-group label {
        font-size: 11px;
        font-weight: 800;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
        display: block;
    }
    .form-group .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.2s;
    }
    .form-group .form-control:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    }

    .sale-type-toggle {
        display: flex;
        gap: 10px;
    }
    .sale-type-btn {
        flex: 1;
        padding: 14px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        background: white;
        text-align: center;
        cursor: pointer;
        font-weight: 800;
        transition: all 0.2s;
    }
    .sale-type-btn.active {
        background: linear-gradient(135deg, #f59e0b, #f97316);
        color: white;
        border-color: #f59e0b;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .total-display {
        background: linear-gradient(135deg, #fffbeb, #fef3c7);
        border: 2px solid #f59e0b;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .total-display .label { font-size: 12px; color: #92400e; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .total-display .amount { font-size: 32px; font-weight: 800; color: #d97706; margin-top: 5px; letter-spacing: -1px; }

    .payment-card {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 2px solid #10b981;
        border-radius: 12px;
        padding: 20px;
    }

    .save-bar {
        position: sticky;
        bottom: 0;
        background: white;
        border-radius: 16px 16px 0 0;
        padding: 20px 30px;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        margin-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 10;
    }
    .btn-save-sale {
        background: linear-gradient(135deg, #f59e0b, #f97316);
        color: white;
        border: none;
        padding: 14px 40px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 15px;
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-save-sale:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(245, 158, 11, 0.4); }
</style>
@endpush

@section('content')

<div class="sale-hero">
    <h2>🐔 New Poultry Sale</h2>
    <div class="subtitle">Record a new sale with customer and payment details</div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('poultry-sales.store') }}" method="POST" id="saleForm">
    @csrf

    <div class="row">
        {{-- Left Column --}}
        <div class="col-md-7">

            {{-- Batch & Sale Info --}}
            <div class="form-card">
                <h5 style="font-weight: 800; color: #111827; margin-bottom: 20px;">
                    <i class="fas fa-cog text-warning"></i> Sale Information
                </h5>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label>Select Batch <span style="color:#ef4444;">*</span></label>
                            <select name="batch_id" id="batch_select" class="form-control" required>
                                <option value="">-- Select Batch --</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}"
                                            data-bird-type="{{ $batch->bird_type }}"
                                            data-farm="{{ $batch->farm_id }}"
                                            data-batch-code="{{ $batch->batch_code }}"
                                            data-opening-birds="{{ $batch->opening_birds }}"
                                            {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                        {{ $batch->batch_code }} — {{ $batch->bird_type }} ({{ $batch->opening_birds }} birds)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label>Farm <span style="color:#ef4444;">*</span></label>
                            <select name="farm_id" id="farm_select" class="form-control" required>
                                <option value="">-- Select Farm --</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label>Sale Date <span style="color:#ef4444;">*</span></label>
                            <input type="date" name="sale_date" class="form-control" value="{{ old('sale_date', date('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label>Sale Number <span style="color:#ef4444;">*</span></label>
                            <input type="text" name="sale_number" class="form-control" value="{{ old('sale_number', $saleNumber) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label>Cost Centre</label>
                            <select name="cost_centre_id" class="form-control">
                                <option value="">-- None --</option>
                                @foreach($costCentres as $cc)
                                    <option value="{{ $cc->id }}" {{ old('cost_centre_id') == $cc->id ? 'selected' : '' }}>{{ $cc->centre_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sale Type & Quantity --}}
            <div class="form-card">
                <h5 style="font-weight: 800; color: #111827; margin-bottom: 20px;">
                    <i class="fas fa-balance-scale text-warning"></i> Quantity & Rate
                </h5>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Sale Type <span style="color:#ef4444;">*</span></label>
                            <div class="sale-type-toggle">
                                <div class="sale-type-btn active" data-type="kg">
                                    ⚖️ By Kg
                                </div>
                                <div class="sale-type-btn" data-type="piece">
                                    🐔 By Piece
                                </div>
                            </div>
                            <input type="hidden" name="sale_type" id="sale_type_input" value="{{ old('sale_type', 'kg') }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label id="quantity_label">Quantity (kg) <span style="color:#ef4444;">*</span></label>
                            <input type="number" step="0.01" name="quantity" id="quantity_input" class="form-control" value="{{ old('quantity') }}" placeholder="0.00" min="0.01" required>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label>Unit Price (BDT) <span style="color:#ef4444;">*</span></label>
                            <input type="number" step="0.01" name="unit_price" id="unit_price_input" class="form-control" value="{{ old('unit_price') }}" placeholder="0.00" min="0" required>
                            <small id="price_hint" class="text-muted" style="font-size: 11px;"></small>
                        </div>
                    </div>
                </div>

                <div class="total-display">
                    <div class="label">Total Amount</div>
                    <div class="amount"><span id="total_display">0.00</span> BDT</div>
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-md-5">

            {{-- Customer --}}
            <div class="form-card">
                <h5 style="font-weight: 800; color: #111827; margin-bottom: 20px;">
                    <i class="fas fa-user text-warning"></i> Customer Info
                </h5>

                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label>Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="e.g. Rahim Uddin">
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label>Phone</label>
                            <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="01711111111">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payment --}}
            <div class="form-card" style="border-left-color: #10b981;">
                <h5 style="font-weight: 800; color: #111827; margin-bottom: 20px;">
                    <i class="fas fa-money-bill-wave text-success"></i> Payment
                </h5>

                <div class="payment-card">
                    <div class="form-group mb-3">
                        <label>Paid Amount (BDT)</label>
                        <input type="number" step="0.01" name="paid_amount" id="paid_input" class="form-control" value="{{ old('paid_amount', 0) }}" min="0" style="font-size: 18px; font-weight: 800;">
                    </div>

                    <div style="background: white; padding: 15px; border-radius: 10px;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                            <span style="color: #6b7280; font-weight: 600;">Total:</span>
                            <strong id="payment_total">0.00 BDT</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #6b7280; font-weight: 600;">Due:</span>
                            <strong id="payment_due" style="color: #ef4444; font-size: 18px;">0.00 BDT</strong>
                        </div>
                    </div>
                </div>

                <div class="form-group mt-3">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                </div>
            </div>

        </div>
    </div>

    {{-- Save Bar --}}
    <div class="save-bar">
        <div style="color: #6b7280; font-size: 13px;">
            <i class="fas fa-info-circle"></i> Total: <strong id="bottom_total" style="color: #f59e0b; font-size: 16px;">0.00 BDT</strong>
        </div>
        <div>
            <a href="{{ route('poultry-sales.index') }}" class="btn btn-light" style="border-radius: 10px; padding: 12px 25px; font-weight: 700;">
                Cancel
            </a>
            <button type="submit" class="btn-save-sale">
                <i class="fas fa-save"></i> Save Sale
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    // Latest prices from server
    const latestPrices = @json($latestPrices);
    
    const batchSelect = document.getElementById('batch_select');
    const saleTypeInput = document.getElementById('sale_type_input');
    const quantityInput = document.getElementById('quantity_input');
    const unitPriceInput = document.getElementById('unit_price_input');
    const quantityLabel = document.getElementById('quantity_label');
    const priceHint = document.getElementById('price_hint');
    const totalDisplay = document.getElementById('total_display');
    const bottomTotal = document.getElementById('bottom_total');
    const paymentTotal = document.getElementById('payment_total');
    const paymentDue = document.getElementById('payment_due');
    const paidInput = document.getElementById('paid_input');
    const farmSelect = document.getElementById('farm_select');
    
    // Sale type toggle
    document.querySelectorAll('.sale-type-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.sale-type-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const type = this.dataset.type;
            saleTypeInput.value = type;
            
            quantityLabel.innerHTML = type === 'kg' 
                ? 'Quantity (kg) <span style="color:#ef4444;">*</span>' 
                : 'Quantity (pieces) <span style="color:#ef4444;">*</span>';
            
            updatePriceHint();
        });
    });
    
    // Batch select — auto-fill farm
    batchSelect.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        if (opt.value) {
            const farmId = opt.dataset.farm;
            if (farmId) farmSelect.value = farmId;
        }
        updatePriceHint();
    });
    
    // Update price hint based on selected batch's bird type
    function updatePriceHint() {
        const opt = batchSelect.options[batchSelect.selectedIndex];
        if (!opt.value) {
            priceHint.textContent = '';
            return;
        }
        
        const birdType = opt.dataset.birdType;
        const type = saleTypeInput.value;
        const prices = latestPrices[birdType];
        
        if (prices) {
            const price = type === 'kg' ? prices.price_per_kg : prices.price_per_piece;
            if (price > 0) {
                priceHint.innerHTML = `💡 Latest price: <strong>${price} BDT/${type}</strong>`;
                // Auto-fill if empty
                if (!unitPriceInput.value || parseFloat(unitPriceInput.value) === 0) {
                    unitPriceInput.value = price;
                    recalc();
                }
            } else {
                priceHint.innerHTML = `⚠️ No ${type} price set for ${birdType}`;
            }
        } else {
            priceHint.innerHTML = `⚠️ No price set for ${birdType}`;
        }
    }
    
    // Calculate total
    function recalc() {
        const qty = parseFloat(quantityInput.value) || 0;
        const price = parseFloat(unitPriceInput.value) || 0;
        const total = qty * price;
        const paid = parseFloat(paidInput.value) || 0;
        const due = total - paid;
        
        totalDisplay.textContent = total.toFixed(2);
        bottomTotal.textContent = total.toFixed(2) + ' BDT';
        paymentTotal.textContent = total.toFixed(2) + ' BDT';
        paymentDue.textContent = due.toFixed(2) + ' BDT';
        
        if (due < 0) {
            paymentDue.style.color = '#f59e0b';
        } else if (due > 0) {
            paymentDue.style.color = '#ef4444';
        } else {
            paymentDue.style.color = '#10b981';
        }
    }
    
    quantityInput.addEventListener('input', recalc);
    unitPriceInput.addEventListener('input', recalc);
    paidInput.addEventListener('input', recalc);
    
    recalc();
</script>
@endpush