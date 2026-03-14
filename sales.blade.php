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

.sales-wrap {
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
    letter-spacing: 0;
    color: var(--ink);
}

.topbar-sub {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 2px;
}

.new-sale-btn {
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

.new-sale-btn:hover {
    background: var(--ink-soft);
    transform: translateY(-1px);
    color: #fff;
    text-decoration: none;
}

.new-sale-btn svg { width: 14px; height: 14px; }

/* ── Page Body ── */
.page-body {
    padding: 32px 36px 48px;
}

/* ── Stats Row ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}

.stat-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
    position: relative;
    overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
}

.stat-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.07);
    transform: translateY(-2px);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 16px 16px 0 0;
}

.stat-card:nth-child(1)::before { background: var(--accent-2); }
.stat-card:nth-child(2)::before { background: var(--accent-3); }
.stat-card:nth-child(3)::before { background: var(--accent); }

.stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
}

.stat-icon.green { background: #e8f5ef; color: var(--accent-2); }
.stat-icon.blue  { background: #e8eeff; color: var(--accent-3); }
.stat-icon.orange{ background: #fff0ea; color: var(--accent); }
.stat-icon svg { width: 20px; height: 20px; }

.stat-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 6px;
}

.stat-value {
    font-family: 'DM Sans', sans-serif;
    font-size: 26px;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: 0;
    line-height: 1;
}

/* ── Table Card ── */
.table-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
}

.table-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--surface-2);
}

.table-card-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: var(--ink);
}

.table-count {
    font-size: 12px;
    color: var(--text-muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    padding: 4px 10px;
    border-radius: 20px;
}

/* ── Data Table ── */
.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: var(--text-muted);
    padding: 12px 20px;
    text-align: left;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}

.data-table td {
    padding: 13px 20px;
    font-size: 13px;
    color: var(--text-secondary);
    border-bottom: 1px solid var(--surface-2);
    vertical-align: middle;
}

.data-table tbody tr:last-child td { border-bottom: none; }

.data-table tbody tr {
    transition: background 0.1s;
}

.data-table tbody tr:hover td {
    background: #fafaf8;
}

/* ID cell */
.id-cell {
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 600;
    color: var(--text-muted);
}

/* Fuel type badge */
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
.fuel-badge.other    { background: #e8f5ef; color: var(--accent-2); }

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
.fuel-badge.other::before    { background: var(--accent-2); }

/* Quantity */
.qty-cell {
    font-weight: 500;
    color: var(--ink);
}

.qty-unit {
    font-size: 11px;
    color: var(--text-muted);
    margin-left: 2px;
}

/* Amount */
.amount-cell {
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    letter-spacing: 0;
}

/* Customer */
.customer-cell {
    color: var(--text-secondary);
}

.customer-none {
    color: var(--border);
    font-style: italic;
    font-size: 12px;
}

/* Payment badge */
.pay-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 500;
    padding: 4px 10px;
    border-radius: 20px;
}

.pay-badge.cash  { background: #e8f5ef; color: var(--accent-2); }
.pay-badge.other { background: #e8eeff; color: var(--accent-3); }

/* Date */
.date-cell {
    font-size: 12.5px;
    color: var(--text-muted);
    white-space: nowrap;
}

/* Action buttons */
.action-group {
    display: flex;
    align-items: center;
    gap: 6px;
}

.edit-btn {
    background: none;
    border: 1px solid transparent;
    color: var(--text-muted);
    font-size: 12px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 5px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}

.edit-btn:hover {
    background: #e8eeff;
    border-color: #bfcbff;
    color: var(--accent-3);
    text-decoration: none;
}

.edit-btn svg { width: 13px; height: 13px; }

.delete-btn {
    background: none;
    border: 1px solid transparent;
    color: var(--text-muted);
    font-size: 12px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 5px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.delete-btn:hover {
    background: #fff0ea;
    border-color: #fca5a5;
    color: var(--accent);
}

.delete-btn svg { width: 13px; height: 13px; }

.view-btn {
    background: none;
    border: 1px solid transparent;
    color: var(--text-muted);
    font-size: 12px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 5px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
}

.view-btn:hover {
    background: #f3e8ff;
    border-color: #ddd0f7;
    color: #7c3aed;
    text-decoration: none;
}

.view-btn svg { width: 13px; height: 13px; }

/* ── View Modal ── */
.view-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(10, 10, 15, 0.45);
    backdrop-filter: blur(4px);
    z-index: 200;
    align-items: center;
    justify-content: center;
}

.view-modal-backdrop.open {
    display: flex;
}

.view-modal {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 20px;
    width: 100%;
    max-width: 520px;
    margin: 20px;
    box-shadow: 0 24px 60px rgba(0,0,0,0.15);
    animation: modal-in 0.2s ease;
    overflow: hidden;
}

.view-modal .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--surface-2);
}

