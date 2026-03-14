@extends('layout')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">

<style>
:root {
    --ink: #0a0a0f;
    --ink-soft: #1c1c2e;
    --surface: #f5f4f0;
    --surface-2: #eceae4;
    --border: #d8d5cc;
    --accent: #d4500a;
    --accent-2: #1a6b4a;
    --accent-3: #2b4ecf;
    --gold: #c9952a;
    --text-muted: #7a7870;
    --text-secondary: #4a4840;
}

* { box-sizing: border-box; }

body {
    background-color: var(--surface);
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
}

.show-wrap {
    margin-left: 240px;
    min-height: 100vh;
}

/* ── Top Bar ── */
.topbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 36px;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 50;
}

.topbar-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--ink);
}

.topbar-sub {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 2px;
}

.back-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    background: none;
    border: 1px solid var(--border);
    color: var(--text-secondary);
    text-decoration: none;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    transition: all 0.15s;
}

.back-btn:hover {
    background: var(--surface-2);
    border-color: var(--ink);
    color: var(--ink);
    text-decoration: none;
}

.back-btn svg { width: 14px; height: 14px; }

/* ── Page Body ── */
.page-body {
    padding: 32px 36px 48px;
    max-width: 820px;
    margin: 0 auto;
}

/* ── Detail Card ── */
.detail-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}

.detail-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 28px 18px;
    border-bottom: 1px solid var(--surface-2);
}

.detail-card-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 17px;
    font-weight: 600;
    color: var(--ink);
}

.detail-card-id {
    font-size: 12px;
    color: var(--text-muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    padding: 3px 10px;
    border-radius: 20px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 600;
}

/* ── Section ── */
.detail-section {
    padding: 24px 28px;
    border-bottom: 1px solid var(--surface-2);
}

.detail-section:last-of-type { border-bottom: none; }

.section-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--surface-2);
}

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.detail-item { }

.detail-item-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 6px;
}

.detail-item-value {
    font-size: 15px;
    font-weight: 600;
    color: var(--ink);
}

.detail-item-value .unit {
    font-size: 12px;
    font-weight: 400;
    color: var(--text-muted);
    margin-left: 2px;
}

/* Fuel type badge */
.fuel-badge-lg {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 20px;
    white-space: nowrap;
}

