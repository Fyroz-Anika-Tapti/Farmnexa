@extends('layouts.master')

@section('title', 'New Egg Sale')
@section('page-title', '')
@section('breadcrumb', 'Eggs / Sales / Create')

@push('styles')
<style>
    .sale-hero {
        background: linear-gradient(135deg, #8b5cf6 0%, #a855f7 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .sale-hero::before { content: '🥚'; position: absolute; font-size: 180px; opacity: 0.1; right: 30px; top: -30px; }
    .sale-hero h2 { font-size: 24px; font-weight: 800; margin: 0; position: relative; }
    .sale-hero .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; }

    .form-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #8b5cf6;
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
        border-color: #8b5cf6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
    }

    .sale-unit-toggle { display: flex; gap: 10px; }
    .sale-unit-btn {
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
    .sale-unit-btn.active {
        background: linear-gradient(135deg, #8b5cf6, #a855f7);
        color: white;
        border-color: #8b5cf6;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .total-display {
        background: linear-gradient(135deg, #faf5ff, #f3e8ff);
        border: 2px solid #8b5cf6;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
    }
    .total-display .label { font-size: 12px; color: #6b21a8; text-transform: uppercase; letter-spacing: 1px; font-weight: 800; }
    .total-display .amount { font-size: 32px; font-weight: 800; color: #7c3aed; margin-top: 5px; letter-spacing: -1px; }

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
        background: linear-gradient(135deg, #8b5cf6, #a855f7);
        color: white;
        border: none;
        padding: 14px 40px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 15px;
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-save-sale:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(139, 92, 246, 0.4); }
</style>
@endpush

@section('content')

<div class="sale-hero">
    <h2>🥚 New Egg Sale</h2>
    <div class="subtitle">Record a new egg sale with customer and payment details</div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('egg-sales.store') }}" method="POST">
    @csrf

    <div class="row">
        <div class="col-md-7">

            {{-- Sale Info --}}
            <div class="form-card">
                <h5 style="font-weight: 800; color: #111827; margin-bottom: 20px;">
                    <i class="fas fa-info-circle" style="color: #8b5cf6;"></i> Sale Information
                </h5>

                <div class="row">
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
                    <div class="col-md-12 mb-3">
                        <div class="form-group">
                            <label>Batch (Optional)</label>
                            <select name="batch_id" id="batch_select" class="form-control">
                                <option value="">-- No Batch --</option>
                                @foreach($batches as $batch)
                                    <option value="{{ $batch->id }}" data-bird-type="{{ $batch->bird_type }}" {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                                        {{ $batch->batch_code }} — {{ $batch->bird_type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Egg Type & Quantity --}}
            <div class="form-card">
                <h5 style="font-weight: 800; color: #111827; margin-bottom: 20px;">
                    <i class="fas fa-egg" style="color: #8b5cf6;"></i> Egg Details
                </h5>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Egg Type <span style="color:#ef4444;">*</span></label>
                            <select name="egg_type" id="egg_type_select" class="form-control" required>
                                <option value="">-- Select Egg Type --</option>
                                <option value="Layer"       {{ old('egg_type') == 'Layer' ? 'selected' : '' }}>🥚 Layer</option>
                                <option value="Sonali"      {{ old('egg_type') == 'Sonali' ? 'selected' : '' }}>🐓 Sonali</option>
                                <option value="Hash"        {{ old('egg_type') == 'Hash' ? 'selected' : '' }}>🦆 Hash</option>
                                <option value="Quail"       {{ old('egg_type') == 'Quail' ? 'selected' : '' }}>🐦 Quail</option>
                                <option value="Double Yolk" {{ old('egg_type') == 'Double Yolk' ? 'selected' : '' }}>🥚🥚 Double Yolk</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Sale Unit <span style="color:#ef4444;">*</span></label>
                            <div class="sale-unit-toggle">
                                <div class="sale-unit-btn active" data-unit="tray">🥚 Tray (30)</div>
                                <div class="sale-unit-btn" data-unit="dozen">🥚 Dozen (12)</div>
                                <div class="sale-unit-btn" data-unit="piece">🥚 Piece</div>
                            </div>
                            <input type="hidden" name="sale_unit" id="sale_unit_input" value="{{ old('sale_unit', 'tray') }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label id="qty_label">Quantity (trays) <span style="color:#ef4444;">*</span></label>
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

        <div class="col-md-5">

            {{-- Customer --}}
            <div class="form-card">
                <h5 style="font-weight: 800; color: #111827; margin-bottom: 20px;">
                    <i class="fas fa-user" style="color: #8b5cf6;"></i> Customer Info
                </h5>
                <div class="form-group mb-3">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}" placeholder="Rahim Uddin">
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="customer_phone" class="form-control" value="{{ old('customer_phone') }}" placeholder="01711111111">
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

    <div class="save-bar">
        <div style="color: #6b7280; font-size: 13px;">
            <i class="fas fa-info-circle"></i> Total: <strong id="bottom_total" style="color: #8b5cf6; font-size: 16px;">0.00 BDT</strong>
        </div>
        <div>
            <a href="{{ route('egg-sales.index') }}" class="btn btn-light" style="border-radius: 10px; padding: 12px 25px; font-weight: 700;">Cancel</a>
            <button type="submit" class="btn-save-sale">
                <i class="fas fa-save"></i> Save Sale
            </button>
        </div>
    </div>
</form>

@endsection

@push('scripts')
<script>
    const latestPrices = @json($latestPrices);
    
    const eggTypeSelect = document.getElementById('egg_type_select');
    const saleUnitInput = document.getElementById('sale_unit_input');
    const quantityInput = document.getElementById('quantity_input');
    const unitPriceInput = document.getElementById('unit_price_input');
    const qtyLabel = document.getElementById('qty_label');
    const priceHint = document.getElementById('price_hint');
    const totalDisplay = document.getElementById('total_display');
    const bottomTotal = document.getElementById('bottom_total');
    const paymentTotal = document.getElementById('payment_total');
    const paymentDue = document.getElementById('payment_due');
    const paidInput = document.getElementById('paid_input');
    const batchSelect = document.getElementById('batch_select');
    const farmSelect = document.getElementById('farm_select');
    
    // Sale unit toggle
    document.querySelectorAll('.sale-unit-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.sale-unit-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const unit = this.dataset.unit;
            saleUnitInput.value = unit;
            
            const labels = { tray: 'Quantity (trays)', dozen: 'Quantity (dozens)', piece: 'Quantity (pieces)' };
            qtyLabel.innerHTML = labels[unit] + ' <span style="color:#ef4444;">*</span>';
            
            updatePriceHint();
        });
    });
    
    // Egg type change — auto price
    eggTypeSelect.addEventListener('change', updatePriceHint);
    
    // Batch select — auto fill egg type
    batchSelect.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        if (opt.value && opt.dataset.birdType) {
            const birdType = opt.dataset.birdType;
            // Map bird type to egg type
            if (['Layer', 'Sonali', 'Hash', 'Quail'].includes(birdType)) {
                eggTypeSelect.value = birdType;
                updatePriceHint();
            }
        }
    });
    
    function updatePriceHint() {
        const eggType = eggTypeSelect.value;
        const unit = saleUnitInput.value;
        
        if (!eggType) {
            priceHint.textContent = '';
            return;
        }
        
        const prices = latestPrices[eggType];
        if (prices) {
            let price = 0;
            if (unit === 'tray') price = prices.rate_per_tray;
            else if (unit === 'dozen') price = prices.rate_per_dozen;
            else price = prices.rate_per_piece;
            
            if (price > 0) {
                priceHint.innerHTML = `💡 Latest: <strong>${price} BDT/${unit}</strong>`;
                if (!unitPriceInput.value || parseFloat(unitPriceInput.value) === 0) {
                    unitPriceInput.value = price;
                    recalc();
                }
            } else {
                priceHint.innerHTML = `⚠️ No ${unit} price for ${eggType}`;
            }
        } else {
            priceHint.innerHTML = `⚠️ No price set for ${eggType}`;
        }
    }
    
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
        
        if (due < 0) paymentDue.style.color = '#f59e0b';
        else if (due > 0) paymentDue.style.color = '#ef4444';
        else paymentDue.style.color = '#10b981';
    }
    
    quantityInput.addEventListener('input', recalc);
    unitPriceInput.addEventListener('input', recalc);
    paidInput.addEventListener('input', recalc);
    
    recalc();
</script>
@endpush