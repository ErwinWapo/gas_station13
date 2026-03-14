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

.inventory-wrap {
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

.add-btn {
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

.add-btn:hover {
    background: var(--ink-soft);
    transform: translateY(-1px);
    color: #fff;
    text-decoration: none;
}

.add-btn svg { width: 14px; height: 14px; }

/* ── Page Body ── */
.page-body {
    padding: 32px 36px 48px;
}

/* ── Stats Row ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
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
.stat-card:nth-child(2)::before { background: var(--accent); }
.stat-card:nth-child(3)::before { background: var(--accent-3); }
.stat-card:nth-child(4)::before { background: var(--gold); }

.stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
}

.stat-icon.green  { background: #e8f5ef; color: var(--accent-2); }
.stat-icon.orange { background: #fff0ea; color: var(--accent); }
.stat-icon.blue   { background: #e8eeff; color: var(--accent-3); }
.stat-icon.gold   { background: #fef3cc; color: var(--gold); }
.stat-icon svg { width: 20px; height: 20px; }

.stat-label {
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 6px;
}

.stat-value {
    font-family: 'Syne', sans-serif;
    font-size: 28px;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -1px;
    line-height: 1;
}

.stat-sub {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 8px;
}

/* ── Status Alert ── */
.status-alert {
    background: var(--accent-2);
    color: white;
    padding: 14px 20px;
    border-radius: 12px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
    font-size: 13px;
}

.status-alert svg { width: 18px; height: 18px; flex-shrink: 0; }

/* ── Table Card ── */
.table-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
    margin-bottom: 32px;
}

.table-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid var(--surface-2);
}

.table-card-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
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