.fuel-badge-lg.regular  { background: #e8eeff; color: var(--accent-3); }
.fuel-badge-lg.premium  { background: #f3e8ff; color: #7c3aed; }
.fuel-badge-lg.diesel   { background: var(--surface-2); color: var(--text-secondary); }
.fuel-badge-lg.bio      { background: #e8f5ef; color: var(--accent-2); }

.fuel-badge-lg::before {
    content: '';
    width: 7px; height: 7px;
    border-radius: 50%;
    display: inline-block;
}

.fuel-badge-lg.regular::before  { background: var(--accent-3); }
.fuel-badge-lg.premium::before  { background: #7c3aed; }
.fuel-badge-lg.diesel::before   { background: var(--text-muted); }
.fuel-badge-lg.bio::before      { background: var(--accent-2); }

/* Status badge */
.status-badge-lg {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 20px;
    white-space: nowrap;
}

.status-badge-lg::before {
    content: '';
    width: 7px; height: 7px;
    border-radius: 50%;
    display: inline-block;
}

.status-badge-lg.normal  { background: #e8f5ef; color: var(--accent-2); }
.status-badge-lg.normal::before  { background: var(--accent-2); }
.status-badge-lg.low     { background: #fff0ea; color: var(--accent); }
.status-badge-lg.low::before     { background: var(--accent); }
.status-badge-lg.over    { background: #fef3cc; color: #b45309; }
.status-badge-lg.over::before    { background: #f59e0b; }

/* Tank visual */
.tank-visual {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 20px;
    margin-top: 6px;
}

.tank-bar-track {
    width: 100%;
    height: 14px;
    background: var(--surface-2);
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 12px;
}

.tank-bar-fill {
    height: 100%;
    border-radius: 8px;
    transition: width 0.6s ease;
}

.tank-bar-fill.normal { background: var(--accent-2); }
.tank-bar-fill.low    { background: var(--accent); }
.tank-bar-fill.high   { background: var(--gold); }

.tank-labels {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--text-muted);
}

.tank-labels strong {
    color: var(--ink);
    font-size: 12px;
}

/* Footer */
.detail-footer {
    padding: 18px 28px 24px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid var(--surface-2);
}

.footer-btn {
    background: none;
    border: 1px solid var(--border);
    color: var(--text-secondary);
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 9px 20px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.footer-btn:hover { background: var(--surface-2); color: var(--ink); text-decoration: none; }
.footer-btn svg { width: 14px; height: 14px; }

.footer-btn.primary {
    background: var(--ink);
    border-color: var(--ink);
    color: #fff;
}

.footer-btn.primary:hover { background: var(--ink-soft); color: #fff; }

/* Responsive */
@media (max-width: 1100px) {
    .show-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
}

@media (max-width: 640px) {
    .topbar-title { font-size: 18px; }
    .detail-grid { grid-template-columns: 1fr; }
    .detail-section { padding: 20px 18px; }
    .detail-card-header { padding: 18px; }
    .detail-footer { padding: 14px 18px 20px; }
}
</style>

<div class="show-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">Inventory Details</div>
            <div class="topbar-sub">Viewing fuel inventory item #{{ $inventory->id }}</div>
        </div>
        <a href="{{ route('inventory.index') }}" class="back-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Inventory
        </a>
    </div>

    <div class="page-body">
        <div class="detail-card">
            <div class="detail-card-header">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="detail-card-title">Fuel Inventory</div>
                    <span class="detail-card-id">#{{ $inventory->id }}</span>
                </div>
                @if(isset($inventory->updated_at))
                <span style="font-size:11px;color:var(--text-muted);">
                    Updated {{ \Carbon\Carbon::parse($inventory->updated_at)->diffForHumans() }}
                </span>
                @endif
            </div>

            {{-- ── Fuel Info ── --}}
            <div class="detail-section">
                <div class="section-label">Fuel Information</div>
                @php
                    $fuelClass = match(strtolower($inventory->fuel_type)) {
                        'regular gasoline' => 'regular',
                        'premium gasoline' => 'premium',
                        'diesel'           => 'diesel',
                        'bio-diesel'       => 'bio',
                        default            => 'regular',
                    };
                @endphp
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-item-label">Fuel Type</div>
                        <span class="fuel-badge-lg {{ $fuelClass }}">{{ $inventory->fuel_type }}</span>
                    </div>

                    <div class="detail-item">
                        <div class="detail-item-label">Price Per Liter</div>
                        <div class="detail-item-value">
                            @if($inventory->price_per_liter)
                                ₱{{ number_format($inventory->price_per_liter, 2) }}
                            @else
                                <span style="color:var(--text-muted);font-weight:400;font-style:italic;">Not set</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Stock Levels ── --}}
            <div class="detail-section">
                <div class="section-label">Stock Levels</div>

                @php
                    $percentage = $inventory->max_stock > 0
                        ? min(100, ($inventory->tank_level / $inventory->max_stock) * 100)
                        : 0;
                    if ($inventory->tank_level <= $inventory->min_stock) {
                        $statusClass = 'low';
                        $statusText  = 'Low Stock';
                        $fillClass   = 'low';
                    } elseif ($inventory->tank_level >= $inventory->max_stock) {
                        $statusClass = 'over';
                        $statusText  = 'Overstock';
                        $fillClass   = 'high';
                    } else {
                        $statusClass = 'normal';
                        $statusText  = 'Normal';
                        $fillClass   = 'normal';
                    }
                @endphp

                <div class="detail-grid" style="margin-bottom: 20px;">
                    <div class="detail-item">
                        <div class="detail-item-label">Current Tank Level</div>
                        <div class="detail-item-value">
                            {{ number_format($inventory->tank_level) }} <span class="unit">L</span>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-item-label">Status</div>
                        <span class="status-badge-lg {{ $statusClass }}">{{ $statusText }}</span>
                    </div>

                    <div class="detail-item">
                        <div class="detail-item-label">Minimum Stock</div>
                        <div class="detail-item-value">
                            {{ number_format($inventory->min_stock) }} <span class="unit">L</span>
                        </div>
                    </div>

                    <div class="detail-item">
                        <div class="detail-item-label">Maximum Stock</div>
                        <div class="detail-item-value">
                            {{ number_format($inventory->max_stock) }} <span class="unit">L</span>
                        </div>
                    </div>
                </div>

                {{-- Tank visual --}}
                <div class="tank-visual">
                    <div class="tank-bar-track">
                        <div class="tank-bar-fill {{ $fillClass }}" style="width: {{ number_format($percentage, 0) }}%"></div>
                    </div>
                    <div class="tank-labels">
                        <span>0 L</span>
                        <strong>{{ number_format($percentage, 1) }}% filled</strong>
                        <span>{{ number_format($inventory->max_stock) }} L</span>
                    </div>
                </div>
            </div>

            {{-- ── Timestamps ── --}}
            <div class="detail-section">
                <div class="section-label">Record Info</div>
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-item-label">Created At</div>
                        <div class="detail-item-value" style="font-size:13px;">
                            {{ isset($inventory->created_at) ? \Carbon\Carbon::parse($inventory->created_at)->format('M d, Y \a\t g:i A') : '—' }}
                        </div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-item-label">Last Updated</div>
                        <div class="detail-item-value" style="font-size:13px;">
                            {{ isset($inventory->updated_at) ? \Carbon\Carbon::parse($inventory->updated_at)->format('M d, Y \a\t g:i A') : '—' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="detail-footer">
                <a href="{{ route('inventory.index') }}" class="footer-btn">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back
                </a>
                <a href="{{ route('inventory.edit', $inventory->id) }}" class="footer-btn primary">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Item
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
