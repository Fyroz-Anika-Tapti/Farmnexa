@extends('layouts.master')

@section('title', 'Poultry Batches')
@section('page-title', '')
@section('breadcrumb', 'Poultry / Batches')

@push('styles')
<style>
    /* 🌿 POULTRY — TABLE ROW + EXPAND LAYOUT */
    .poultry-header {
        background: linear-gradient(135deg, #047857 0%, #059669 100%);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 24px;
        position: relative;
        overflow: hidden;
    }
    .poultry-header::before {
        content: '🐔';
        position: absolute;
        font-size: 180px;
        opacity: 0.08;
        right: 20px;
        top: -40px;
        transform: rotate(-15deg);
    }
    .poultry-header .title { position: relative; z-index: 1; }
    .poultry-header h1 { font-size: 26px; font-weight: 800; margin: 0; }
    .poultry-header .subtitle { font-size: 13px; opacity: 0.85; margin-top: 4px; }

    .new-btn-header {
        background: white;
        color: #047857;
        padding: 11px 22px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .new-btn-header:hover {
        background: #f0fdf4;
        color: #065f46;
        text-decoration: none;
        transform: translateY(-1px);
    }

    /* Inline stats */
    .header-stats {
        display: flex;
        gap: 30px;
        margin-top: 15px;
        position: relative;
        z-index: 1;
    }
    .header-stat {
        display: flex;
        flex-direction: column;
    }
    .header-stat .num {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.5px;
    }
    .header-stat .lbl {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
        opacity: 0.8;
        font-weight: 600;
    }

    /* Filter row */
    .filter-row {
        background: white;
        border-radius: 12px;
        padding: 15px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    .filter-row input,
    .filter-row select {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 500;
    }
    .filter-row input:focus,
    .filter-row select:focus {
        border-color: #10b981;
        outline: none;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    /* Table container */
    .batch-table-wrapper {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }

    .batch-table-header {
        background: #f9fafb;
        padding: 14px 24px;
        display: grid;
        grid-template-columns: 30px 1.5fr 1fr 1fr 1.2fr 1.5fr 100px;
        gap: 15px;
        align-items: center;
        border-bottom: 2px solid #e5e7eb;
        font-size: 11px;
        color: #6b7280;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Batch row */
    .batch-row {
        border-bottom: 1px solid #f3f4f6;
        transition: all 0.2s;
    }
    .batch-row:last-child { border-bottom: none; }
    .batch-row.expanded {
        background: #f0fdf4;
        border-bottom: none;
    }

    .batch-row-main {
        padding: 18px 24px;
        display: grid;
        grid-template-columns: 30px 1.5fr 1fr 1fr 1.2fr 1.5fr 100px;
        gap: 15px;
        align-items: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    .batch-row-main:hover {
        background: #f9fafb;
    }
    .batch-row.expanded .batch-row-main {
        background: #ecfdf5;
    }

    .expand-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        transition: transform 0.3s;
        font-size: 12px;
    }
    .batch-row.expanded .expand-icon {
        transform: rotate(90deg);
        color: #059669;
    }

    .cell-batch {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .bird-icon {
        width: 38px;
        height: 38px;
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .batch-meta-inline .code {
        font-weight: 800;
        font-size: 14px;
        color: #111827;
        letter-spacing: -0.3px;
        line-height: 1.2;
    }
    .batch-meta-inline .breed {
        font-size: 11px;
        color: #9ca3af;
        font-weight: 500;
        margin-top: 2px;
    }

    .cell-type .type-badge-sm {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .type-badge-sm.broiler { background: #dbeafe; color: #1e40af; }
    .type-badge-sm.layer   { background: #fef3c7; color: #92400e; }
    .type-badge-sm.sonali  { background: #fce7f3; color: #9d174d; }
    .type-badge-sm.default { background: #e5e7eb; color: #374151; }

    .cell-age .age-val {
        font-size: 15px;
        font-weight: 800;
        color: #111827;
    }
    .cell-age .age-sub {
        font-size: 11px;
        color: #9ca3af;
        font-weight: 600;
    }

    .cell-birds .birds-main {
        font-size: 15px;
        font-weight: 800;
        color: #059669;
    }
    .cell-birds .birds-sub {
        font-size: 11px;
        color: #9ca3af;
        font-weight: 600;
    }

    /* Health bar in row */
    .health-mini {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .health-mini .health-lbl {
        font-size: 11px;
        font-weight: 800;
        display: flex;
        justify-content: space-between;
    }
    .health-mini .health-lbl .pct-val { color: #059669; }
    .health-mini .health-lbl .pct-val.warn { color: #f59e0b; }
    .health-mini .health-lbl .pct-val.danger { color: #dc2626; }
    .health-mini .bar {
        height: 6px;
        background: #f0fdf4;
        border-radius: 10px;
        overflow: hidden;
    }
    .health-mini .bar .fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #14b8a6);
        border-radius: 10px;
    }
    .health-mini .bar .fill.warn   { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .health-mini .bar .fill.danger { background: linear-gradient(90deg, #ef4444, #f87171); }

    .status-pill-sm {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }
    .status-pill-sm.active    { background: #d1fae5; color: #065f46; }
    .status-pill-sm.closed    { background: #e5e7eb; color: #374151; }
    .status-pill-sm.planned   { background: #fef3c7; color: #92400e; }
    .status-pill-sm.cancelled { background: #fee2e2; color: #991b1b; }

    .actions-cell {
        display: flex;
        gap: 4px;
        justify-content: flex-end;
    }
    .actions-cell .icon-btn {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 12px;
    }
    .icon-btn.view { background: #ecfdf5; color: #059669; }
    .icon-btn.view:hover { background: #059669; color: white; }
    .icon-btn.edit { background: #eff6ff; color: #2563eb; }
    .icon-btn.edit:hover { background: #2563eb; color: white; }
    .icon-btn.del  { background: #fee2e2; color: #dc2626; }
    .icon-btn.del:hover  { background: #dc2626; color: white; }

    /* Expanded detail panel */
    .batch-detail-panel {
        padding: 0 24px 20px 24px;
        background: #ecfdf5;
        display: none;
        animation: slideDown 0.3s ease;
    }
    .batch-row.expanded .batch-detail-panel {
        display: block;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .detail-inner {
        background: white;
        border-radius: 12px;
        padding: 20px;
        border-left: 4px solid #10b981;
    }
    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0fdf4;
    }
    .detail-header .d-title {
        font-weight: 800;
        font-size: 16px;
        color: #065f46;
    }
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 15px;
    }
    .detail-stat {
        background: #f9fafb;
        padding: 14px;
        border-radius: 10px;
        border: 1px solid #f3f4f6;
    }
    .detail-stat .lbl {
        font-size: 10px;
        color: #9ca3af;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
        margin-bottom: 5px;
    }
    .detail-stat .val {
        font-size: 18px;
        font-weight: 800;
        color: #111827;
    }
    .detail-stat .val.green { color: #059669; }
    .detail-stat .val.red   { color: #dc2626; }
    .detail-stat .val.amber { color: #f59e0b; }

    .detail-actions {
        display: flex;
        gap: 8px;
        padding-top: 15px;
        border-top: 1px solid #f0fdf4;
    }
    .detail-actions .d-btn {
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .d-btn-primary   { background: #10b981; color: white; }
    .d-btn-primary:hover   { background: #059669; color: white; }
    .d-btn-secondary { background: #eff6ff; color: #2563eb; }
    .d-btn-secondary:hover { background: #2563eb; color: white; }
    .d-btn-danger    { background: #fee2e2; color: #dc2626; }
    .d-btn-danger:hover    { background: #dc2626; color: white; }

    /* Empty state */
    .empty-state-poultry {
        text-align: center;
        padding: 80px 30px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.06);
    }
    .empty-state-poultry .emoji {
        font-size: 90px;
        opacity: 0.4;
        margin-bottom: 20px;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .batch-table-header, .batch-row-main {
            grid-template-columns: 30px 1.5fr 1fr 1fr 1.2fr 80px;
        }
        .batch-table-header > *:nth-child(6),
        .batch-row-main > *:nth-child(6) {
            display: none;
        }
    }
    @media (max-width: 768px) {
        .batch-table-header, .batch-row-main {
            grid-template-columns: 1fr;
            gap: 8px;
        }
        .batch-table-header { display: none; }
        .detail-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

{{-- HEADER --}}
<div class="poultry-header">
    <div class="title">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>🐔 Poultry Batches</h1>
                <div class="subtitle">Track and manage all your flocks in one place</div>
            </div>
            <div class="col-md-4 text-right">
                <a href="{{ route('poultry-batches.create') }}" class="new-btn-header">
                    <i class="fas fa-plus"></i> New Batch
                </a>
            </div>
        </div>
        <div class="header-stats">
            @php
                $activeCount = $batches->where('status', 'active')->count();
                $closedCount = $batches->where('status', 'closed')->count();
                $totalBirds  = $batches->sum('opening_birds');
            @endphp
            <div class="header-stat">
                <span class="num">{{ $activeCount }}</span>
                <span class="lbl">🟢 Active</span>
            </div>
            <div class="header-stat">
                <span class="num">{{ $closedCount }}</span>
                <span class="lbl">⚪ Closed</span>
            </div>
            <div class="header-stat">
                <span class="num">{{ number_format($totalBirds) }}</span>
                <span class="lbl">🐦 Total Birds</span>
            </div>
            <div class="header-stat">
                <span class="num">{{ $batches->count() }}</span>
                <span class="lbl">📊 All Batches</span>
            </div>
        </div>
    </div>
</div>

{{-- FILTER ROW --}}
<form method="GET" action="{{ route('poultry-batches.index') }}" class="filter-row">
    <input type="text" name="search" placeholder="🔍 Search batch code, breed..." value="{{ request('search') }}" style="flex: 1; min-width: 200px;">
    
    <select name="status" onchange="this.form.submit()">
        <option value="">All Status</option>
        <option value="active"    {{ request('status') == 'active' ? 'selected' : '' }}>🟢 Active</option>
        <option value="planned"   {{ request('status') == 'planned' ? 'selected' : '' }}>🟡 Planned</option>
        <option value="closed"    {{ request('status') == 'closed' ? 'selected' : '' }}>⚪ Closed</option>
        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>🔴 Cancelled</option>
    </select>
    
    <select name="bird_type" onchange="this.form.submit()">
        <option value="">All Types</option>
        <option value="Broiler" {{ request('bird_type') == 'Broiler' ? 'selected' : '' }}>🐔 Broiler</option>
        <option value="Layer"   {{ request('bird_type') == 'Layer' ? 'selected' : '' }}>🥚 Layer</option>
        <option value="Sonali"  {{ request('bird_type') == 'Sonali' ? 'selected' : '' }}>🐓 Sonali</option>
        <option value="Hash"     {{ request('bird_type') == 'Hash' ? 'selected' : '' }}>🦆 Hash</option>
        <option value="Kobutor"  {{ request('bird_type') == 'Kobutor' ? 'selected' : '' }}>🕊️ Kobutor</option>
        <option value="Quail"    {{ request('bird_type') == 'Quail' ? 'selected' : '' }}>🐦 Quail</option>
    </select>
    
    <button type="submit" style="background: #10b981; color: white; border: none; padding: 8px 18px; border-radius: 8px; font-weight: 700; font-size: 13px; cursor: pointer;">
        <i class="fas fa-filter"></i> Apply
    </button>
    
    @if(request()->anyFilled(['search', 'status', 'bird_type']))
        <a href="{{ route('poultry-batches.index') }}" style="padding: 8px 14px; color: #6b7280; text-decoration: none; font-size: 13px; font-weight: 600;">
            <i class="fas fa-times"></i> Clear
        </a>
    @endif
</form>

{{-- TABLE --}}
@if($batches->isEmpty())
    <div class="empty-state-poultry">
        <div class="emoji">🐔</div>
        <h3 style="font-weight: 800; color: #065f46;">No Poultry Batches Yet</h3>
        <p style="color: #6b7280;">Start by creating your first batch to track your flock</p>
        <a href="{{ route('poultry-batches.create') }}" class="btn mt-3" style="background: #10b981; color: white; font-weight: 800; padding: 12px 30px; border-radius: 10px;">
            <i class="fas fa-plus"></i> Create First Batch
        </a>
    </div>
@else
    <div class="batch-table-wrapper">
        {{-- Table header --}}
        <div class="batch-table-header">
            <div></div>
            <div>Batch</div>
            <div>Type</div>
            <div>Age</div>
            <div>Birds</div>
            <div>Health</div>
            <div class="text-right">Actions</div>
        </div>

        @foreach($batches as $index => $batch)
            @php
                $placementDate = \Carbon\Carbon::parse($batch->placement_date);
                $ageInDays = $placementDate->diffInDays(now());
                $ageInWeeks = floor($ageInDays / 7);

                $totalMortality = $batch->dailyActivities->sum('mortality') ?? 0;
                $totalCulling   = $batch->dailyActivities->sum('culling') ?? 0;
                $totalIn  = $batch->dailyActivities->sum('transfer_in') ?? 0;
                $totalOut = $batch->dailyActivities->sum('transfer_out') ?? 0;

                $currentBirds = max(0, $batch->opening_birds - $totalMortality - $totalCulling + $totalIn - $totalOut);
                $alivePercent = $batch->opening_birds > 0 ? ($currentBirds / $batch->opening_birds) * 100 : 0;
                $mortPercent  = $batch->opening_birds > 0 ? ($totalMortality / $batch->opening_birds) * 100 : 0;

                if ($alivePercent >= 90) { $pctClass = ''; }
                elseif ($alivePercent >= 75) { $pctClass = 'warn'; }
                else { $pctClass = 'danger'; }

                if ($mortPercent < 5) { $mortColor = 'green'; $mortIcon = '🟢'; }
                elseif ($mortPercent < 10) { $mortColor = 'amber'; $mortIcon = '🟡'; }
                else { $mortColor = 'red'; $mortIcon = '🔴'; }

                $typeIcon = match($batch->bird_type) {
                    'Broiler' => '🐔', 'Layer' => '🥚', 'Sonali' => '🐓', default => '🐦',
                };
                $typeClass = strtolower($batch->bird_type) ?: 'default';
                $statusLower = strtolower($batch->status ?? 'active');
            @endphp

            <div class="batch-row" data-batch-id="{{ $batch->id }}">
                {{-- Main row --}}
                <div class="batch-row-main" onclick="toggleRow(this)">
                    <div class="expand-icon">
                        <i class="fas fa-chevron-right"></i>
                    </div>

                    <div class="cell-batch">
                        <div class="bird-icon">{{ $typeIcon }}</div>
                        <div class="batch-meta-inline">
                            <div class="code">{{ $batch->batch_code }}</div>
                            <div class="breed">{{ $batch->breed ?? 'No breed' }}</div>
                        </div>
                    </div>

                    <div class="cell-type">
                        <span class="type-badge-sm {{ $typeClass }}">{{ $batch->bird_type }}</span>
                    </div>

                    <div class="cell-age">
                        <div class="age-val">{{ $ageInDays }}d</div>
                        <div class="age-sub">{{ $ageInWeeks }} weeks</div>
                    </div>

                    <div class="cell-birds">
                        <div class="birds-main">{{ number_format($currentBirds) }}</div>
                        <div class="birds-sub">of {{ number_format($batch->opening_birds) }}</div>
                    </div>

                    <div class="health-mini">
                        <div class="health-lbl">
                            <span>Alive</span>
                            <span class="pct-val {{ $pctClass }}">{{ number_format($alivePercent, 1) }}%</span>
                        </div>
                        <div class="bar">
                            <div class="fill {{ $pctClass }}" style="width: {{ $alivePercent }}%;"></div>
                        </div>
                    </div>

                    <div class="actions-cell" onclick="event.stopPropagation();">
                        <a href="{{ route('poultry-batches.edit', $batch) }}" class="icon-btn edit" title="Edit">
                            <i class="fas fa-pen"></i>
                        </a>
                        <form action="{{ route('poultry-batches.destroy', $batch) }}" method="POST" onsubmit="return confirm('Delete this batch?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-btn del" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Expanded detail --}}
                <div class="batch-detail-panel">
                    <div class="detail-inner">
                        <div class="detail-header">
                            <div class="d-title">
                                {{ $typeIcon }} {{ $batch->batch_code }} — {{ $batch->bird_type }} Details
                            </div>
                            <span class="status-pill-sm {{ $statusLower }}">
                                {{ ucfirst($batch->status ?? 'Active') }}
                            </span>
                        </div>

                        <div class="detail-grid">
                            <div class="detail-stat">
                                <div class="lbl">Placement</div>
                                <div class="val">{{ $placementDate->format('d M, Y') }}</div>
                            </div>
                            <div class="detail-stat">
                                <div class="lbl">Age</div>
                                <div class="val green">{{ $ageInDays }} days ({{ $ageInWeeks }}w)</div>
                            </div>
                            <div class="detail-stat">
                                <div class="lbl">Mortality</div>
                                <div class="val {{ $mortColor }}">{{ $mortIcon }} {{ number_format($mortPercent, 1) }}% ({{ number_format($totalMortality) }})</div>
                            </div>
                            <div class="detail-stat">
                                <div class="lbl">Opening Birds</div>
                                <div class="val">{{ number_format($batch->opening_birds) }}</div>
                            </div>
                            <div class="detail-stat">
                                <div class="lbl">Current Birds</div>
                                <div class="val green">{{ number_format($currentBirds) }}</div>
                            </div>
                            <div class="detail-stat">
                                <div class="lbl">Alive Rate</div>
                                <div class="val green">{{ number_format($alivePercent, 1) }}%</div>
                            </div>
                        </div>

                        <div class="detail-actions">
                            <a href="{{ route('poultry-batches.daily.index', $batch) }}" class="d-btn d-btn-primary">
                                <i class="fas fa-calendar-day"></i> Daily Activities
                            </a>
                            <a href="{{ route('poultry-batches.edit', $batch) }}" class="d-btn d-btn-secondary">
                                <i class="fas fa-pen"></i> Edit Batch
                            </a>
                            @if($batch->notes)
                                <span style="color: #6b7280; font-size: 12px; margin-left: auto;">
                                    📝 {{ \Illuminate\Support\Str::limit($batch->notes, 60) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $batches->withQueryString()->links() }}
    </div>
@endif

@endsection

@push('scripts')
<script>
    function toggleRow(el) {
        const row = el.closest('.batch-row');
        row.classList.toggle('expanded');
    }
</script>
@endpush