.fuel-badge.regular { background: #e8eeff; color: var(--accent-3); }
.fuel-badge.premium { background: #f3e8ff; color: #7c3aed; }
.fuel-badge.diesel  { background: var(--surface-2); color: var(--text-secondary); }
.fuel-badge.bio     { background: #e8f5ef; color: var(--accent-2); }

.fuel-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}

.fuel-badge.regular::before { background: var(--accent-3); }
.fuel-badge.premium::before { background: #7c3aed; }
.fuel-badge.diesel::before  { background: var(--text-muted); }
.fuel-badge.bio::before     { background: var(--accent-2); }

/* Progress bar */
.progress-container {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 160px;
}

.progress-bar {
    flex: 1;
    height: 6px;
    background: var(--surface-2);
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    border-radius: 3px;
    transition: width 0.3s ease;
}

.progress-fill.low    { background: #ef4444; }
.progress-fill.normal { background: #10b981; }
.progress-fill.high   { background: #f59e0b; }

.progress-value {
    font-size: 12px;
    font-weight: 600;
    color: var(--ink);
    min-width: 38px;
    text-align: right;
}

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

/* Status badge */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 20px;
    white-space: nowrap;
}

.status-badge.low    { background: #fee2e2; color: #b91c1c; }
.status-badge.normal { background: #e8f5ef; color: var(--accent-2); }
.status-badge.over   { background: #fef3cc; color: #b45309; }

.status-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}

.status-badge.low::before    { background: #ef4444; }
.status-badge.normal::before { background: #10b981; }
.status-badge.over::before   { background: #f59e0b; }

/* Price cell */
.price-cell {
    font-family: 'Syne', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
    letter-spacing: -0.3px;
}

/* Action buttons */
.action-group {
    display: flex;
    align-items: center;
    gap: 6px;
}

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
    font-family: 'Syne', sans-serif;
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

/* Charts */
.charts-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.chart-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 24px;
}

.chart-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 16px;
}

.chart-container {
    height: 300px;
    position: relative;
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
    max-width: 540px;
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
    font-family: 'Syne', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--ink);
}

.modal-id {
    font-size: 12px;
    color: var(--text-muted);
    background: var(--surface-2);
    border: 1px solid var(--border);
    padding: 3px 9px;
    border-radius: 20px;
    font-family: 'Syne', sans-serif;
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

.view-item {}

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

/* Fuel badge in view modal */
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
.fuel-badge-view.bio      { background: #e8f5ef; color: var(--accent-2); }

.fuel-badge-view::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.fuel-badge-view.regular::before  { background: var(--accent-3); }
.fuel-badge-view.premium::before  { background: #7c3aed; }
.fuel-badge-view.diesel::before   { background: var(--text-muted); }
.fuel-badge-view.bio::before      { background: var(--accent-2); }

/* Status badge in view modal */
.status-badge-view {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    padding: 5px 13px;
    border-radius: 20px;
    white-space: nowrap;
}

.status-badge-view::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.status-badge-view.normal  { background: #e8f5ef; color: var(--accent-2); }
.status-badge-view.normal::before  { background: var(--accent-2); }
.status-badge-view.low     { background: #fff0ea; color: var(--accent); }
.status-badge-view.low::before     { background: var(--accent); }
.status-badge-view.over    { background: #fef3cc; color: #b45309; }
.status-badge-view.over::before    { background: #f59e0b; }

/* Tank bar in view modal */
.view-tank {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 16px;
    margin-top: 4px;
}

.view-tank-track {
    width: 100%;
    height: 10px;
    background: var(--surface-2);
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 10px;
}

.view-tank-fill {
    height: 100%;
    border-radius: 6px;
    transition: width 0.5s ease;
}

.view-tank-fill.normal { background: var(--accent-2); }
.view-tank-fill.low    { background: var(--accent); }
.view-tank-fill.high   { background: var(--gold); }

.view-tank-labels {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--text-muted);
}

.view-tank-labels strong {
    color: var(--ink);
    font-size: 12px;
}

.view-modal-footer {
    padding: 16px 24px 20px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid var(--surface-2);
}

/* ── Create Form (standalone) ── */
.form-container {
    max-width: 600px;
    margin: 0 auto;
}

.form-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 32px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 24px;
}

.form-group-create {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.form-group-create.full { grid-column: 1 / -1; }

.form-control-create {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    color: var(--ink);
    width: 100%;
    transition: border-color 0.15s, box-shadow 0.15s;
    outline: none;
}

.form-control-create:focus {
    border-color: var(--accent-3);
    box-shadow: 0 0 0 3px rgba(43, 78, 207, 0.1);
    background: #fff;
}

select.form-control-create { cursor: pointer; }

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    padding-top: 24px;
    border-top: 1px solid var(--surface-2);
}

.btn-cancel-link {
    background: none;
    border: 1px solid var(--border);
    color: var(--text-secondary);
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 9px 20px;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.15s;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.btn-cancel-link:hover { background: var(--surface-2); color: var(--text-secondary); text-decoration: none; }

.btn-submit {
    background: var(--ink);
    border: none;
    color: #fff;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    padding: 9px 24px;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: background 0.15s, transform 0.1s;
}

.btn-submit:hover { background: var(--ink-soft); transform: translateY(-1px); }
.btn-submit svg { width: 14px; height: 14px; }

/* Responsive */
@media (max-width: 1200px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 1100px) {
    .inventory-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
    .charts-grid { grid-template-columns: 1fr; }
}

@media (max-width: 640px) {
    .stats-row { grid-template-columns: 1fr; }
    .modal-body { grid-template-columns: 1fr; }
    .form-group.full { grid-column: 1; }
    .form-grid { grid-template-columns: 1fr; }
    .form-group-create.full { grid-column: 1; }
}
</style>

<div class="inventory-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">
                @if(isset($showForm) && $showForm)
                    Add New Fuel
                @else
                    Fuel Inventory
                @endif
            </div>
            <div class="topbar-sub">
                @if(isset($showForm) && $showForm)
                    Add a new fuel type to your inventory
                @else
                    Monitor and manage your fuel stock levels
                @endif
            </div>
        </div>
        @if(!isset($showForm) || !$showForm)
        <a href="{{ route('inventory.create') }}" class="add-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Add New Fuel
        </a>
        @endif
    </div>

    <div class="page-body">

        {{-- ── Status Alert ── --}}
        @if(session('status'))
        <div class="status-alert">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        @if(isset($showForm) && $showForm)
        {{-- ── CREATE FORM ── --}}
        <div class="form-container">
            <div class="form-card">
                <form action="{{ route('inventory.store') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group-create full">
                            <label class="form-label">Fuel Type</label>
                            <select name="fuel_type" class="form-control-create" required>
                                <option value="">Select Fuel Type</option>
                                <option value="Premium Gasoline">Premium Gasoline</option>
                                <option value="Regular Gasoline">Regular Gasoline</option>
                                <option value="Diesel">Diesel</option>
                                <option value="Bio-Diesel">Bio-Diesel</option>
                            </select>
                        </div>

                        <div class="form-group-create">
                            <label class="form-label">Current Tank Level (L)</label>
                            <input type="number" name="tank_level" required
                                   class="form-control-create"
                                   placeholder="e.g. 5000"
                                   min="0" step="0.01">
                        </div>

                        <div class="form-group-create">
                            <label class="form-label">Price per Liter (₱)</label>
                            <input type="number" name="price_per_liter"
                                   class="form-control-create"
                                   placeholder="e.g. 60.00"
                                   min="0" step="0.01">
                        </div>

                        <div class="form-group-create">
                            <label class="form-label">Minimum Stock Level (L)</label>
                            <input type="number" name="min_stock" required
                                   class="form-control-create"
                                   placeholder="e.g. 1000"
                                   min="0" step="0.01">
                        </div>

                        <div class="form-group-create">
                            <label class="form-label">Maximum Stock Level (L)</label>
                            <input type="number" name="max_stock" required
                                   class="form-control-create"
                                   placeholder="e.g. 10000"
                                   min="0" step="0.01">
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('inventory.index') }}" class="btn-cancel-link">Cancel</a>
                        <button type="submit" class="btn-submit">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Add to Inventory
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @else
        {{-- ── LIST VIEW ── --}}

        @php
            $lowStock    = $inventory->filter(fn($i) => $i->tank_level <= $i->min_stock)->count();
            $normalStock = $inventory->filter(fn($i) => $i->tank_level > $i->min_stock && $i->tank_level < $i->max_stock)->count();
            $overstock   = $inventory->filter(fn($i) => $i->tank_level >= $i->max_stock)->count();
            $totalCapacity = $inventory->sum('max_stock');
            $totalCurrent  = $inventory->sum('tank_level');
            $overallPct    = $totalCapacity > 0 ? round(($totalCurrent / $totalCapacity) * 100) : 0;
        @endphp

        {{-- Stats ── --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <div class="stat-label">Fuel Types</div>
                <div class="stat-value">{{ $inventory->count() }}</div>
                <div class="stat-sub">{{ $overallPct }}% capacity used</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div class="stat-label">Low Stock</div>
                <div class="stat-value">{{ $lowStock }}</div>
                <div class="stat-sub">needs attention</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Normal Stock</div>
                <div class="stat-value">{{ $normalStock }}</div>
                <div class="stat-sub">operating normally</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon gold">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div class="stat-label">Overstock</div>
                <div class="stat-value">{{ $overstock }}</div>
                <div class="stat-sub">exceeding capacity</div>
            </div>
        </div>

        {{-- Table ── --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">Fuel Inventory List</div>
                @if($inventory->count() > 0)
                <span class="table-count">{{ $inventory->count() }} items</span>
                @endif
            </div>

            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Fuel Type</th>
                            <th>Current Level</th>
                            <th>Min Stock</th>
                            <th>Max Stock</th>
                            <th>Price / L</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inventory as $inv)
                        @php
                            $fuelClass = match(strtolower($inv->fuel_type)) {
                                'regular gasoline' => 'regular',
                                'premium gasoline' => 'premium',
                                'diesel'           => 'diesel',
                                'bio-diesel'       => 'bio',
                                default            => 'regular',
                            };
                            $percentage = $inv->max_stock > 0
                                ? min(100, ($inv->tank_level / $inv->max_stock) * 100)
                                : 0;
                            if ($inv->tank_level <= $inv->min_stock) {
                                $statusClass   = 'low';
                                $statusText    = 'Low Stock';
                                $progressClass = 'low';
                            } elseif ($inv->tank_level >= $inv->max_stock) {
                                $statusClass   = 'over';
                                $statusText    = 'Overstock';
                                $progressClass = 'high';
                            } else {
                                $statusClass   = 'normal';
                                $statusText    = 'Normal';
                                $progressClass = 'normal';
                            }
                        @endphp
                        <tr>
                            <td>
                                <span class="fuel-badge {{ $fuelClass }}">{{ $inv->fuel_type }}</span>
                            </td>

                            <td>
                                <div class="progress-container">
                                    <span class="qty-cell">{{ number_format($inv->tank_level) }}</span>
                                    <span class="qty-unit">L</span>
                                    <div class="progress-bar">
                                        <div class="progress-fill {{ $progressClass }}" style="width: {{ $percentage }}%"></div>
                                    </div>
                                    <span class="progress-value">{{ number_format($percentage, 0) }}%</span>
                                </div>
                            </td>

                            <td>
                                <span class="qty-cell">{{ number_format($inv->min_stock) }}</span>
                                <span class="qty-unit">L</span>
                            </td>

                            <td>
                                <span class="qty-cell">{{ number_format($inv->max_stock) }}</span>
                                <span class="qty-unit">L</span>
                            </td>

                            <td>
                                @if($inv->price_per_liter)
                                    <span class="price-cell">₱{{ number_format($inv->price_per_liter, 2) }}</span>
                                @else
                                    <span style="color:var(--border);font-style:italic;font-size:12px;">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                            </td>

                            <td>
                                <div class="action-group">
                                    {{-- View (opens modal) --}}
                                    <button type="button" class="view-btn"
                                        onclick="openViewModal({
                                            id: {{ $inv->id }},
                                            fuel_type: '{{ addslashes($inv->fuel_type) }}',
                                            tank_level: {{ $inv->tank_level }},
                                            min_stock: {{ $inv->min_stock }},
                                            max_stock: {{ $inv->max_stock }},
                                            price_per_liter: {{ $inv->price_per_liter ?? 'null' }},
                                            created_at: '{{ $inv->created_at ?? '' }}',
                                            updated_at: '{{ $inv->updated_at ?? '' }}'
                                        })">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </button>

                                    {{-- Edit (opens modal) --}}
                                    <button type="button" class="edit-btn"
                                        onclick="openEditModal({
                                            id: {{ $inv->id }},
                                            fuel_type: '{{ addslashes($inv->fuel_type) }}',
                                            tank_level: '{{ $inv->tank_level }}',
                                            min_stock: '{{ $inv->min_stock }}',
                                            max_stock: '{{ $inv->max_stock }}',
                                            price_per_liter: '{{ $inv->price_per_liter ?? '' }}'
                                        })">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>

                                    {{-- Delete --}}
                                    <form action="{{ route('inventory.destroy', $inv->id) }}" method="POST"
                                          onsubmit="return confirm('Delete {{ addslashes($inv->fuel_type) }}? This cannot be undone.')">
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No inventory items</div>
                                    <div class="empty-sub">Add your first fuel type to get started.</div>
                                    <a href="{{ route('inventory.create') }}" class="empty-cta">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        Add New Fuel
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Charts ── --}}
        <div class="charts-grid">
            <div class="chart-card">
                <div class="chart-title">Fuel Levels Overview</div>
                <div class="chart-container">
                    <canvas id="fuelChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-title">Stock Status Distribution</div>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>

{{-- ── View Modal ── --}}
<div class="view-modal-backdrop" id="viewModalBackdrop" onclick="handleViewBackdropClick(event)">
    <div class="view-modal">
        <div class="modal-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="modal-title">Fuel Details</div>
                <span class="modal-id" id="viewModalId"></span>
            </div>
            <button class="modal-close" onclick="closeViewModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Fuel Info Section --}}
        <div class="view-section">
            <div class="view-section-label">Fuel Information</div>
            <div class="view-grid">
                <div class="view-item">
                    <div class="view-item-label">Fuel Type</div>
                    <span class="fuel-badge-view" id="viewFuelBadge"></span>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Price Per Liter</div>
                    <div class="view-item-value" id="viewPrice"></div>
                </div>
            </div>
        </div>

        {{-- Stock Section --}}
        <div class="view-section">
            <div class="view-section-label">Stock Levels</div>
            <div class="view-grid" style="margin-bottom:16px;">
                <div class="view-item">
                    <div class="view-item-label">Current Level</div>
                    <div class="view-item-value" id="viewTankLevel"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Status</div>
                    <span class="status-badge-view" id="viewStatus"></span>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Min Stock</div>
                    <div class="view-item-value" id="viewMinStock"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Max Stock</div>
                    <div class="view-item-value" id="viewMaxStock"></div>
                </div>
            </div>

            {{-- Tank visual --}}
            <div class="view-tank">
                <div class="view-tank-track">
                    <div class="view-tank-fill" id="viewTankFill"></div>
                </div>
                <div class="view-tank-labels">
                    <span>0 L</span>
                    <strong id="viewTankPct"></strong>
                    <span id="viewTankMax"></span>
                </div>
            </div>
        </div>

        {{-- Timestamps Section --}}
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
                <div class="modal-title">Edit Fuel</div>
                <span class="modal-id" id="modalFuelLabel"></span>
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
                <div class="form-group full">
                    <label class="form-label" for="edit_fuel_type">Fuel Type</label>
                    <select name="fuel_type" id="edit_fuel_type" class="form-control" required>
                        <option value="Premium Gasoline">Premium Gasoline</option>
                        <option value="Regular Gasoline">Regular Gasoline</option>
                        <option value="Diesel">Diesel</option>
                        <option value="Bio-Diesel">Bio-Diesel</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_tank_level">Current Level (L)</label>
                    <input type="number" step="0.01" min="0" name="tank_level" id="edit_tank_level"
                           class="form-control" required placeholder="0">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_price_per_liter">Price / Liter (₱)</label>
                    <input type="number" step="0.01" min="0" name="price_per_liter" id="edit_price_per_liter"
                           class="form-control" placeholder="0.00">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_min_stock">Min Stock (L)</label>
                    <input type="number" step="0.01" min="0" name="min_stock" id="edit_min_stock"
                           class="form-control" required placeholder="0">
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_max_stock">Max Stock (L)</label>
                    <input type="number" step="0.01" min="0" name="max_stock" id="edit_max_stock"
                           class="form-control" required placeholder="0">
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

@if(!isset($showForm) || !$showForm)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels   = @json($inventory->pluck('fuel_type'));
    const levels   = @json($inventory->pluck('tank_level'));
    const minStock = @json($inventory->pluck('min_stock'));
    const maxStock = @json($inventory->pluck('max_stock'));

    new Chart(document.getElementById('fuelChart'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Current Level', data: levels,   backgroundColor: '#10b981', borderRadius: 6, barPercentage: 0.65 },
                { label: 'Min Stock',     data: minStock, backgroundColor: '#ef4444', borderRadius: 6, barPercentage: 0.65 },
                { label: 'Max Stock',     data: maxStock, backgroundColor: '#f59e0b', borderRadius: 6, barPercentage: 0.65 },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'top' } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#eceae4' },
                    title: { display: true, text: 'Liters (L)' }
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Low Stock', 'Normal Stock', 'Overstock'],
            datasets: [{
                data: [{{ $lowStock }}, {{ $normalStock }}, {{ $overstock }}],
                backgroundColor: ['#ef4444', '#10b981', '#f59e0b'],
                borderWidth: 0,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            cutout: '70%',
        }
    });
</script>
@endif

<script>
function openEditModal(inv) {
    document.getElementById('modalFuelLabel').textContent = inv.fuel_type;
    document.getElementById('editForm').action = '/inventory/' + inv.id;

    document.getElementById('edit_fuel_type').value      = inv.fuel_type;
    document.getElementById('edit_tank_level').value     = inv.tank_level;
    document.getElementById('edit_min_stock').value      = inv.min_stock;
    document.getElementById('edit_max_stock').value      = inv.max_stock;
    document.getElementById('edit_price_per_liter').value = inv.price_per_liter;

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
function openViewModal(inv) {
    document.getElementById('viewModalId').textContent = '#' + inv.id;

    // Fuel badge
    var fuelBadge = document.getElementById('viewFuelBadge');
    var fuelClass = 'regular';
    var ft = inv.fuel_type.toLowerCase();
    if (ft.indexOf('premium') !== -1) fuelClass = 'premium';
    else if (ft.indexOf('diesel') !== -1 && ft.indexOf('bio') === -1) fuelClass = 'diesel';
    else if (ft.indexOf('bio') !== -1) fuelClass = 'bio';
    fuelBadge.className = 'fuel-badge-view ' + fuelClass;
    fuelBadge.textContent = inv.fuel_type;

    // Price
    document.getElementById('viewPrice').innerHTML = inv.price_per_liter
        ? '₱' + Number(inv.price_per_liter).toLocaleString(undefined, {minimumFractionDigits:2, maximumFractionDigits:2})
        : '<span style="color:var(--text-muted);font-weight:400;font-style:italic;font-size:13px;">Not set</span>';

    // Levels
    document.getElementById('viewTankLevel').innerHTML = Number(inv.tank_level).toLocaleString() + ' <span class="unit">L</span>';
    document.getElementById('viewMinStock').innerHTML = Number(inv.min_stock).toLocaleString() + ' <span class="unit">L</span>';
    document.getElementById('viewMaxStock').innerHTML = Number(inv.max_stock).toLocaleString() + ' <span class="unit">L</span>';

    // Status
    var statusEl = document.getElementById('viewStatus');
    var pct = inv.max_stock > 0 ? Math.min(100, (inv.tank_level / inv.max_stock) * 100) : 0;
    if (inv.tank_level <= inv.min_stock) {
        statusEl.className = 'status-badge-view low'; statusEl.textContent = 'Low Stock';
    } else if (inv.tank_level >= inv.max_stock) {
        statusEl.className = 'status-badge-view over'; statusEl.textContent = 'Overstock';
    } else {
        statusEl.className = 'status-badge-view normal'; statusEl.textContent = 'Normal';
    }

    // Tank bar
    var fill = document.getElementById('viewTankFill');
    fill.style.width = pct.toFixed(0) + '%';
    fill.className = 'view-tank-fill';
    if (inv.tank_level <= inv.min_stock) fill.classList.add('low');
    else if (inv.tank_level >= inv.max_stock) fill.classList.add('high');
    else fill.classList.add('normal');

    document.getElementById('viewTankPct').textContent = pct.toFixed(1) + '% filled';
    document.getElementById('viewTankMax').textContent = Number(inv.max_stock).toLocaleString() + ' L';

    // Timestamps
    document.getElementById('viewCreated').textContent = inv.created_at ? formatDate(inv.created_at) : '—';
    document.getElementById('viewUpdated').textContent = inv.updated_at ? formatDate(inv.updated_at) : '—';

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