.view-section {
    padding: 20px 24px;
    border-bottom: 1px solid var(--surface-2);
}

.view-section:last-of-type { border-bottom: none; }

.view-section-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.6px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.view-section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--surface-2);
}

.view-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.view-item-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 5px;
}

.view-item-value {
    font-size: 15px;
    font-weight: 600;
    color: var(--ink);
}

.view-item-value .unit {
    font-size: 12px;
    font-weight: 400;
    color: var(--text-muted);
    margin-left: 2px;
}

.fuel-badge-view {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    padding: 5px 13px;
    border-radius: 20px;
    white-space: nowrap;
}

.fuel-badge-view.regular  { background: #e8eeff; color: var(--accent-3); }
.fuel-badge-view.premium  { background: #f3e8ff; color: #7c3aed; }
.fuel-badge-view.diesel   { background: var(--surface-2); color: var(--text-secondary); }
.fuel-badge-view.other    { background: #e8f5ef; color: var(--accent-2); }

.fuel-badge-view::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.fuel-badge-view.regular::before  { background: var(--accent-3); }
.fuel-badge-view.premium::before  { background: #7c3aed; }
.fuel-badge-view.diesel::before   { background: var(--text-muted); }
.fuel-badge-view.other::before    { background: var(--accent-2); }

.pay-badge-view {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    padding: 5px 13px;
    border-radius: 20px;
    white-space: nowrap;
}

.pay-badge-view.cash  { background: #e8f5ef; color: var(--accent-2); }
.pay-badge-view.other { background: #e8eeff; color: var(--accent-3); }

.pay-badge-view::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.pay-badge-view.cash::before  { background: var(--accent-2); }
.pay-badge-view.other::before { background: var(--accent-3); }

.view-modal-footer {
    padding: 16px 24px 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid var(--surface-2);
}

/* Empty state */
.empty-state {
    text-align: center;
    padding: 64px 24px;
}

.empty-icon {
    width: 56px; height: 56px;
    margin: 0 auto 16px;
    background: var(--surface-2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}

.empty-icon svg { width: 24px; height: 24px; color: var(--text-muted); opacity: 0.6; }

.empty-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 16px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 6px;
}

.empty-sub {
    font-size: 13px;
    color: var(--text-muted);
    margin-bottom: 20px;
}

.empty-cta {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--ink);
    color: #fff;
    text-decoration: none;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    transition: background 0.15s;
}

.empty-cta:hover { background: var(--ink-soft); color: #fff; text-decoration: none; }

/* Pagination */
.pagination-wrap {
    padding: 16px 24px;
    border-top: 1px solid var(--surface-2);
    display: flex;
    justify-content: flex-end;
}

/* ── Edit Modal ── */
.modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(10, 10, 15, 0.45);
    backdrop-filter: blur(4px);
    z-index: 200;
    align-items: center;
    justify-content: center;
}

.modal-backdrop.open {
    display: flex;
}

.modal {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 20px;
    width: 100%;
    max-width: 520px;
    margin: 20px;
    box-shadow: 0 24px 60px rgba(0,0,0,0.15);
    animation: modal-in 0.2s ease;
}

@keyframes modal-in {
    from { opacity: 0; transform: translateY(12px) scale(0.98); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

.modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--surface-2);
}

.modal-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 17px;
    font-weight: 600;
    color: var(--ink);
}

.modal-id {
    font-size: 12px;
    color: var(--text-muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    padding: 3px 9px;
    border-radius: 20px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 600;
}

.modal-close {
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-muted);
    padding: 4px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.15s, color 0.15s;
}

.modal-close:hover { background: var(--surface-2); color: var(--ink); }
.modal-close svg { width: 18px; height: 18px; }

.modal-body {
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

select.form-control { cursor: pointer; }

/* ── Remove number input spinners ── */
input[type=number].form-control::-webkit-outer-spin-button,
input[type=number].form-control::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number].form-control {
    -moz-appearance: textfield;
}

.modal-footer {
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
}

.btn-cancel:hover { background: var(--surface-2); }

.btn-save {
    background: var(--ink);
    border: none;
    color: #fff;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 8px 20px;
    border-radius: 8px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: background 0.15s, transform 0.1s;
}

.btn-save:hover { background: var(--ink-soft); transform: translateY(-1px); }
.btn-save svg { width: 14px; height: 14px; }

/* Responsive */
@media (max-width: 1100px) {
    .sales-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
    .stats-row { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 640px) {
    .stats-row { grid-template-columns: 1fr; }
    .topbar-title { font-size: 18px; }
    .modal-body { grid-template-columns: 1fr; }
    .form-group.full { grid-column: 1; }
}
</style>

<div class="sales-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">Sales Transactions</div>
            <div class="topbar-sub">View and manage all fuel sales</div>
        </div>
        <a href="{{ route('sales.create') }}" class="new-sale-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            New Sale
        </a>
    </div>

    <div class="page-body">

        {{-- ── Stats ── --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Total Sales</div>
                <div class="stat-value">₱{{ number_format($totalSales, 2) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>
                    </svg>
                </div>
                <div class="stat-label">Total Liters</div>
                <div class="stat-value">{{ number_format($totalLiters, 2) }}<span style="font-size:16px;font-weight:500;color:var(--text-muted);margin-left:4px;">L</span></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="stat-label">Transactions</div>
                <div class="stat-value">{{ number_format($totalTransactions) }}</div>
            </div>
        </div>

        {{-- ── Table ── --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">All Transactions</div>
                @if(isset($sales) && $sales->count() > 0)
                <span class="table-count">{{ $sales->total() ?? $sales->count() }} records</span>
                @endif
            </div>

            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Fuel Type</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>Customer</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td><span class="id-cell">#{{ $sale->id }}</span></td>

                            <td>
                                @php
                                    $fuelClass = match(strtolower($sale->fuel_type)) {
                                        'regular' => 'regular',
                                        'premium' => 'premium',
                                        'diesel'  => 'diesel',
                                        default   => 'other',
                                    };
                                @endphp
                                <span class="fuel-badge {{ $fuelClass }}">{{ ucfirst($sale->fuel_type) }}</span>
                            </td>

                            <td>
                                <span class="qty-cell">{{ number_format($sale->quantity, 2) }}</span>
                                <span class="qty-unit">L</span>
                            </td>

                            <td>
                                <span class="amount-cell">₱{{ number_format($sale->amount, 2) }}</span>
                            </td>

                            <td>
                                @if($sale->customer_name)
                                    <span class="customer-cell">{{ $sale->customer_name }}</span>
                                @else
                                    <span class="customer-none">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="pay-badge {{ strtolower($sale->payment_method) == 'cash' ? 'cash' : 'other' }}">
                                    {{ ucfirst($sale->payment_method) }}
                                </span>
                            </td>

                            <td>
                                <span class="date-cell">
                                    {{ \Carbon\Carbon::parse($sale->created_at)->format('M d, Y') }}
                                    <span style="display:block;font-size:11px;color:var(--border);">
                                        {{ \Carbon\Carbon::parse($sale->created_at)->format('h:i A') }}
                                    </span>
                                </span>
                            </td>

                            <td>
                                <div class="action-group">
                                    {{-- View Button --}}
                                    <button type="button" class="view-btn"
                                        onclick="openViewModal({
                                            id: {{ $sale->id }},
                                            fuel_type: '{{ addslashes($sale->fuel_type) }}',
                                            quantity: '{{ $sale->quantity }}',
                                            amount: '{{ $sale->amount }}',
                                            customer_name: '{{ addslashes($sale->customer_name ?? '') }}',
                                            payment_method: '{{ $sale->payment_method }}',
                                            created_at: '{{ $sale->created_at ?? '' }}',
                                            updated_at: '{{ $sale->updated_at ?? '' }}'
                                        })">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </button>

                                    {{-- Edit Button --}}
                                    <button type="button" class="edit-btn"
                                        onclick="openEditModal({
                                            id: {{ $sale->id }},
                                            fuel_type: '{{ $sale->fuel_type }}',
                                            quantity: '{{ $sale->quantity }}',
                                            amount: '{{ $sale->amount }}',
                                            customer_name: '{{ addslashes($sale->customer_name ?? '') }}',
                                            payment_method: '{{ $sale->payment_method }}'
                                        })">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>

                                    {{-- Delete Button --}}
                                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST"
                                          onsubmit="return confirm('Delete this sale? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No transactions yet</div>
                                    <div class="empty-sub">Record your first fuel sale to get started.</div>
                                    <a href="{{ route('sales.create') }}" class="empty-cta">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        New Sale
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($sales instanceof \Illuminate\Pagination\LengthAwarePaginator && $sales->hasPages())
            <div class="pagination-wrap">
                {{ $sales->links() }}
            </div>
            @endif
        </div>

    </div>
</div>

{{-- ── View Modal ── --}}
<div class="view-modal-backdrop" id="viewModalBackdrop" onclick="handleViewBackdropClick(event)">
    <div class="view-modal">
        <div class="modal-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="modal-title">Sale Details</div>
                <span class="modal-id" id="viewModalId"></span>
            </div>
            <button class="modal-close" onclick="closeViewModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Transaction Info --}}
        <div class="view-section">
            <div class="view-section-label">Transaction Information</div>
            <div class="view-grid">
                <div class="view-item">
                    <div class="view-item-label">Fuel Type</div>
                    <span class="fuel-badge-view" id="viewFuelBadge"></span>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Payment Method</div>
                    <span class="pay-badge-view" id="viewPayBadge"></span>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Quantity</div>
                    <div class="view-item-value" id="viewQuantity"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Amount</div>
                    <div class="view-item-value" id="viewAmount"></div>
                </div>
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="view-section">
            <div class="view-section-label">Customer</div>
            <div class="view-grid">
                <div class="view-item" style="grid-column: 1/-1;">
                    <div class="view-item-label">Customer Name</div>
                    <div class="view-item-value" id="viewCustomer"></div>
                </div>
            </div>
        </div>

        {{-- Timestamps --}}
        <div class="view-section">
            <div class="view-section-label">Record Info</div>
            <div class="view-grid">
                <div class="view-item">
                    <div class="view-item-label">Created</div>
                    <div class="view-item-value" id="viewCreated" style="font-size:13px;"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Last Updated</div>
                    <div class="view-item-value" id="viewUpdated" style="font-size:13px;"></div>
                </div>
            </div>
        </div>

        <div class="view-modal-footer">
            <button type="button" class="btn-cancel" onclick="closeViewModal()">Close</button>
        </div>
    </div>
</div>

{{-- ── Edit Modal ── --}}
<div class="modal-backdrop" id="editModalBackdrop" onclick="handleBackdropClick(event)">
    <div class="modal">
        <div class="modal-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="modal-title">Edit Sale</div>
                <span class="modal-id" id="modalSaleId"></span>
            </div>
            <button class="modal-close" onclick="closeEditModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="editForm" method="POST" action="">
            @csrf
            @method('PUT')

            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit_fuel_type">Fuel Type</label>
                    <select name="fuel_type" id="edit_fuel_type" class="form-control" required>
                        <option value="regular">Regular</option>
                        <option value="premium">Premium</option>
                        <option value="diesel">Diesel</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_payment_method">Payment Method</label>
                    <select name="payment_method" id="edit_payment_method" class="form-control" required>
                        <option value="cash">Cash</option>
                        <option value="card">Card</option>
                        <option value="gcash">GCash</option>
                        <option value="maya">Maya</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_quantity">Quantity (L)</label>
                    <input type="number" step="0.01" min="0" name="quantity" id="edit_quantity"
                           class="form-control" required placeholder="0.00">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_amount">Amount (₱)</label>
                    <input type="number" step="0.01" min="0" name="amount" id="edit_amount"
                           class="form-control" required placeholder="0.00">
                </div>

                <div class="form-group full">
                    <label class="form-label" for="edit_customer_name">Customer Name <span style="color:var(--text-muted);font-weight:400;text-transform:none;letter-spacing:0;">(optional)</span></label>
                    <input type="text" name="customer_name" id="edit_customer_name"
                           class="form-control" placeholder="e.g. Juan dela Cruz">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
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

<script>
function openEditModal(sale) {
    document.getElementById('modalSaleId').textContent = '#' + sale.id;
    document.getElementById('editForm').action = '/sales/' + sale.id;

    document.getElementById('edit_fuel_type').value     = sale.fuel_type;
    document.getElementById('edit_payment_method').value = sale.payment_method;
    document.getElementById('edit_quantity').value      = sale.quantity;
    document.getElementById('edit_amount').value        = sale.amount;
    document.getElementById('edit_customer_name').value = sale.customer_name;

    document.getElementById('editModalBackdrop').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeEditModal() {
    document.getElementById('editModalBackdrop').classList.remove('open');
    document.body.style.overflow = '';
}

function handleBackdropClick(e) {
    if (e.target === document.getElementById('editModalBackdrop')) {
        closeEditModal();
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') { closeEditModal(); closeViewModal(); }
});

// ── View Modal ──
function openViewModal(sale) {
    document.getElementById('viewModalId').textContent = '#' + sale.id;

    // Fuel badge
    var fuelBadge = document.getElementById('viewFuelBadge');
    var ft = sale.fuel_type.toLowerCase();
    var fuelClass = 'other';
    if (ft === 'regular') fuelClass = 'regular';
    else if (ft === 'premium') fuelClass = 'premium';
    else if (ft === 'diesel') fuelClass = 'diesel';
    fuelBadge.className = 'fuel-badge-view ' + fuelClass;
    fuelBadge.textContent = sale.fuel_type.charAt(0).toUpperCase() + sale.fuel_type.slice(1);

    // Payment badge
    var payBadge = document.getElementById('viewPayBadge');
    var pm = sale.payment_method.toLowerCase();
    payBadge.className = 'pay-badge-view ' + (pm === 'cash' ? 'cash' : 'other');
    payBadge.textContent = sale.payment_method.charAt(0).toUpperCase() + sale.payment_method.slice(1);

    // Quantity & Amount
    document.getElementById('viewQuantity').innerHTML = Number(sale.quantity).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2}) + ' <span class="unit">L</span>';
    document.getElementById('viewAmount').innerHTML = '₱' + Number(sale.amount).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2});

    // Customer
    document.getElementById('viewCustomer').innerHTML = sale.customer_name
        ? sale.customer_name
        : '<span style="color:var(--text-muted);font-weight:400;font-style:italic;font-size:13px;">No customer name</span>';

    // Timestamps
    document.getElementById('viewCreated').textContent = sale.created_at ? formatDate(sale.created_at) : '—';
    document.getElementById('viewUpdated').textContent = sale.updated_at ? formatDate(sale.updated_at) : '—';

    document.getElementById('viewModalBackdrop').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeViewModal() {
    document.getElementById('viewModalBackdrop').classList.remove('open');
    document.body.style.overflow = '';
}

function handleViewBackdropClick(e) {
    if (e.target === document.getElementById('viewModalBackdrop')) {
        closeViewModal();
    }
}

function formatDate(dateStr) {
    if (!dateStr) return '—';
    var d = new Date(dateStr);
    if (isNaN(d)) return dateStr;
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    var h = d.getHours();
    var ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    var min = d.getMinutes().toString().padStart(2, '0');
    return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear() + ' at ' + h + ':' + min + ' ' + ampm;
}
</script>

@endsection