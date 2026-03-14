@extends('layout')

@section('page-title', 'Edit Supplier')
@section('page-description', 'Edit supplier information')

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

.edit-wrap {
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

/* ── Validation Errors ── */
.validation-errors {
    background: #fff0ea;
    border: 1px solid #fca5a5;
    border-radius: 12px;
    padding: 16px 20px;
    margin-bottom: 24px;
}

.validation-errors-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--accent);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.validation-errors-title svg { width: 16px; height: 16px; }

.validation-errors ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.validation-errors li {
    font-size: 12px;
    color: var(--accent);
    padding: 2px 0;
    padding-left: 18px;
    position: relative;
}

.validation-errors li::before {
    content: '';
    width: 4px; height: 4px;
    border-radius: 50%;
    background: var(--accent);
    position: absolute;
    left: 4px;
    top: 8px;
}

/* ── Form Card ── */
.form-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.04);
}

.form-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 28px 18px;
    border-bottom: 1px solid var(--surface-2);
}

.form-card-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 17px;
    font-weight: 600;
    color: var(--ink);
}

.form-card-id {
    font-size: 12px;
    color: var(--text-muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    padding: 3px 10px;
    border-radius: 20px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 600;
}

/* ── Section Dividers ── */
.form-section {
    padding: 24px 28px;
    border-bottom: 1px solid var(--surface-2);
}

.form-section:last-of-type {
    border-bottom: none;
}

.section-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 16px;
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

.form-grid {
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

.form-label .optional {
    color: var(--border);
    font-weight: 400;
    text-transform: none;
    letter-spacing: 0;
    font-size: 10.5px;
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

select.form-control { cursor: pointer; }

textarea.form-control { resize: vertical; min-height: 80px; }

input[type=number].form-control::-webkit-outer-spin-button,
input[type=number].form-control::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number].form-control { -moz-appearance: textfield; }

/* ── Checkbox Row ── */
.checkbox-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.fuel-checkbox {
    display: none;
}

.fuel-checkbox-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 500;
    padding: 7px 14px;
    border-radius: 20px;
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.15s;
    user-select: none;
}

.fuel-checkbox-label:hover {
    border-color: var(--accent-3);
    color: var(--accent-3);
}

.fuel-checkbox-label .dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--border);
    transition: background 0.15s;
}

.fuel-checkbox:checked + .fuel-checkbox-label {
    background: #e8eeff;
    border-color: var(--accent-3);
    color: var(--accent-3);
    font-weight: 600;
}

.fuel-checkbox:checked + .fuel-checkbox-label .dot {
    background: var(--accent-3);
}

/* ── Status Pills ── */
.status-row {
    display: flex;
    gap: 10px;
}

.status-radio { display: none; }

.status-radio-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 500;
    padding: 7px 16px;
    border-radius: 20px;
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.15s;
    user-select: none;
}

.status-radio-label:hover { border-color: var(--text-muted); }

.status-radio-label .dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--border);
    transition: background 0.15s;
}

.status-radio:checked + .status-radio-label.active-label {
    background: #e8f5ef; border-color: var(--accent-2); color: var(--accent-2); font-weight: 600;
}
.status-radio:checked + .status-radio-label.active-label .dot { background: var(--accent-2); }

.status-radio:checked + .status-radio-label.pending-label {
    background: #fef3cc; border-color: #b45309; color: #b45309; font-weight: 600;
}
.status-radio:checked + .status-radio-label.pending-label .dot { background: #f59e0b; }

.status-radio:checked + .status-radio-label.inactive-label {
    background: #fff0ea; border-color: var(--accent); color: var(--accent); font-weight: 600;
}
.status-radio:checked + .status-radio-label.inactive-label .dot { background: var(--accent); }

/* ── Performance Slider ── */
.perf-slider-wrap {
    display: flex;
    align-items: center;
    gap: 14px;
}

.perf-slider {
    flex: 1;
    -webkit-appearance: none;
    appearance: none;
    height: 5px;
    background: var(--surface-2);
    border-radius: 5px;
    outline: none;
    cursor: pointer;
}

.perf-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: var(--ink);
    border: 2px solid #fff;
    box-shadow: 0 1px 4px rgba(0,0,0,0.2);
    cursor: pointer;
    transition: transform 0.1s;
}

