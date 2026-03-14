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

.inventory-edit-wrap {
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
    font-family: 'Syne', sans-serif;
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.5px;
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
    background: var(--ink);
    color: #fff;
    text-decoration: none;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    transition: background 0.15s, transform 0.1s;
}

.back-btn:hover {
    background: var(--ink-soft);
    transform: translateY(-1px);
    color: #fff;
    text-decoration: none;
}

.back-btn svg { width: 14px; height: 14px; }

/* ── Page Body ── */
.page-body {
    padding: 32px 36px 48px;
}

/* ── Form Card ── */
.form-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
    max-width: 600px;
    margin: 0 auto;
}

.form-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--surface-2);
}

.form-card-title {
    font-family: 'Syne', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--ink);
}

.form-id {
    font-size: 12px;
    color: var(--text-muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    padding: 3px 9px;
    border-radius: 20px;
    font-family: 'Syne', sans-serif;
    font-weight: 600;
}

/* ── Form Body ── */
.form-body {
    padding: 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group.full { grid-column: 1 / -1; }

.form-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--text-muted);
}

.form-control {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 9px 12px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    width: 100%;
    transition: border-color 0.15s, box-shadow 0.15s;
    outline: none;
}

.form-control:focus {
    border-color: var(--accent-3);
    box-shadow: 0 0 0 3px rgba(43, 78, 207, 0.1);
    background: #fff;
}

.form-control.error {
    border-color: #ef4444;
    background: #fef2f2;
}

select.form-control { cursor: pointer; }

.form-error {
    font-size: 11px;
    color: #ef4444;
    margin-top: 2px;
}

/* ── Fuel Type Badge Preview ── */
.fuel-preview {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 8px;
}

.fuel-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
    white-space: nowrap;
}

