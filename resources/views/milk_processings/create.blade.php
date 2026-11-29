@extends('layouts.master')

@section('title', 'Milk Processing')
@section('page-title', '')
@section('breadcrumb', 'Milk / Processing / New')

@push('styles')
<style>
    /* 🌟 UNIQUE ORANGE THEME for Milk Processing */
    .processing-hero {
        background: linear-gradient(135deg, #ff9a56 0%, #ff6b35 50%, #e8590c 100%);
        color: white;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(255, 107, 53, 0.35);
        position: relative;
        overflow: hidden;
    }
    .processing-hero::before {
        content: '🥛';
        position: absolute;
        font-size: 200px;
        opacity: 0.1;
        right: -30px;
        top: -50px;
        transform: rotate(15deg);
    }
    .processing-hero h2 { font-size: 32px; font-weight: 800; margin: 0; letter-spacing: -1px; }
    .processing-hero .subtitle { font-size: 14px; opacity: 0.9; margin-top: 5px; }

    .mini-stat {
        background: white;
        border-radius: 12px;
        padding: 15px 18px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        border-left: 4px solid #ff6b35;
        transition: all 0.3s;
    }
    .mini-stat:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .mini-stat .label { font-size: 11px; color: #999; text-transform: uppercase; letter-spacing: 1px; font-weight: 700; }
    .mini-stat .value { font-size: 22px; font-weight: 800; color: #333; margin: 0; }

    /* Product chips — bigger, premium */
    .product-section {
        background: linear-gradient(135deg, #fff9f5 0%, #fff 100%);
        padding: 25px;
        border-radius: 16px;
        border: 1px solid #ffe4d3;
    }
    .product-card {
        display: inline-block;
        padding: 18px 12px;
        margin: 6px;
        width: 110px;
        border: 2px solid #ffe4d3;
        border-radius: 14px;
        cursor: pointer;
        transition: all 0.25s;
        text-align: center;
        background: white;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(255, 107, 53, 0.2);
        border-color: #ffb088;
    }
    .product-card.active {
        background: linear-gradient(135deg, #ff9a56, #ff6b35);
        color: white;
        border-color: #ff6b35;
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
    }
    .product-card .icon { font-size: 32px; display: block; margin-bottom: 6px; }
    .product-card .name { font-size: 12px; font-weight: 700; }

    /* Input cards */
    .input-card {
        background: white;
        border: 2px solid #f0f0f0;
        border-radius: 14px;
        padding: 18px;
        transition: all 0.2s;
    }
    .input-card:focus-within {
        border-color: #ff6b35;
        box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1);
    }
    .input-card .label {
        font-size: 11px;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        margin-bottom: 8px;
        display: block;
    }
    .input-card input,
    .input-card select {
        border: none;
        font-size: 22px;
        font-weight: 800;
        color: #333;
        padding: 0;
        background: transparent;
        width: 100%;
    }
    .input-card input:focus,
    .input-card select:focus { outline: none; box-shadow: none; }
    .input-card .unit { font-size: 13px; color: #999; font-weight: 600; }

    /* Yield slider */
    .yield-display {
        background: linear-gradient(135deg, #fff4e6, #ffe8d6);
        border-radius: 12px;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 8px;
    }

    /* Cost breakdown */
    .cost-card {
        background: linear-gradient(135deg, #fffbf5, #fff);
        border: 1px solid #ffd9b8;
        border-radius: 14px;
        padding: 20px;
    }
    .cost-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px dashed #ffe4d3;
    }
    .cost-row:last-child { border-bottom: none; }
    .cost-row .icon { font-size: 22px; margin-right: 10px; }
    .cost-row .name { font-size: 13px; color: #666; font-weight: 600; }
    .cost-row input {
        width: 100px;
        text-align: right;
        border: 1px solid #e3e3e3;
        border-radius: 8px;
        padding: 6px 10px;
        font-weight: 700;
    }

    /* Profit display */
    .profit-hero {
        background: linear-gradient(135deg, #28a745, #20c997);
        color: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 10px 30px rgba(40, 167, 69, 0.35);
        text-align: center;
    }
    .profit-hero.loss {
        background: linear-gradient(135deg, #dc3545, #c82333);
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.35);
    }
    .profit-hero .label { font-size: 12px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; }
    .profit-hero .amount { font-size: 38px; font-weight: 800; margin: 8px 0; letter-spacing: -1px; }

    .metric-box {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        border-left: 4px solid #ff6b35;
    }

    /* Save button */
    .save-btn-processing {
        background: linear-gradient(135deg, #ff9a56, #ff6b35);
        color: white;
        border: none;
        padding: 16px 50px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 800;
        letter-spacing: 0.5px;
        box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
        transition: all 0.3s;
        width: 100%;
    }
    .save-btn-processing:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(255, 107, 53, 0.5);
        color: white;
    }

    .recent-batch-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 10px;
        border-left: 4px solid #ff6b35;
        transition: all 0.2s;
    }
    .recent-batch-card:hover { background: #fffbf5; }
</style>
@endpush

@section('content')

{{-- Success/Error --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-check-circle"></i> <strong>{{ session('success') }}</strong>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
@endif

{{-- HERO — unique for Processing --}}
<div class="processing-hero mb-4">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2>🥛 Milk Processing</h2>
            <div class="subtitle">Transform raw milk into premium products — Curd, Ghee, Paneer & more</div>
        </div>
        <div class="col-md-4 text-right">
            <div style="font-size: 42px; font-weight: 800;">{{ $todayBatches }}</div>
            <div style="font-size: 13px; opacity: 0.9;">Batches Today</div>
        </div>
    </div>
</div>

{{-- Quick Stats --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="mini-stat">
            <div class="label">This Week</div>
            <div class="value">{{ $weekBatches }} batches</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="mini-stat">
            <div class="label">Milk In (Week)</div>
            <div class="value">{{ number_format($weekMilkIn, 1) }} L</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="mini-stat">
            <div class="label">Milk In (Today)</div>
            <div class="value">{{ number_format($todayMilkIn, 1) }} L</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="mini-stat" style="border-left-color: #28a745;">
            <div class="label">Available Stock</div>
            <div class="value text-success">{{ number_format($availableMilk, 1) }} L</div>
        </div>
    </div>
</div>

<form action="{{ route('milk-processings.store') }}" method="POST" id="processing_form">
    @csrf

    <div class="row">
        {{-- LEFT: Main form --}}
        <div class="col-md-7">

            {{-- Batch Setup --}}
            <div class="card shadow-sm mb-3" style="border-radius: 16px; border: none;">
                <div class="card-body">
                    <h5 class="mb-3" style="font-weight: 800; color: #333;">
                        <i class="fas fa-cog text-warning"></i> Batch Setup
                    </h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="small font-weight-bold text-muted">FARM *</label>
                            <select name="farm_id" class="form-control" required>
                                <option value="">-- Select Farm --</option>
                                @foreach($farms as $farm)
                                    <option value="{{ $farm->id }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="small font-weight-bold text-muted">SECTION</label>
                            <select name="section_id" class="form-control">
                                <option value="">-- None --</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>{{ $section->section_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="small font-weight-bold text-muted">DATE *</label>
                            <input type="date" name="processing_date" class="form-control" value="{{ old('processing_date', date('Y-m-d')) }}" required>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Product Selection --}}
            <div class="card shadow-sm mb-3" style="border-radius: 16px; border: none;">
                <div class="card-body">
                    <h5 class="mb-3" style="font-weight: 800; color: #333;">
                        <i class="fas fa-star text-warning"></i> Select Product
                    </h5>
                    <div class="product-section">
                        @foreach(['Curd (দই)' => '🍶', 'Ghee (ঘি)' => '🧈', 'Paneer (পনির)' => '🧀', 'Butter (মাখন)' => '🧈', 'Sweet (মিষ্টি)' => '🍬', 'Other' => '📦'] as $product => $icon)
                            <div class="product-card" data-product="{{ $product }}">
                                <span class="icon">{{ $icon }}</span>
                                <span class="name">{{ $product }}</span>
                            </div>
                        @endforeach
                        <input type="hidden" name="product_name" id="product_input" value="{{ old('product_name') }}" required>
                    </div>
                </div>
            </div>

            {{-- Quantity & Yield --}}
            <div class="card shadow-sm mb-3" style="border-radius: 16px; border: none;">
                <div class="card-body">
                    <h5 class="mb-3" style="font-weight: 800; color: #333;">
                        <i class="fas fa-flask text-warning"></i> Quantity & Yield
                    </h5>

                    {{-- Input Milk --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="input-card">
                                <label class="label">🥛 Input Milk</label>
                                <div class="d-flex justify-content-between align-items-end">
                                    <input type="number" step="0.01" name="input_milk_liters" id="input_milk" value="{{ old('input_milk_liters') }}" placeholder="0.00" max="{{ $availableMilk }}" required>
                                    <span class="unit">L</span>
                                </div>
                                <div class="yield-display">
                                    <small>Available</small>
                                    <small><strong id="available_milk_badge">{{ number_format($availableMilk, 2) }} L</strong> @ <strong>{{ number_format($avgMilkCost, 2) }} BDT/L</strong></small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="input-card">
                                <label class="label">⚗️ Yield Rate</label>
                                <div class="d-flex justify-content-between align-items-end">
                                    <input type="number" step="0.01" name="yield_rate" id="yield_rate" value="{{ old('yield_rate', 20) }}" placeholder="20">
                                    <span class="unit">%</span>
                                </div>
                                <div class="yield-display">
                                    <small>Product auto-sets rate</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Output --}}
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="input-card">
                                <label class="label">📦 Output Quantity</label>
                                <div class="d-flex justify-content-between align-items-end">
                                    <input type="number" step="0.01" name="output_quantity" id="output_qty" value="{{ old('output_quantity') }}" placeholder="0.00" required>
                                    <select name="unit" id="unit_select" class="unit" style="width: 80px; border: none; background: transparent;">
                                        <option value="kg">kg</option>
                                        <option value="liter">liter</option>
                                        <option value="piece">piece</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="input-card">
                                <label class="label">💰 Selling Price/Unit</label>
                                <div class="d-flex justify-content-between align-items-end">
                                    <input type="number" step="0.01" name="selling_price_per_unit" id="sell_price" value="{{ old('selling_price_per_unit', 0) }}" placeholder="0.00">
                                    <span class="unit">BDT</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cost Breakdown --}}
            <div class="card shadow-sm mb-3" style="border-radius: 16px; border: none;">
                <div class="card-body">
                    <h5 class="mb-3" style="font-weight: 800; color: #333;">
                        <i class="fas fa-receipt text-warning"></i> Processing Cost Breakdown
                    </h5>

                    <div class="cost-card">
                        <div class="cost-row">
                            <div class="d-flex align-items-center">
                                <span class="icon">👷</span>
                                <span class="name">Labor Cost</span>
                            </div>
                            <input type="number" step="0.01" name="labor_cost" id="labor_cost" value="{{ old('labor_cost', 0) }}" placeholder="0.00">
                        </div>
                        <div class="cost-row">
                            <div class="d-flex align-items-center">
                                <span class="icon">🔥</span>
                                <span class="name">Fuel / Gas</span>
                            </div>
                            <input type="number" step="0.01" name="fuel_cost" id="fuel_cost" value="{{ old('fuel_cost', 0) }}" placeholder="0.00">
                        </div>
                        <div class="cost-row">
                            <div class="d-flex align-items-center">
                                <span class="icon">📦</span>
                                <span class="name">Packaging</span>
                            </div>
                            <input type="number" step="0.01" name="packaging_cost" id="packaging_cost" value="{{ old('packaging_cost', 0) }}" placeholder="0.00">
                        </div>
                        <div class="cost-row">
                            <div class="d-flex align-items-center">
                                <span class="icon">📝</span>
                                <span class="name">Other</span>
                            </div>
                            <input type="number" step="0.01" name="other_cost" id="other_cost" value="{{ old('other_cost', 0) }}" placeholder="0.00">
                        </div>

                        <div class="d-flex justify-content-between mt-3 pt-3" style="border-top: 2px solid #ff6b35;">
                            <strong style="font-size: 15px;">Total Processing</strong>
                            <strong style="font-size: 20px; color: #ff6b35;">
                                <span id="total_processing_display">0.00</span> BDT
                            </strong>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label class="small font-weight-bold text-muted">NOTES</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT: Live Profit --}}
        <div class="col-md-5">
            <div style="position: sticky; top: 20px;">

                {{-- Profit Hero --}}
                <div class="profit-hero mb-3" id="profit_hero">
                    <div class="label">Estimated Profit</div>
                    <div class="amount"><span id="profit_display">0.00</span> <small style="font-size: 18px;">BDT</small></div>
                    <div style="font-size: 12px; opacity: 0.9;">Revenue − Total Cost</div>
                </div>
              

        {{-- Per Unit Cost Card --}}
<div class="card shadow-sm mb-3" style="border-radius: 16px; border: none; background: linear-gradient(135deg, #fff9f5 0%, #fff 100%);">
    <div class="card-body">
        <h6 class="mb-3" style="font-weight: 800; color: #ff6b35;">
            <i class="fas fa-calculator"></i> Per Unit Cost
        </h6>
        
        <div class="metric-box" style="border-left-color: #ff6b35;">
            <span>Cost / Unit</span>
            <strong style="color: #ff6b35; font-size: 18px;">
                <span id="cost_per_unit_display">0.00</span> BDT
            </strong>
        </div>
        
        <div class="metric-box" style="border-left-color: #28a745;">
            <span>Selling / Unit</span>
            <strong style="color: #28a745; font-size: 18px;">
                <span id="sell_per_unit_display">0.00</span> BDT
            </strong>
        </div>
        
        <div class="metric-box" id="unit_profit_box" style="border-left-color: #28a745; background: #f0fdf4;">
            <span>Profit / Unit</span>
            <strong style="font-size: 18px;">
                <span id="profit_per_unit_display">0.00</span> BDT
            </strong>
        </div>
        
        <div style="font-size: 12px; color: #999; text-align: center; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #e3e3e3;">
            <strong>Total:</strong> <span id="unit_output_label">0</span> <span id="unit_label">kg</span>
        </div>
    </div>
</div>


                {{-- Revenue --}}
                <div class="card shadow-sm mb-3" style="border-radius: 16px; border: none;">
                    <div class="card-body">
                        <h6 class="mb-3" style="font-weight: 800; color: #28a745;">
                            <i class="fas fa-arrow-up"></i> Revenue
                        </h6>
                        <div class="metric-box" style="border-left-color: #28a745;">
                            <span>Output × Price</span>
                            <strong style="color: #28a745; font-size: 18px;"><span id="revenue_display">0.00</span> BDT</strong>
                        </div>
                    </div>
                </div>

                {{-- Cost Breakdown --}}
                <div class="card shadow-sm mb-3" style="border-radius: 16px; border: none;">
                    <div class="card-body">
                        <h6 class="mb-3" style="font-weight: 800; color: #dc3545;">
                            <i class="fas fa-arrow-down"></i> Total Cost
                        </h6>
                        <div class="metric-box">
                            <span>🥛 Milk Cost</span>
                            <strong><span id="mc_display">0.00</span> BDT</strong>
                        </div>
                        <div class="metric-box">
                            <span>⚙️ Processing</span>
                            <strong><span id="pc_display">0.00</span> BDT</strong>
                        </div>
                        <div class="metric-box" style="border-left-color: #dc3545; background: #fff5f5;">
                            <span><strong>Total</strong></span>
                            <strong style="color: #dc3545; font-size: 18px;"><span id="tc_display">0.00</span> BDT</strong>
                        </div>
                    </div>
                </div>

                {{-- Save Button --}}
                <button type="submit" class="save-btn-processing">
                    <i class="fas fa-save"></i> Save Processing Batch
                </button>
                <a href="{{ route('milk-processings.index') }}" class="btn btn-light btn-block mt-2" style="border-radius: 12px; padding: 12px;">
                    Cancel
                </a>

            </div>
        </div>
    </div>
</form>

{{-- Recent Batches --}}
@if($previousBatches->count() > 0)
<div class="mt-5">
    <h5 style="font-weight: 800; color: #333;">
        <i class="fas fa-history text-warning"></i> Recent Batches
    </h5>
    <div class="row">
        @foreach($previousBatches as $batch)
        <div class="col-md-6 col-lg-4 mb-3">
            <div class="recent-batch-card">
                <div class="d-flex justify-content-between mb-2">
                    <strong style="color: #ff6b35;">{{ $batch->product_name }}</strong>
                    <small class="text-muted">{{ $batch->processing_date->format('d M') }}</small>
                </div>
                <div class="d-flex justify-content-between small">
                    <span>Input: {{ number_format($batch->input_milk_liters, 1) }} L</span>
                    <span>Output: {{ number_format($batch->output_quantity, 1) }} {{ $batch->unit }}</span>
                </div>
                <hr class="my-2">
                <div class="d-flex justify-content-between">
                    <small class="text-muted">Profit</small>
                    <strong class="{{ $batch->profit >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($batch->profit, 2) }} BDT
                    </strong>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    const MILK_PRICE = {{ $avgMilkCost }};
    const YIELD_RATES = {
        'Curd (দই)': 20,
        'Ghee (ঘি)': 10,
        'Paneer (পনির)': 15,
        'Butter (মাখন)': 20,
        'Sweet (মিষ্টি)': 25,
        'Other': 20,
    };

    // Product cards
    document.querySelectorAll('.product-card').forEach(card => {
        card.addEventListener('click', function() {
            document.querySelectorAll('.product-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            const product = this.dataset.product;
            document.getElementById('product_input').value = product;

            if (YIELD_RATES[product]) {
                document.getElementById('yield_rate').value = YIELD_RATES[product];
                recalc();
            }
        });
    });

    // Pre-select old value
    const oldProduct = document.getElementById('product_input').value;
    if (oldProduct) {
        document.querySelectorAll('.product-card').forEach(c => {
            if (c.dataset.product === oldProduct) c.classList.add('active');
        });
    }

    // Inputs
    const inputMilk    = document.getElementById('input_milk');
    const yieldRate    = document.getElementById('yield_rate');
    const outputQty    = document.getElementById('output_qty');
    const sellPrice    = document.getElementById('sell_price');
    const laborCost    = document.getElementById('labor_cost');
    const fuelCost     = document.getElementById('fuel_cost');
    const packagingCost = document.getElementById('packaging_cost');
    const otherCost    = document.getElementById('other_cost');

    function recalc() {
    const milkLiters = parseFloat(inputMilk.value) || 0;
    const yieldPct = parseFloat(yieldRate.value) || 0;

    // Auto output
    if (!outputQty.dataset.manual) {
        outputQty.value = (milkLiters * (yieldPct / 100)).toFixed(2);
    }

    const output = parseFloat(outputQty.value) || 0;
    const sellP = parseFloat(sellPrice.value) || 0;

    // Auto milk cost
    const mc = milkLiters * MILK_PRICE;

    // Processing cost
    const lc = parseFloat(laborCost.value) || 0;
    const fc = parseFloat(fuelCost.value) || 0;
    const pc = parseFloat(packagingCost.value) || 0;
    const oc = parseFloat(otherCost.value) || 0;
    const totalProcessing = lc + fc + pc + oc;

    document.getElementById('total_processing_display').textContent = totalProcessing.toFixed(2);

    const totalCost = mc + totalProcessing;
    const revenue = output * sellP;
    const profit = revenue - totalCost;

    document.getElementById('mc_display').textContent = mc.toFixed(2);
    document.getElementById('pc_display').textContent = totalProcessing.toFixed(2);
    document.getElementById('tc_display').textContent = totalCost.toFixed(2);
    document.getElementById('revenue_display').textContent = revenue.toFixed(2);
    document.getElementById('profit_display').textContent = profit.toFixed(2);

    // 👇 Per Unit Calculation (নতুন)
    const costPerUnit  = output > 0 ? totalCost / output : 0;
    const sellPerUnit  = sellP;
    const profitPerUnit = sellPerUnit - costPerUnit;

    document.getElementById('cost_per_unit_display').textContent = costPerUnit.toFixed(2);
    document.getElementById('sell_per_unit_display').textContent = sellPerUnit.toFixed(2);
    document.getElementById('profit_per_unit_display').textContent = profitPerUnit.toFixed(2);
    document.getElementById('unit_output_label').textContent = output.toFixed(2);
    document.getElementById('unit_label').textContent = document.getElementById('unit_select').value;

    // Color change based on profit per unit
    const unitProfitBox = document.getElementById('unit_profit_box');
    if (profitPerUnit >= 0) {
        unitProfitBox.style.background = '#f0fdf4';
        unitProfitBox.style.borderLeftColor = '#28a745';
        unitProfitBox.querySelector('strong').style.color = '#28a745';
    } else {
        unitProfitBox.style.background = '#fff5f5';
        unitProfitBox.style.borderLeftColor = '#dc3545';
        unitProfitBox.querySelector('strong').style.color = '#dc3545';
    }

    const profitHero = document.getElementById('profit_hero');
    if (profit < 0) {
        profitHero.classList.add('loss');
    } else {
        profitHero.classList.remove('loss');
    }
}
    inputMilk.addEventListener('input', recalc);
    yieldRate.addEventListener('input', recalc);
    sellPrice.addEventListener('input', recalc);
    laborCost.addEventListener('input', recalc);
    fuelCost.addEventListener('input', recalc);
    packagingCost.addEventListener('input', recalc);
    otherCost.addEventListener('input', recalc);

    outputQty.addEventListener('input', function() {
        this.dataset.manual = 'true';
        recalc();
    });

    recalc();
</script>
@endpush