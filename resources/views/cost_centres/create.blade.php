@extends('layouts.master')

@section('title', 'Create Cost Centre')
@section('page-title', '')
@section('breadcrumb', 'Cost Centres / Create')

@push('styles')
<style>
    .form-header-cc {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        color: white;
        padding: 25px 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .form-header-cc::before { content: '💼'; position: absolute; font-size: 180px; opacity: 0.1; right: 20px; top: -30px; }
    .form-header-cc h2 { font-size: 24px; font-weight: 800; margin: 0; position: relative; }
    .form-header-cc .subtitle { font-size: 13px; opacity: 0.9; margin-top: 5px; position: relative; }

    .form-section-cc {
        background: white;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        border-left: 5px solid #6366f1;
    }
    .form-section-cc.section-2 { border-left-color: #8b5cf6; }
    .form-section-cc.section-3 { border-left-color: #a855f7; }
    .form-section-cc.section-4 { border-left-color: #c084fc; }

    .section-header-cc {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f3f4f6;
    }
    .section-num {
        width: 40px; height: 40px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 16px;
        box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
    }
    .section-title-cc { font-size: 16px; font-weight: 800; color: #111827; margin: 0; }
    .section-sub-cc { font-size: 12px; color: #6b7280; margin: 2px 0 0; }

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
        padding: 10px 14px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .form-group .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .auto-badge {
        background: linear-gradient(135deg, #ede9fe, #f3e8ff);
        border: 2px dashed #8b5cf6;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        color: #6d28d9;
        font-weight: 700;
        margin-top: 6px;
    }

    .save-bar-cc {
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
    .btn-save-cc {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        border: none;
        padding: 14px 40px;
        border-radius: 12px;
        font-weight: 800;
        font-size: 15px;
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        transition: all 0.3s;
        cursor: pointer;
    }
    .btn-save-cc:hover { transform: translateY(-2px); box-shadow: 0 12px 30px rgba(99, 102, 241, 0.4); }
</style>
@endpush

@section('content')

<div class="form-header-cc">
    <h2>💼 Create Cost Centre</h2>
    <div class="subtitle">Define a new operational cost centre for your farm</div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius: 12px;">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('cost-centres.store') }}" method="POST">
    @csrf

    {{-- Section 1: Basic Information --}}
    <div class="form-section-cc">
        <div class="section-header-cc">
            <div class="section-num">01</div>
            <div>
                <h3 class="section-title-cc">Basic Information</h3>
                <p class="section-sub-cc">Basic identification details</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Farm <span style="color:#ef4444;">*</span></label>
                    <select name="farm_id" class="form-control" required>
                        <option value="">-- Select Farm --</option>
                        @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>{{ $farm->farm_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Section / Department</label>
                    <select name="section_id" class="form-control">
                        <option value="">-- None (General) --</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>
                                {{ $section->section_name }} ({{ $section->section_type }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Cost Centre Code <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="centre_code" class="form-control" value="{{ old('centre_code', $autoCode) }}" required>
                    <div class="auto-badge">
                        <i class="fas fa-magic"></i> Auto: {{ $autoCode }}
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Cost Centre Name <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="centre_name" class="form-control" value="{{ old('centre_name') }}" placeholder="e.g. Dairy Production" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Cost Centre Type <span style="color:#ef4444;">*</span></label>
                    <select name="centre_type" class="form-control" required>
                        <option value="Operational"    {{ old('centre_type', 'Operational') == 'Operational' ? 'selected' : '' }}>Operational</option>
                        <option value="Production"     {{ old('centre_type') == 'Production' ? 'selected' : '' }}>Production</option>
                        <option value="Administrative" {{ old('centre_type') == 'Administrative' ? 'selected' : '' }}>Administrative</option>
                        <option value="Support"        {{ old('centre_type') == 'Support' ? 'selected' : '' }}>Support</option>
                        <option value="Maintenance"    {{ old('centre_type') == 'Maintenance' ? 'selected' : '' }}>Maintenance</option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Status <span style="color:#ef4444;">*</span></label>
                    <select name="status" class="form-control" required>
                        <option value="active"   {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Purpose or notes...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 2: Budget & Allocation --}}
    <div class="form-section-cc section-2">
        <div class="section-header-cc">
            <div class="section-num">02</div>
            <div>
                <h3 class="section-title-cc">Budget & Allocation</h3>
                <p class="section-sub-cc">Financial limit and tracking</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Monthly Budget (BDT)</label>
                    <input type="number" step="0.01" name="monthly_budget" class="form-control" value="{{ old('monthly_budget', 0) }}" min="0" placeholder="0.00">
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Budget Period</label>
                    <select name="budget_period" class="form-control">
                        <option value="monthly"   {{ old('budget_period', 'monthly') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                        <option value="quarterly" {{ old('budget_period') == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                        <option value="yearly"    {{ old('budget_period') == 'yearly' ? 'selected' : '' }}>Yearly</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    {{-- Section 3: Operational --}}
    <div class="form-section-cc section-3">
        <div class="section-header-cc">
            <div class="section-num">03</div>
            <div>
                <h3 class="section-title-cc">Operational Settings</h3>
                <p class="section-sub-cc">Responsibility and timing</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="form-group">
                    <label>Responsible Person</label>
                    <input type="text" name="responsible_person" class="form-control" value="{{ old('responsible_person') }}" placeholder="e.g. Karim Mia">
                </div>
            </div>
        </div>
    </div>

    {{-- Save Bar --}}
    <div class="save-bar-cc">
        <div style="color: #6b7280; font-size: 13px;">
            <i class="fas fa-info-circle"></i> Fill all required fields marked with *
        </div>
        <div>
            <a href="{{ route('cost-centres.index') }}" class="btn btn-light" style="border-radius: 10px; padding: 12px 25px; font-weight: 700;">
                Cancel
            </a>
            <button type="submit" class="btn-save-cc">
                <i class="fas fa-save"></i> Create Cost Centre
            </button>
        </div>
    </div>
</form>

@endsection