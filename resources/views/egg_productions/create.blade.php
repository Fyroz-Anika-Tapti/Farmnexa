@extends('layouts.master')

@section('title', 'Add Egg Production')
@section('page-title', 'Add Egg Production')
@section('breadcrumb', 'Poultry / Egg Production / Create')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Egg Production Details</h3>
    </div>
    <form action="{{ route('egg-productions.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Farm <span class="text-danger">*</span></label>
                    <select name="farm_id" class="form-control" required>
                        <option value="">-- Select Farm --</option>
                        @foreach($farms as $farm)
                            <option value="{{ $farm->id }}" {{ old('farm_id') == $farm->id ? 'selected' : '' }}>
                                {{ $farm->farm_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label>Section (Poultry) <span class="text-danger">*</span></label>
                    <select name="section_id" class="form-control" required>
                        <option value="">-- Select Section --</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>
                                {{ $section->section_name }} ({{ $section->section_type }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 form-group">
    <label>Batch (Optional)</label>
    <select name="batch_id" id="batch_select" class="form-control">
        <option value="">-- Select Batch --</option>
        @foreach($batches as $batch)
            <option value="{{ $batch->id }}"
                    data-bird-type="{{ $batch->bird_type }}"
                    {{ old('batch_id') == $batch->id ? 'selected' : '' }}>
                {{ $batch->batch_code }} ({{ $batch->bird_type }})
            </option>
        @endforeach
    </select>
</div>
                <div class="col-md-6 form-group">
                    <label>Production Date <span class="text-danger">*</span></label>
                    <input type="date" name="production_date" class="form-control" value="{{ old('production_date', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-4 form-group">
                    <label>Shift <span class="text-danger">*</span></label>
                    <select name="shift" class="form-control" required>
                        <option value="morning" {{ old('shift') == 'morning' ? 'selected' : '' }}>Morning</option>
                        <option value="afternoon" {{ old('shift') == 'afternoon' ? 'selected' : '' }}>Afternoon</option>
                        <option value="evening" {{ old('shift') == 'evening' ? 'selected' : '' }}>Evening</option>
                    </select>
                </div>
                {{-- Egg Type --}}
<div class="col-md-12 form-group">
    <label>Egg Type</label>
    <select name="egg_type" id="egg_type_select" class="form-control">
        <option value="">-- Auto from Batch --</option>
        <option value="Layer"       {{ old('egg_type') == 'Layer' ? 'selected' : '' }}>🥚 Layer</option>
        <option value="Sonali"      {{ old('egg_type') == 'Sonali' ? 'selected' : '' }}>🐓 Sonali</option>
        <option value="Hash"        {{ old('egg_type') == 'Hash' ? 'selected' : '' }}>🦆 Hash</option>
        <option value="Quail"       {{ old('egg_type') == 'Quail' ? 'selected' : '' }}>🐦 Quail</option>
        <option value="Double Yolk" {{ old('egg_type') == 'Double Yolk' ? 'selected' : '' }}>🥚🥚 Double Yolk</option>
    </select>
</div>

{{-- Tray-based Production --}}
<div class="col-md-12">
    <div class="card bg-light border-warning mb-3" style="border-radius: 12px;">
        <div class="card-body">
            <h6 class="text-warning font-weight-bold mb-3">
                <i class="fas fa-layer-group"></i> Tray-based Production
            </h6>
            <div class="row">
                <div class="col-md-4">
                    <label>Tray Count</label>
                    <input type="number" name="tray_count" id="tray_count" class="form-control" value="{{ old('tray_count', 0) }}" min="0" placeholder="0">
                    <small class="text-muted">কত ট্রে</small>
                </div>
                <div class="col-md-4">
                    <label>Eggs per Tray</label>
                    <input type="number" name="eggs_per_tray" id="eggs_per_tray" class="form-control" value="{{ old('eggs_per_tray', 30) }}" min="1" placeholder="30">
                    <small class="text-muted">প্রতি ট্রেতে</small>
                </div>
                <div class="col-md-4">
                    <label>Calculated Total</label>
                    <input type="text" id="calculated_total" class="form-control" readonly style="font-weight: 800; background: #fef3c7;">
                    <small class="text-muted">Auto = Tray × Per Tray</small>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Produced Eggs --}}
<div class="col-md-4 form-group">
    <label>Produced Eggs <span class="text-danger">*</span></label>
    <input type="number" name="produced_eggs" id="produced_eggs" class="form-control" value="{{ old('produced_eggs') }}" min="0" required>
    <small class="text-muted">Tray দিলে auto-fill হবে</small>
</div>
<div class="col-md-4 form-group">
    <label>Rejected Eggs</label>
    <input type="number" name="rejected_eggs" class="form-control" value="{{ old('rejected_eggs', 0) }}" min="0">
    @error('rejected_eggs') <span class="text-danger">{{ $message }}</span> @enderror
</div>

                <div class="col-md-6 form-group">
                    <label>Total Weight (kg) — Optional</label>
                    <input type="number" step="0.01" name="total_weight_kg" class="form-control" value="{{ old('total_weight_kg') }}">
                </div>
                <div class="col-md-6 form-group">
                    <label>Notes</label>
                    <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Save Record</button>
            <a href="{{ route('egg-productions.index') }}" class="btn btn-default">Cancel</a>
        </div>
    </form>
</div>
    </form>
</div>

<script>
    const trayCount = document.getElementById('tray_count');
    const eggsPerTray = document.getElementById('eggs_per_tray');
    const producedEggs = document.getElementById('produced_eggs');
    const calculatedTotal = document.getElementById('calculated_total');
    const batchSelect = document.getElementById('batch_select');
    const eggTypeSelect = document.getElementById('egg_type_select');

    function recalc() {
        const trays = parseFloat(trayCount.value) || 0;
        const perTray = parseFloat(eggsPerTray.value) || 0;
        const total = trays * perTray;

        calculatedTotal.value = total + ' eggs';

        if (total > 0 && !producedEggs.dataset.manual) {
            producedEggs.value = total;
        }
    }

    trayCount.addEventListener('input', recalc);
    eggsPerTray.addEventListener('input', recalc);

    producedEggs.addEventListener('input', function() {
        this.dataset.manual = 'true';
    });

    batchSelect.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const birdType = opt?.dataset?.birdType;
        if (birdType && ['Layer', 'Sonali', 'Hash', 'Quail'].includes(birdType)) {
            eggTypeSelect.value = birdType;
        }
    });

    recalc();
</script>

@endsection