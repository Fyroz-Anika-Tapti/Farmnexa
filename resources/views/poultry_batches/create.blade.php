@extends('layouts.master')

@section('title', 'New Poultry Batch')
@section('page-title', '')
@section('breadcrumb', 'Poultry / Batches / Create')

@push('styles')
<style>
    /* 🌿 POULTRY CREATE — SECTIONED FORM */
    .form-header-poultry {
        background: linear-gradient(135deg, #047857 0%, #059669 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .form-header-poultry::before {
        content: '🐔';
        position: absolute;
        font-size: 160px;
        opacity: 0.08;
        right: 30px;
        top: -40px;
        transform: rotate(-15deg);
    }
    .form-header-poultry h2 { font-size: 24px; font-weight: 800; margin: 0; position: relative; z-index: 1; }
    .form-header-poultry .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; z-index: 1; }

    .form-section {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #10b981;
        position: relative;
    }
    .form-section.section-2 { border-left-color: #14b8a6; }
    .form-section.section-3 { border-left-color: #059669; }
    .form-section.section-4 { border-left-color: #6ee7b7; }

    .section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0fdf4;
    }
    .section-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 16px;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }
    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: #111827;
        margin: 0;
    }
    .section-subtitle {
        font-size: 12px;
        color: #6b7280;
        margin: 2px 0 0;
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
    .form-group label .required { color: #ef4444; }
    .form-group .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .form-group .form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }
    .form-group .form-control:disabled {
        background: #f9fafb;
        color: #6b7280;
    }

    /* Auto preview */
    .auto-preview {
        background: linear-gradient(135deg, #ecfdf5, #f0fdfa);
        border: 2px dashed #10b981;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        color: #047857;
        font-weight: 700;
        margin-top: 6px;
    }
    .auto-preview i { color: #10b981; }

    /* Bird type selector — BIG cards */
    .bird-type-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .bird-type-card {
        border: 2px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        background: white;
    }
    .bird-type-card:hover {
        border-color: #10b981;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.15);
    }
    .bird-type-card.selected {
        border-color: #059669;
        background: linear-gradient(135deg, #ecfdf5, #f0fdfa);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.2);
    }
    .bird-type-card.selected::after {
        content: '✓';
        position: absolute;
        top: 10px;
        right: 12px;
        background: #10b981;
        color: white;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
    }
    .bird-type-card .icon { font-size: 40px; display: block; margin-bottom: 10px; }
    .bird-type-card .name { font-weight: 800; font-size: 15px; color: #111827; display: block; }
    .bird-type-card .desc { font-size: 11px; color: #6b7280; margin-top: 4px; font-weight: 500; }

    /* Status selector */
    .status-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }
    .status-card {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
    }
    .status-card:hover { border-color: #10b981; }
    .status-card.selected {
        border-color: #059669;
        background: #ecfdf5;
    }
    .status-card .status-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 6px;
    }
    .status-card .status-label { font-size: 12px; font-weight: 700; color: #374151; }

    /* Dynamic section — Broiler/Layer/Sonali */
    .dynamic-field {
        display: none;
        animation: fadeIn 0.3s;
    }
    .dynamic-field.active { display: block; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dynamic-notice {
        background: #fffbeb;
        border-left: 4px solid #f59e0b;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        font-size: 13px;
        color: #92400e;
        font-weight: 500;
    }

    /* Save bar */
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
    .save-bar .info {
        font-size: 13px;
        color: #6b7280;
        font-weight: 500;
    }
    .save-bar .info strong { color: #059669; font-size: 15px; }

    .btn-save-poultry {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        padding: 14px 40px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 15px;
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-save-poultry:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(16, 185, 129, 0.4);
    }

    @media (max-width: 768px) {
        .bird-type-grid { grid-template-columns: 1fr; }
        .status-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="form-header-poultry">
    <h2>🐔 Create New Poultry Batch</h2>
    <div class="subtitle">Register a new flock with complete placement details</div>
</div>

{{-- Errors --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-exclamation-circle"></i> <strong>Please fix the errors below:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('poultry-batches.store') }}" method="POST" id="batchForm">
    @csrf

    {{-- ============ SECTION 01: BATCH IDENTIFICATION ============ --}}
    <div class="form-section">
        <div class="section-header">
            <div class="section-number">01</div>
            <div>
                <h3 class="section-title">Batch Identification</h3>
                <p class="section-subtitle">Basic identification details for this batch</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Farm <span class="required">*</span></label>
                    <select name="farm_id" id="farm_id" class="form-control" required>
                        <option value="">-- Select Farm --</option>
                        @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Section / Shed <span class="required">*</span></label>
                    <select name="section_id" id="section_id" class="form-control" required>
                        <option value="">-- Select Section --</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" data-farm="{{ $section->farm_id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>{{ $section->section_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Batch Code <span class="required">*</span></label>
                    <input type="text" name="batch_code" id="batch_code" class="form-control" value="{{ old('batch_code') }}" placeholder="e.g. BR-2026-001" required>
                    <div class="auto-preview" id="batch_code_preview">
                        <i class="fas fa-magic"></i> Auto suggestion: <strong id="preview_code">BR-2026-001</strong>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Batch Name <span style="color: #9ca3af; font-weight: 600;">(Optional)</span></label>
                    <input type="text" name="batch_name" class="form-control" value="{{ old('batch_name') }}" placeholder="e.g. Summer Batch 2026">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Bird Type <span class="required">*</span></label>
                    <input type="hidden" name="bird_type" id="bird_type_input" value="{{ old('bird_type', 'Broiler') }}" required>
                    <div class="bird-type-grid">
    <div class="bird-type-card {{ old('bird_type', 'Broiler') == 'Broiler' ? 'selected' : '' }}" data-type="Broiler">
        <span class="icon">🐔</span>
        <span class="name">Broiler</span>
        <span class="desc">Meat production</span>
    </div>
    <div class="bird-type-card {{ old('bird_type') == 'Layer' ? 'selected' : '' }}" data-type="Layer">
        <span class="icon">🥚</span>
        <span class="name">Layer</span>
        <span class="desc">Egg production</span>
    </div>
    <div class="bird-type-card {{ old('bird_type') == 'Sonali' ? 'selected' : '' }}" data-type="Sonali">
        <span class="icon">🐓</span>
        <span class="name">Sonali</span>
        <span class="desc">Dual purpose</span>
    </div>
    <div class="bird-type-card {{ old('bird_type') == 'Hash' ? 'selected' : '' }}" data-type="Hash">
        <span class="icon">🦆</span>
        <span class="name">Hash</span>
        <span class="desc">Duck farming</span>
    </div>
    <div class="bird-type-card {{ old('bird_type') == 'Kobutor' ? 'selected' : '' }}" data-type="Kobutor">
        <span class="icon">🕊️</span>
        <span class="name">Kobutor</span>
        <span class="desc">Pigeon</span>
    </div>
    <div class="bird-type-card {{ old('bird_type') == 'Quail' ? 'selected' : '' }}" data-type="Quail">
        <span class="icon">🐦</span>
        <span class="name">Quail</span>
        <span class="desc">Quail farming</span>
    </div>
</div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Breed <span style="color: #9ca3af;">(Optional)</span></label>
                    <input type="text" name="breed" class="form-control" value="{{ old('breed') }}" placeholder="e.g. Ross 308, Leghorn">
                </div>
            </div>
        </div>
    </div>

    {{-- ============ SECTION 02: PLACEMENT ============ --}}
    <div class="form-section section-2">
        <div class="section-header">
            <div class="section-number">02</div>
            <div>
                <h3 class="section-title">Placement Information</h3>
                <p class="section-subtitle">When and how the birds were placed</p>
            </div>
        </div>

        <div class="row">
         <div class="col-md-4 mb-3">
            <div class="form-group">
                <label>Opening Birds <span class="required">*</span></label>
                <input type="number" name="opening_birds" id="opening_birds" class="form-control" value="{{ old('opening_birds') }}" placeholder="1000" min="1" required>
                <div class="auto-preview" style="background: linear-gradient(135deg, #fffbeb, #fef3c7); border-color: #f59e0b; color: #92400e; margin-top: 6px;">
                    <i class="fas fa-info-circle"></i> 
                    Current Live Birds stock: <strong>{{ number_format($availableBirds ?? 0) }} birds</strong>
                    <br>
                    <small>@ {{ number_format($liveBirdCost ?? 100) }} BDT per bird (auto-cost)</small>
                </div>
            </div>
         </div>
         <div class="col-md-4 mb-3">
          <div class="form-group">
            <label>Placement Date <span class="required">*</span></label>
            <input type="date" name="placement_date" id="placement_date" class="form-control" value="{{ old('placement_date', date('Y-m-d')) }}" required>
          </div>
         </div>
         <div class="col-md-4 mb-3">
         <div class="form-group">
            <label>Bird Age at Placement</label>
            <input type="text" name="bird_age_at_placement" class="form-control" value="{{ old('bird_age_at_placement', '1 Day') }}" placeholder="1 Day">
        </div>
    </div>
</div>

<!-- 👇 নতুন: Per Bird Cost -->
<div class="row">
    <div class="col-md-6 mb-3">
        <div class="form-group">
            <label>Per Bird Cost (BDT) <span class="required">*</span></label>
            <input type="number" step="0.01" name="per_bird_cost" id="per_bird_cost" class="form-control" value="{{ old('per_bird_cost', 100) }}" placeholder="100" min="0" required>
            <small class="text-muted" style="font-size: 11px;">costing of each bird</small>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="form-group">
            <label>Total Batch Cost (auto)</label>
            <div class="auto-preview" style="background: linear-gradient(135deg, #ecfdf5, #f0fdfa); border-color: #10b981; padding: 12px 16px;">
                <strong id="total_batch_cost" style="font-size: 18px; color: #047857;">0.00 BDT</strong>
                <small class="d-block" style="color: #6b7280; margin-top: 2px;">opening birds × per bird cost</small>
            </div>
        </div>
    </div>
</div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Supplier</label>
                    <input type="text" name="source_supplier" class="form-control" value="{{ old('source_supplier') }}" placeholder="e.g. Agro Hatchery Ltd">
                </div>
            </div>
        </div>
    </div>

    {{-- ============ SECTION 03: CONFIGURATION (Dynamic) ============ --}}
    <div class="form-section section-3">
        <div class="section-header">
            <div class="section-number">03</div>
            <div>
                <h3 class="section-title">Operational Configuration</h3>
                <p class="section-subtitle">Type-specific production settings</p>
            </div>
        </div>

        {{-- Broiler specific --}}
        <div class="dynamic-field" id="field_broiler">
            <div class="dynamic-notice">
                🐔 <strong>Broiler Configuration:</strong> Broilers are raised for meat production. Set the expected harvest date based on your target cycle (usually 35-45 days).
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label>Expected Harvest Date</label>
                        <input type="date" name="expected_harvest_date" id="expected_harvest_date" class="form-control" value="{{ old('expected_harvest_date') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Layer specific --}}
        <div class="dynamic-field" id="field_layer">
            <div class="dynamic-notice">
                🥚 <strong>Layer Configuration:</strong> Layers are raised for egg production. Set the expected laying start date (usually 18-20 weeks).
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label>Expected Laying Start</label>
                        <input type="date" name="expected_laying_start" id="expected_laying_start" class="form-control" value="{{ old('expected_laying_start') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Sonali specific --}}
        <div class="dynamic-field" id="field_sonali">
            <div class="dynamic-notice">
                🐓 <strong>Sonali Configuration:</strong> Sonali is a dual-purpose breed (both meat & eggs). Set target production goals.
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="form-group">
                        <label>Target Production Cycle</label>
                        <input type="text" name="target_cycle" class="form-control" value="{{ old('target_cycle') }}" placeholder="e.g. 60 days">
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Target Bird Capacity</label>
                    <input type="number" name="target_capacity" class="form-control" value="{{ old('target_capacity') }}" placeholder="e.g. 1000">
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="form-group">
                    <label>Cost Centre</label>
                    <select name="cost_centre_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($costCentres ?? [] as $cc)
                            <option value="{{ $cc->id }}" {{ old('cost_centre_id') == $cc->id ? 'selected' : '' }}>{{ $cc->centre_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Any additional notes about this batch...">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ SECTION 04: STATUS ============ --}}
    <div class="form-section section-4">
        <div class="section-header">
            <div class="section-number">04</div>
            <div>
                <h3 class="section-title">Batch Status</h3>
                <p class="section-subtitle">Current state of this batch</p>
            </div>
        </div>

        <div class="form-group">
            <label>Status <span class="required">*</span></label>
            <input type="hidden" name="status" id="status_input" value="{{ old('status', 'active') }}" required>
            <div class="status-grid">
                <div class="status-card {{ old('status', 'active') == 'planned' ? 'selected' : '' }}" data-status="planned">
                    <span class="status-dot" style="background: #f59e0b;"></span>
                    <span class="status-label">Planned</span>
                </div>
                <div class="status-card {{ old('status', 'active') == 'active' ? 'selected' : '' }}" data-status="active">
                    <span class="status-dot" style="background: #10b981;"></span>
                    <span class="status-label">Active</span>
                </div>
                <div class="status-card {{ old('status', 'active') == 'completed' ? 'selected' : '' }}" data-status="completed">
                    <span class="status-dot" style="background: #6b7280;"></span>
                    <span class="status-label">Completed</span>
                </div>
                <div class="status-card {{ old('status', 'active') == 'cancelled' ? 'selected' : '' }}" data-status="cancelled">
                    <span class="status-dot" style="background: #ef4444;"></span>
                    <span class="status-label">Cancelled</span>
                </div>
            </div>
        </div>
    </div>

    {{-- SAVE BAR --}}
    <div class="save-bar">
        <div class="info">
            <i class="fas fa-info-circle"></i> 
            <strong id="summary_birds">0</strong> birds · 
            <span id="summary_type">Broiler</span> · 
            <span id="summary_date">Today</span>
        </div>
        <div>
            <a href="{{ route('poultry-batches.index') }}" class="btn btn-light" style="border-radius: 10px; padding: 12px 25px; font-weight: 700;">
                Cancel
            </a>
            <button type="submit" class="btn-save-poultry">
                <i class="fas fa-save"></i> Save Batch
            </button>
        </div>
    </div>

</form>
@endsection

@push('scripts')
<script>
    // ========== Bird Type Selection ==========
    const birdTypeInput = document.getElementById('bird_type_input');
    const birdTypeCards = document.querySelectorAll('.bird-type-card');
    
    function updateDynamicFields() {
        const type = birdTypeInput.value;
        
        // Hide all dynamic fields
        document.querySelectorAll('.dynamic-field').forEach(f => f.classList.remove('active'));
        
        // Show relevant field
        const fieldMap = {
            'Broiler': 'field_broiler',
            'Layer': 'field_layer',
            'Sonali': 'field_sonali',
        };
        
        if (fieldMap[type]) {
            document.getElementById(fieldMap[type]).classList.add('active');
        }
        
        // Update summary
        document.getElementById('summary_type').textContent = type;
        
        // Update batch code prefix
        updateBatchCodePreview();
    }
    
    birdTypeCards.forEach(card => {
        card.addEventListener('click', function() {
            birdTypeCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            birdTypeInput.value = this.dataset.type;
            updateDynamicFields();
        });
    });

    // ========== Status Selection ==========
    const statusInput = document.getElementById('status_input');
    const statusCards = document.querySelectorAll('.status-card');
    
    statusCards.forEach(card => {
        card.addEventListener('click', function() {
            statusCards.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            statusInput.value = this.dataset.status;
        });
    });

    // ========== Batch Code Auto Preview ==========
    function updateBatchCodePreview() {
        const type = birdTypeInput.value || 'Broiler';
        const prefixMap = {
            'Broiler': 'BR',
            'Layer': 'LY',
            'Sonali': 'SN',
            'Hash': 'HS',
            'Kobutor': 'KB',
            'Quail': 'QL',
        };
        const prefix = prefixMap[type] || 'BR';
        const year = new Date().getFullYear();
        
        // Random for demo — actual will be from DB in future
        const random = String(Math.floor(Math.random() * 999) + 1).padStart(3, '0');
        const preview = `${prefix}-${year}-${random}`;
        
        document.getElementById('preview_code').textContent = preview;
    }

    // ========== Summary Update ==========
    const openingBirdsInput = document.getElementById('opening_birds');
    const placementDateInput = document.getElementById('placement_date');
    
    function updateSummary() {
        const birds = openingBirdsInput.value || 0;
        document.getElementById('summary_birds').textContent = birds;
    }
    
    openingBirdsInput.addEventListener('input', updateSummary);
    
    // ========== Farm Filter for Section ==========
    document.getElementById('farm_id').addEventListener('change', function() {
        const farmId = this.value;
        document.querySelectorAll('#section_id option').forEach(opt => {
            if (!opt.value) return;
            opt.style.display = (!farmId || opt.dataset.farm === farmId) ? '' : 'none';
        });
    });

    // ========== Initialize ==========
    updateDynamicFields();
    updateSummary();

    // ========== Per Bird Cost Calculation ==========
const perBirdCostInput = document.getElementById('per_bird_cost');

function updateTotalCost() {
    const birds = parseFloat(openingBirdsInput.value) || 0;
    const perBird = parseFloat(perBirdCostInput.value) || 0;
    const total = birds * perBird;
    
    document.getElementById('total_batch_cost').textContent = 
        total.toLocaleString('en-BD', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' BDT';
}

openingBirdsInput.addEventListener('input', updateTotalCost);
perBirdCostInput.addEventListener('input', updateTotalCost);

// Call once on load
updateTotalCost();
</script>
@endpush