.fuel-badge.regular  { background: #e8eeff; color: var(--accent-3); }
.fuel-badge.premium  { background: #f3e8ff; color: #7c3aed; }
.fuel-badge.diesel   { background: var(--surface-2); color: var(--text-secondary); }
.fuel-badge.bio      { background: #e8f5ef; color: var(--accent-2); }

.fuel-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}

.fuel-badge.regular::before  { background: var(--accent-3); }
.fuel-badge.premium::before  { background: #7c3aed; }
.fuel-badge.diesel::before   { background: var(--text-muted); }
.fuel-badge.bio::before      { background: var(--accent-2); }

/* ── Form Footer ── */
.form-footer {
    padding: 16px 24px 22px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid var(--surface-2);
}

.btn-cancel {
    background: none;
    border: 1px solid var(--border);
    color: var(--text-secondary);
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 8px 18px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-cancel:hover { 
    background: var(--surface-2); 
    color: var(--text-secondary);
    text-decoration: none;
}

.btn-update {
    background: var(--accent-3);
    border: none;
    color: #fff;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s, transform 0.1s;
}

.btn-update:hover { 
    background: #1f3aa3; 
    transform: translateY(-1px); 
}

.btn-update svg { width: 14px; height: 14px; }

/* ── Alert ── */
.alert {
    background: var(--accent-2);
    color: white;
    padding: 14px 20px;
    border-radius: 12px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

.alert.error {
    background: #ef4444;
}

.alert svg { width: 20px; height: 20px; }

/* ── Status Bar ── */
.status-bar {
    margin-top: 20px;
    padding: 12px 24px;
    background: var(--surface-2);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    color: var(--text-secondary);
}

.status-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
}

.status-dot.green { background: #10b981; }
.status-dot.yellow { background: #f59e0b; }
.status-dot.red { background: #ef4444; }

/* Responsive */
@media (max-width: 1100px) {
    .inventory-edit-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
}

@media (max-width: 640px) {
    .form-body { grid-template-columns: 1fr; }
    .form-group.full { grid-column: 1; }
}
</style>

<div class="inventory-edit-wrap">
    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">Edit Fuel Inventory</div>
            <div class="topbar-sub">Update fuel type information</div>
        </div>
        <a href="{{ route('inventory.index') }}" class="back-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Inventory
        </a>
    </div>

    <div class="page-body">
        {{-- ── Alerts ── --}}
        @if(session('error'))
        <div class="alert error">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @if(session('status'))
        <div class="alert">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        {{-- Validation Errors --}}
        @if($errors->any())
        <div class="alert error">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
            <ul style="list-style: disc; margin-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- Edit Form --}}
        <div class="form-card">
            <div class="form-card-header">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="form-card-title">Edit Fuel</div>
                    <span class="form-id">#{{ $inventory->id }}</span>
                </div>
            </div>

            <form action="{{ route('inventory.update', $inventory->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-body">
                    {{-- Fuel Type --}}
                    <div class="form-group full">
                        <label class="form-label" for="fuel_type">Fuel Type</label>
                        <select name="fuel_type" id="fuel_type" class="form-control @error('fuel_type') error @enderror" required>
                            <option value="Premium Gasoline" {{ old('fuel_type', $inventory->fuel_type) == 'Premium Gasoline' ? 'selected' : '' }}>Premium Gasoline</option>
                            <option value="Regular Gasoline" {{ old('fuel_type', $inventory->fuel_type) == 'Regular Gasoline' ? 'selected' : '' }}>Regular Gasoline</option>
                            <option value="Diesel" {{ old('fuel_type', $inventory->fuel_type) == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="Bio-Diesel" {{ old('fuel_type', $inventory->fuel_type) == 'Bio-Diesel' ? 'selected' : '' }}>Bio-Diesel</option>
                        </select>
                        @error('fuel_type')
                            <span class="form-error">{{ $message }}</span>
                        @enderror

                        {{-- Fuel Type Preview --}}
                        <div class="fuel-preview">
                            <span class="fuel-badge {{ 
                                str_contains(old('fuel_type', $inventory->fuel_type), 'Premium') ? 'premium' : 
                                (str_contains(old('fuel_type', $inventory->fuel_type), 'Regular') ? 'regular' : 
                                (str_contains(old('fuel_type', $inventory->fuel_type), 'Diesel') ? 'diesel' : 'bio')) 
                            }}">
                                {{ old('fuel_type', $inventory->fuel_type) }}
                            </span>
                            <span style="font-size:11px;color:var(--text-muted);">current selection</span>
                        </div>
                    </div>

                    {{-- Tank Level --}}
                    <div class="form-group">
                        <label class="form-label" for="tank_level">Current Level (L)</label>
                        <input type="number" name="tank_level" id="tank_level" 
                               value="{{ old('tank_level', $inventory->tank_level) }}"
                               step="0.01" min="0" 
                               class="form-control @error('tank_level') error @enderror" 
                               required placeholder="0.00">
                        @error('tank_level')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Min Stock --}}
                    <div class="form-group">
                        <label class="form-label" for="min_stock">Min Stock (L)</label>
                        <input type="number" name="min_stock" id="min_stock" 
                               value="{{ old('min_stock', $inventory->min_stock) }}"
                               step="0.01" min="0" 
                               class="form-control @error('min_stock') error @enderror" 
                               required placeholder="0.00">
                        @error('min_stock')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Max Stock --}}
                    <div class="form-group">
                        <label class="form-label" for="max_stock">Max Stock (L)</label>
                        <input type="number" name="max_stock" id="max_stock" 
                               value="{{ old('max_stock', $inventory->max_stock) }}"
                               step="0.01" min="0" 
                               class="form-control @error('max_stock') error @enderror" 
                               required placeholder="0.00">
                        @error('max_stock')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Price per Liter --}}
                    <div class="form-group full">
                        <label class="form-label" for="price_per_liter">Price per Liter (₱)</label>
                        <input type="number" name="price_per_liter" id="price_per_liter" 
                               value="{{ old('price_per_liter', $inventory->price_per_liter) }}"
                               step="0.01" min="0" 
                               class="form-control @error('price_per_liter') error @enderror" 
                               placeholder="0.00">
                        @error('price_per_liter')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Status Bar --}}
                <div class="status-bar">
                    <div class="status-item">
                        <span>Current Status:</span>
                        @php
                            $level = old('tank_level', $inventory->tank_level);
                            $min = old('min_stock', $inventory->min_stock);
                            $max = old('max_stock', $inventory->max_stock);
                            
                            if($level <= $min) {
                                $statusClass = 'red';
                                $statusText = 'Low Stock';
                            } elseif($level >= $max) {
                                $statusClass = 'yellow';
                                $statusText = 'Overstock';
                            } else {
                                $statusClass = 'green';
                                $statusText = 'Normal';
                            }
                        @endphp
                        <span class="status-dot {{ $statusClass }}"></span>
                        <span style="font-weight:600;">{{ $statusText }}</span>
                    </div>
                    <div class="status-item">
                        <span>Fill Level:</span>
                        <span style="font-weight:600;">{{ number_format(($level / max($max, 1)) * 100, 1) }}%</span>
                    </div>
                </div>

                <div class="form-footer">
                    <a href="{{ route('inventory.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-update">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Inventory
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Live preview for fuel type badge
document.getElementById('fuel_type').addEventListener('change', function() {
    const badge = document.querySelector('.fuel-badge');
    const value = this.value;
    
    let className = 'fuel-badge ';
    if (value.includes('Premium')) {
        className += 'premium';
    } else if (value.includes('Regular')) {
        className += 'regular';
    } else if (value.includes('Diesel')) {
        className += 'diesel';
    } else {
        className += 'bio';
    }
    
    badge.className = className;
    badge.textContent = value;
});

// Live status preview
function updateStatusPreview() {
    const level = parseFloat(document.getElementById('tank_level').value) || 0;
    const min = parseFloat(document.getElementById('min_stock').value) || 0;
    const max = parseFloat(document.getElementById('max_stock').value) || 1;
    
    const statusDot = document.querySelector('.status-dot');
    const statusText = document.querySelector('.status-item:nth-child(1) span:last-child');
    const fillText = document.querySelector('.status-item:nth-child(2) span:last-child');
    
    let statusClass, status;
    if (level <= min) {
        statusClass = 'red';
        status = 'Low Stock';
    } else if (level >= max) {
        statusClass = 'yellow';
        status = 'Overstock';
    } else {
        statusClass = 'green';
        status = 'Normal';
    }
    
    statusDot.className = 'status-dot ' + statusClass;
    statusText.textContent = status;
    fillText.textContent = ((level / max) * 100).toFixed(1) + '%';
}

document.getElementById('tank_level').addEventListener('input', updateStatusPreview);
document.getElementById('min_stock').addEventListener('input', updateStatusPreview);
document.getElementById('max_stock').addEventListener('input', updateStatusPreview);
</script>
@endsection