.perf-slider::-webkit-slider-thumb:hover { transform: scale(1.15); }

.perf-value-display {
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    min-width: 42px;
    text-align: right;
}

/* ── Footer ── */
.form-footer {
    padding: 18px 28px 24px;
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
    padding: 9px 20px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    transition: background 0.15s;
    display: inline-flex;
    align-items: center;
}

.btn-cancel:hover { background: var(--surface-2); color: var(--ink); text-decoration: none; }

.btn-save {
    background: var(--ink);
    border: none;
    color: #fff;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 9px 22px;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: background 0.15s, transform 0.1s;
}

.btn-save:hover { background: var(--ink-soft); transform: translateY(-1px); }
.btn-save svg { width: 14px; height: 14px; }

/* ── Responsive ── */
@media (max-width: 1100px) {
    .edit-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
}

@media (max-width: 640px) {
    .topbar-title { font-size: 18px; }
    .form-grid { grid-template-columns: 1fr; }
    .form-group.full { grid-column: 1; }
    .form-section { padding: 20px 18px; }
    .form-card-header { padding: 18px; }
    .form-footer { padding: 14px 18px 20px; }
}
</style>

<div class="edit-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">Edit Supplier</div>
            <div class="topbar-sub">Update supplier information and contract details</div>
        </div>
        <a href="{{ route('supplier.index') }}" class="back-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Suppliers
        </a>
    </div>

    <div class="page-body">

        {{-- ── Validation Errors ── --}}
        @if ($errors->any())
        <div class="validation-errors">
            <div class="validation-errors-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Please fix the following errors
            </div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- ── Form Card ── --}}
        <div class="form-card">
            <div class="form-card-header">
                <div style="display:flex;align-items:center;gap:10px;">
                    <div class="form-card-title">Supplier Details</div>
                    <span class="form-card-id">#{{ $supplier->id }}</span>
                </div>
                <span class="form-card-id" style="background:none;border:none;color:var(--text-muted);font-weight:400;font-size:11px;">
                    Last updated {{ $supplier->updated_at ? $supplier->updated_at->diffForHumans() : 'N/A' }}
                </span>
            </div>

            <form action="{{ route('supplier.update', $supplier) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- ── Basic Information ── --}}
                <div class="form-section">
                    <div class="section-label">Basic Information</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="name">Supplier Name</label>
                            <input type="text" name="name" id="name" class="form-control" required
                                   value="{{ old('name', $supplier->name) }}" placeholder="e.g. PetroSupply Inc.">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="contact_person">Contact Person</label>
                            <input type="text" name="contact_person" id="contact_person" class="form-control" required
                                   value="{{ old('contact_person', $supplier->contact_person) }}" placeholder="e.g. Juan dela Cruz">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required
                                   value="{{ old('email', $supplier->email) }}" placeholder="email@example.com">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" class="form-control" required
                                   value="{{ old('phone', $supplier->phone) }}" placeholder="+63 912 345 6789">
                        </div>

                        <div class="form-group full">
                            <label class="form-label" for="address">Address</label>
                            <textarea name="address" id="address" class="form-control" required
                                      placeholder="Full business address">{{ old('address', $supplier->address) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- ── Fuel Types ── --}}
                <div class="form-section">
                    <div class="section-label">Fuel Types Supplied</div>
                    @php
                        $currentFuelTypes = old('fuel_types', $supplier->fuel_types);
                        if (is_string($currentFuelTypes)) {
                            $currentFuelTypes = json_decode($currentFuelTypes, true) ?? [];
                        }
                        if (!is_array($currentFuelTypes)) {
                            $currentFuelTypes = [];
                        }
                    @endphp
                    <div class="checkbox-row">
                        <input type="checkbox" name="fuel_types[]" value="regular" id="fuel_regular"
                               class="fuel-checkbox" {{ in_array('regular', $currentFuelTypes) ? 'checked' : '' }}>
                        <label for="fuel_regular" class="fuel-checkbox-label">
                            <span class="dot"></span> Regular
                        </label>

                        <input type="checkbox" name="fuel_types[]" value="premium" id="fuel_premium"
                               class="fuel-checkbox" {{ in_array('premium', $currentFuelTypes) ? 'checked' : '' }}>
                        <label for="fuel_premium" class="fuel-checkbox-label">
                            <span class="dot"></span> Premium
                        </label>

                        <input type="checkbox" name="fuel_types[]" value="diesel" id="fuel_diesel"
                               class="fuel-checkbox" {{ in_array('diesel', $currentFuelTypes) ? 'checked' : '' }}>
                        <label for="fuel_diesel" class="fuel-checkbox-label">
                            <span class="dot"></span> Diesel
                        </label>

                        <input type="checkbox" name="fuel_types[]" value="unleaded" id="fuel_unleaded"
                               class="fuel-checkbox" {{ in_array('unleaded', $currentFuelTypes) ? 'checked' : '' }}>
                        <label for="fuel_unleaded" class="fuel-checkbox-label">
                            <span class="dot"></span> Unleaded
                        </label>
                    </div>
                </div>

                {{-- ── Contract Details ── --}}
                <div class="form-section">
                    <div class="section-label">Contract Details</div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="contract_start">Contract Start</label>
                            <input type="date" name="contract_start" id="contract_start" class="form-control" required
                                   value="{{ old('contract_start', $supplier->contract_start ? \Carbon\Carbon::parse($supplier->contract_start)->format('Y-m-d') : '') }}">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="contract_end">Contract End</label>
                            <input type="date" name="contract_end" id="contract_end" class="form-control" required
                                   value="{{ old('contract_end', $supplier->contract_end ? \Carbon\Carbon::parse($supplier->contract_end)->format('Y-m-d') : '') }}">
                        </div>

                        <div class="form-group full">
                            <label class="form-label" for="payment_terms">Payment Terms</label>
                            <input type="text" name="payment_terms" id="payment_terms" class="form-control" required
                                   value="{{ old('payment_terms', $supplier->payment_terms) }}" placeholder="e.g. Net 30, COD">
                        </div>
                    </div>
                </div>

                {{-- ── Status & Performance ── --}}
                <div class="form-section">
                    <div class="section-label">Status & Performance</div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label">Status</label>
                        <div class="status-row">
                            <input type="radio" name="status" value="active" id="status_active"
                                   class="status-radio" {{ old('status', $supplier->status) == 'active' ? 'checked' : '' }}>
                            <label for="status_active" class="status-radio-label active-label">
                                <span class="dot"></span> Active
                            </label>

                            <input type="radio" name="status" value="pending" id="status_pending"
                                   class="status-radio" {{ old('status', $supplier->status) == 'pending' ? 'checked' : '' }}>
                            <label for="status_pending" class="status-radio-label pending-label">
                                <span class="dot"></span> Pending
                            </label>

                            <input type="radio" name="status" value="inactive" id="status_inactive"
                                   class="status-radio" {{ old('status', $supplier->status) == 'inactive' ? 'checked' : '' }}>
                            <label for="status_inactive" class="status-radio-label inactive-label">
                                <span class="dot"></span> Inactive
                            </label>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 20px;">
                        <label class="form-label" for="performance_rating">Performance Rating <span class="optional">(optional)</span></label>
                        <div class="perf-slider-wrap">
                            <input type="range" name="performance_rating" id="performance_rating"
                                   class="perf-slider" min="0" max="100" step="1"
                                   value="{{ old('performance_rating', $supplier->performance_rating ?? 50) }}"
                                   oninput="document.getElementById('perfDisplay').textContent = this.value + '%'">
                            <span class="perf-value-display" id="perfDisplay">{{ old('performance_rating', $supplier->performance_rating ?? 50) }}%</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes">Notes <span class="optional">(optional)</span></label>
                        <textarea name="notes" id="notes" class="form-control"
                                  placeholder="Any additional notes about this supplier...">{{ old('notes', $supplier->notes) }}</textarea>
                    </div>
                </div>

                {{-- ── Footer ── --}}
                <div class="form-footer">
                    <a href="{{ route('supplier.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" class="btn-save">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection