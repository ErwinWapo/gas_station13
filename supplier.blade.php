@extends('layout')

@section('page-title', 'Supplier Management')
@section('page-description', 'Manage supplier information and delivery schedules')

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

.supplier-wrap {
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

.new-supplier-btn {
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

.new-supplier-btn:hover {
    background: var(--ink-soft);
    transform: translateY(-1px);
    color: #fff;
    text-decoration: none;
}

.new-supplier-btn svg { width: 14px; height: 14px; }

/* ── Flash Messages ── */
.flash-msg {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    margin-bottom: 24px;
    border: 1px solid;
}

.flash-msg.success {
    background: #e8f5ef;
    color: var(--accent-2);
    border-color: #b6e0c8;
}

.flash-msg.error {
    background: #fff0ea;
    color: var(--accent);
    border-color: #fca5a5;
}

.flash-msg svg { width: 16px; height: 16px; flex-shrink: 0; }

.flash-close {
    margin-left: auto;
    background: none;
    border: none;
    cursor: pointer;
    color: inherit;
    opacity: 0.6;
    padding: 2px;
    display: flex;
    transition: opacity 0.15s;
}

.flash-close:hover { opacity: 1; }
.flash-close svg { width: 14px; height: 14px; }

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
.stat-card:nth-child(2)::before { background: var(--accent-3); }
.stat-card:nth-child(3)::before { background: var(--gold); }
.stat-card:nth-child(4)::before { background: var(--accent); }

.stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
}

.stat-icon.green  { background: #e8f5ef; color: var(--accent-2); }
.stat-icon.blue   { background: #e8eeff; color: var(--accent-3); }
.stat-icon.gold   { background: #fef3cc; color: var(--gold); }
.stat-icon.orange { background: #fff0ea; color: var(--accent); }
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

.stat-sub {
    font-size: 11px;
    color: var(--text-muted);
    margin-top: 8px;
}

.stat-sub strong {
    color: var(--accent-2);
    font-weight: 600;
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
    padding: 14px 20px;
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

/* Supplier name */
.supplier-name {
    font-weight: 600;
    color: var(--ink);
    display: block;
    margin-bottom: 1px;
}

.supplier-contact {
    font-size: 11.5px;
    color: var(--text-muted);
    line-height: 1.5;
}

/* Fuel type badge */
.fuel-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 20px;
    white-space: nowrap;
    margin: 1px 2px;
}

.fuel-badge.regular  { background: #e8eeff; color: var(--accent-3); }
.fuel-badge.premium  { background: #f3e8ff; color: #7c3aed; }
.fuel-badge.diesel   { background: var(--surface-2); color: var(--text-secondary); }
.fuel-badge.unleaded { background: #e8f5ef; color: var(--accent-2); }
.fuel-badge.other    { background: #fef3cc; color: var(--gold); }

.fuel-badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}

.fuel-badge.regular::before  { background: var(--accent-3); }
.fuel-badge.premium::before  { background: #7c3aed; }
.fuel-badge.diesel::before   { background: var(--text-muted); }
.fuel-badge.unleaded::before { background: var(--accent-2); }
.fuel-badge.other::before    { background: var(--gold); }

/* Contract date */
.date-cell {
    font-size: 12.5px;
    color: var(--text-muted);
    white-space: nowrap;
}

.expiring-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10.5px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
    background: #fef3cc;
    color: #b45309;
    margin-top: 3px;
}

.expiring-tag::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    background: #f59e0b;
}

/* Performance bar */
.perf-wrap {
    display: flex;
    align-items: center;
    gap: 8px;
}

.perf-bar {
    width: 60px;
    height: 4px;
    background: var(--surface-2);
    border-radius: 4px;
    overflow: hidden;
}

.perf-bar-fill {
    height: 100%;
    border-radius: 4px;
    transition: width 0.3s;
}

.perf-bar-fill.high   { background: var(--accent-2); }
.perf-bar-fill.medium { background: var(--gold); }
.perf-bar-fill.low    { background: var(--accent); }

.perf-value {
    font-size: 12px;
    font-weight: 600;
}

.perf-value.high   { color: var(--accent-2); }
.perf-value.medium { color: var(--gold); }
.perf-value.low    { color: var(--accent); }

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

.status-badge::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
    flex-shrink: 0;
}

.status-badge.active   { background: #e8f5ef; color: var(--accent-2); }
.status-badge.active::before   { background: var(--accent-2); }
.status-badge.pending  { background: #fef3cc; color: #b45309; }
.status-badge.pending::before  { background: #f59e0b; }
.status-badge.inactive { background: #fff0ea; color: var(--accent); }
.status-badge.inactive::before { background: var(--accent); }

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
    max-width: 560px;
    margin: 20px;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 24px 60px rgba(0,0,0,0.15);
    animation: modal-in 0.2s ease;
}

.view-modal .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 22px 24px 18px;
    border-bottom: 1px solid var(--surface-2);
    position: sticky;
    top: 0;
    background: #fff;
    border-radius: 20px 20px 0 0;
    z-index: 1;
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
    margin: 2px 4px 2px 0;
}

.fuel-badge-view.regular   { background: #e8eeff; color: var(--accent-3); }
.fuel-badge-view.premium   { background: #f3e8ff; color: #7c3aed; }
.fuel-badge-view.diesel    { background: var(--surface-2); color: var(--text-secondary); }
.fuel-badge-view.unleaded  { background: #fef3cc; color: #b45309; }
.fuel-badge-view.other     { background: #e8f5ef; color: var(--accent-2); }

.fuel-badge-view::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.fuel-badge-view.regular::before   { background: var(--accent-3); }
.fuel-badge-view.premium::before   { background: #7c3aed; }
.fuel-badge-view.diesel::before    { background: var(--text-muted); }
.fuel-badge-view.unleaded::before  { background: #f59e0b; }
.fuel-badge-view.other::before     { background: var(--accent-2); }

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

.status-badge-view.active   { background: #e8f5ef; color: var(--accent-2); }
.status-badge-view.pending  { background: #fef3cc; color: #b45309; }
.status-badge-view.inactive { background: var(--surface-2); color: var(--text-muted); }

.status-badge-view::before {
    content: '';
    width: 6px; height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.status-badge-view.active::before   { background: var(--accent-2); }
.status-badge-view.pending::before  { background: #f59e0b; }
.status-badge-view.inactive::before { background: var(--text-muted); }

/* Performance bar in view modal */
.view-perf-bar {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 10px;
    padding: 14px 16px;
    margin-top: 4px;
}

.view-perf-track {
    width: 100%;
    height: 10px;
    background: var(--surface-2);
    border-radius: 6px;
    overflow: hidden;
    margin-bottom: 8px;
}

.view-perf-fill {
    height: 100%;
    border-radius: 6px;
    transition: width 0.5s ease;
}

.view-perf-fill.high   { background: var(--accent-2); }
.view-perf-fill.medium { background: var(--gold); }
.view-perf-fill.low    { background: var(--accent); }

.view-perf-labels {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--text-muted);
}

.view-perf-labels strong {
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

/* ── Bottom Cards ── */
.bottom-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    margin-top: 28px;
}

.bottom-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    overflow: hidden;
}

.bottom-card-header {
    padding: 20px 24px 16px;
    border-bottom: 1px solid var(--surface-2);
}

.bottom-card-title {
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 600;
    color: var(--ink);
}

.perf-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 24px;
    border-bottom: 1px solid var(--surface-2);
    transition: background 0.1s;
}

.perf-row:last-child { border-bottom: none; }
.perf-row:hover { background: #fafaf8; }

.perf-avatar {
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700;
    font-size: 15px;
    flex-shrink: 0;
    background: var(--surface-2);
    color: var(--text-secondary);
}

.perf-info { flex: 1; min-width: 0; }

.perf-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 2px;
}

.perf-detail {
    font-size: 11.5px;
    color: var(--text-muted);
}

.perf-right {
    text-align: right;
    flex-shrink: 0;
}

.perf-status {
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
}

.perf-date {
    font-size: 11px;
    color: var(--border);
    margin-top: 2px;
}

/* Renewal row */
.renewal-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 24px;
    border-bottom: 1px solid var(--surface-2);
    transition: background 0.1s;
}

.renewal-row:last-child { border-bottom: none; }
.renewal-row:hover { background: #fafaf8; }

.renewal-name {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 2px;
}

.renewal-date {
    font-size: 11.5px;
    color: var(--text-muted);
}

.renewal-countdown {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 20px;
    background: #fef3cc;
    color: #b45309;
    white-space: nowrap;
    flex-shrink: 0;
}

.renewal-summary {
    padding: 14px 24px;
    border-top: 1px solid var(--surface-2);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
}

.renewal-summary-label { color: var(--text-muted); }
.renewal-summary-value { font-weight: 600; color: var(--ink); }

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
    max-width: 620px;
    margin: 20px;
    max-height: 90vh;
    overflow-y: auto;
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
    position: sticky;
    top: 0;
    background: #fff;
    border-radius: 20px 20px 0 0;
    z-index: 1;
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

.modal-section {
    padding: 20px 24px;
    border-bottom: 1px solid var(--surface-2);
}

.modal-section:last-of-type { border-bottom: none; }

.modal-section-label {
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

.modal-section-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: var(--surface-2);
}

.modal-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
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
textarea.form-control { resize: vertical; min-height: 64px; }

input[type=number].form-control::-webkit-outer-spin-button,
input[type=number].form-control::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
input[type=number].form-control { -moz-appearance: textfield; }

/* Fuel checkbox pills */
.checkbox-row {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.fuel-checkbox { display: none; }

.fuel-checkbox-label {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 500;
    padding: 6px 12px;
    border-radius: 20px;
    border: 1px solid var(--border);
    background: var(--surface);
    color: var(--text-secondary);
    cursor: pointer;
    transition: all 0.15s;
    user-select: none;
}

.fuel-checkbox-label:hover { border-color: var(--accent-3); color: var(--accent-3); }

.fuel-checkbox-label .dot {
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--border);
    transition: background 0.15s;
}

.fuel-checkbox:checked + .fuel-checkbox-label {
    background: #e8eeff; border-color: var(--accent-3); color: var(--accent-3); font-weight: 600;
}
.fuel-checkbox:checked + .fuel-checkbox-label .dot { background: var(--accent-3); }

/* Status radio pills */
.status-row { display: flex; gap: 8px; }
.status-radio { display: none; }

.status-radio-label {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 500;
    padding: 6px 14px;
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
    width: 5px; height: 5px;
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

/* Performance slider */
.perf-slider-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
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
    width: 16px; height: 16px;
    border-radius: 50%;
    background: var(--ink);
    border: 2px solid #fff;
    box-shadow: 0 1px 4px rgba(0,0,0,0.2);
    cursor: pointer;
}

.perf-value-display {
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: var(--ink);
    min-width: 36px;
    text-align: right;
}

.modal-footer {
    padding: 16px 24px 22px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid var(--surface-2);
    position: sticky;
    bottom: 0;
    background: #fff;
    border-radius: 0 0 20px 20px;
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
    .supplier-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
    .stats-row { grid-template-columns: 1fr 1fr; }
    .bottom-grid { grid-template-columns: 1fr; }
}

@media (max-width: 640px) {
    .stats-row { grid-template-columns: 1fr; }
    .topbar-title { font-size: 18px; }
    .bottom-grid { grid-template-columns: 1fr; }
    .modal-grid { grid-template-columns: 1fr; }
    .form-group.full { grid-column: 1; }
}
</style>

<div class="supplier-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">Supplier Management</div>
            <div class="topbar-sub">Manage supplier information and delivery schedules</div>
        </div>
        <a href="{{ route('supplier.create') }}" class="new-supplier-btn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Add Supplier
        </a>
    </div>

    <div class="page-body">

        {{-- ── Flash Messages ── --}}
        @if(session('success'))
        <div class="flash-msg success" id="flashSuccess">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
            <button class="flash-close" onclick="document.getElementById('flashSuccess').remove()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        @if(session('error'))
        <div class="flash-msg error" id="flashError">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('error') }}
            <button class="flash-close" onclick="document.getElementById('flashError').remove()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        @endif

        {{-- ── Stats ── --}}
        @php
            $avgPerformance = $supplier->avg('performance_rating') ?? 0;
        @endphp
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="stat-label">Total Suppliers</div>
                <div class="stat-value">{{ $stats['total'] ?? 0 }}</div>
                <div class="stat-sub"><strong>+{{ $stats['new_this_month'] ?? 0 }}</strong> new this month</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Active Suppliers</div>
                <div class="stat-value">{{ $stats['active'] ?? 0 }}</div>
                @php $activePct = ($stats['total'] ?? 0) > 0 ? (($stats['active'] ?? 0) / $stats['total']) * 100 : 0; @endphp
                <div class="stat-sub">{{ number_format($activePct, 1) }}% of total</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon gold">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Expiring Soon</div>
                <div class="stat-value">{{ $stats['expiring_soon'] ?? 0 }}</div>
                <div class="stat-sub">Within 30 days</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div class="stat-label">Avg Performance</div>
                <div class="stat-value">{{ number_format($avgPerformance, 1) }}%</div>
                <div class="stat-sub">Across all suppliers</div>
            </div>
        </div>

        {{-- ── Table ── --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">All Suppliers</div>
                @if($supplier->count() > 0)
                <span class="table-count">{{ $supplier->count() }} records</span>
                @endif
            </div>

            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Supplier</th>
                            <th>Fuel Types</th>
                            <th>Contract End</th>
                            <th>Performance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($supplier as $supplierItem)
                        <tr>
                            <td>
                                <span class="supplier-name">{{ $supplierItem->name }}</span>
                                <span class="supplier-contact">
                                    {{ $supplierItem->contact_person }}
                                    @if($supplierItem->email)
                                        &middot; {{ $supplierItem->email }}
                                    @endif
                                </span>
                            </td>

                            <td>
                                @php
                                    $fuelTypes = $supplierItem->fuel_types;
                                    if (is_string($fuelTypes)) {
                                        $fuelTypes = json_decode($fuelTypes, true);
                                    }
                                @endphp
                                @if(is_array($fuelTypes))
                                    @foreach($fuelTypes as $type)
                                        @php
                                            $fuelClass = match(strtolower($type)) {
                                                'regular' => 'regular',
                                                'premium' => 'premium',
                                                'diesel'  => 'diesel',
                                                'unleaded' => 'unleaded',
                                                default   => 'other',
                                            };
                                        @endphp
                                        <span class="fuel-badge {{ $fuelClass }}">{{ ucfirst($type) }}</span>
                                    @endforeach
                                @else
                                    <span style="color:var(--border);font-style:italic;font-size:12px;">—</span>
                                @endif
                            </td>

                            <td>
                                <span class="date-cell">
                                    {{ \Carbon\Carbon::parse($supplierItem->contract_end)->format('M d, Y') }}
                                </span>
                                @php
                                    $isExpiringSoon = \Carbon\Carbon::parse($supplierItem->contract_end)->diffInDays(now()) <= 30;
                                @endphp
                                @if($isExpiringSoon)
                                    <br><span class="expiring-tag">Expiring</span>
                                @endif
                            </td>

                            <td>
                                @php
                                    $rating = $supplierItem->performance_rating;
                                    $perfClass = $rating >= 80 ? 'high' : ($rating >= 60 ? 'medium' : 'low');
                                @endphp
                                <div class="perf-wrap">
                                    <div class="perf-bar">
                                        <div class="perf-bar-fill {{ $perfClass }}" style="width: {{ $rating }}%"></div>
                                    </div>
                                    <span class="perf-value {{ $perfClass }}">{{ $rating }}%</span>
                                </div>
                            </td>

                            <td>
                                @php
                                    $statusClass = match($supplierItem->status) {
                                        'active' => 'active',
                                        'pending' => 'pending',
                                        'inactive' => 'inactive',
                                        default => 'active',
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ ucfirst($supplierItem->status) }}</span>
                            </td>

                            <td>
                                <div class="action-group">
                                    {{-- View Button --}}
                                    <button type="button" class="view-btn"
                                        onclick="openViewModal({
                                            id: {{ $supplierItem->id }},
                                            name: '{{ addslashes($supplierItem->name) }}',
                                            contact_person: '{{ addslashes($supplierItem->contact_person) }}',
                                            email: '{{ addslashes($supplierItem->email) }}',
                                            phone: '{{ addslashes($supplierItem->phone) }}',
                                            address: `{{ addslashes($supplierItem->address) }}`,
                                            fuel_types: {{ json_encode(is_string($supplierItem->fuel_types) ? json_decode($supplierItem->fuel_types, true) : ($supplierItem->fuel_types ?? [])) }},
                                            contract_start: '{{ $supplierItem->contract_start ? \Carbon\Carbon::parse($supplierItem->contract_start)->format('M d, Y') : '' }}',
                                            contract_end: '{{ $supplierItem->contract_end ? \Carbon\Carbon::parse($supplierItem->contract_end)->format('M d, Y') : '' }}',
                                            payment_terms: '{{ addslashes($supplierItem->payment_terms) }}',
                                            performance_rating: {{ $supplierItem->performance_rating ?? 50 }},
                                            status: '{{ $supplierItem->status }}',
                                            notes: `{{ addslashes($supplierItem->notes) }}`,
                                            created_at: '{{ $supplierItem->created_at ?? '' }}',
                                            updated_at: '{{ $supplierItem->updated_at ?? '' }}'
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
                                            id: {{ $supplierItem->id }},
                                            name: '{{ addslashes($supplierItem->name) }}',
                                            contact_person: '{{ addslashes($supplierItem->contact_person) }}',
                                            email: '{{ addslashes($supplierItem->email) }}',
                                            phone: '{{ addslashes($supplierItem->phone) }}',
                                            address: `{{ addslashes($supplierItem->address) }}`,
                                            fuel_types: {{ json_encode(is_string($supplierItem->fuel_types) ? json_decode($supplierItem->fuel_types, true) : ($supplierItem->fuel_types ?? [])) }},
                                            contract_start: '{{ $supplierItem->contract_start ? \Carbon\Carbon::parse($supplierItem->contract_start)->format('Y-m-d') : '' }}',
                                            contract_end: '{{ $supplierItem->contract_end ? \Carbon\Carbon::parse($supplierItem->contract_end)->format('Y-m-d') : '' }}',
                                            payment_terms: '{{ addslashes($supplierItem->payment_terms) }}',
                                            performance_rating: {{ $supplierItem->performance_rating ?? 50 }},
                                            status: '{{ $supplierItem->status }}',
                                            notes: `{{ addslashes($supplierItem->notes) }}`
                                        })">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </button>

                                    <form action="{{ route('supplier.destroy', $supplierItem) }}" method="POST"
                                          onsubmit="return confirm('Delete this supplier? This cannot be undone.')">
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
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No suppliers yet</div>
                                    <div class="empty-sub">Add your first supplier to get started.</div>
                                    <a href="{{ route('supplier.create') }}" class="empty-cta">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width:14px;height:14px">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        Add Supplier
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ── Bottom Cards: Performance & Renewals ── --}}
        <div class="bottom-grid">
            {{-- Supplier Performance --}}
            <div class="bottom-card">
                <div class="bottom-card-header">
                    <div class="bottom-card-title">Top Performers</div>
                </div>
                @foreach($topSuppliers as $topSupplier)
                <div class="perf-row">
                    <div class="perf-avatar">{{ mb_substr($topSupplier->name, 0, 1) }}</div>
                    <div class="perf-info">
                        <div class="perf-name">{{ $topSupplier->name }}</div>
                        <div class="perf-detail">
                            @php
                                $fuelTypes = $topSupplier->fuel_types;
                                if (is_string($fuelTypes)) {
                                    $fuelTypes = json_decode($fuelTypes, true);
                                }
                            @endphp
                            @if(is_array($fuelTypes))
                                {{ implode(', ', array_map('ucfirst', $fuelTypes)) }}
                            @elseif(is_string($fuelTypes))
                                {{ $fuelTypes }}
                            @endif
                            &middot; {{ $topSupplier->performance_rating }}%
                        </div>
                    </div>
                    <div class="perf-right">
                        <div class="perf-status">{{ ucfirst($topSupplier->status) }}</div>
                        <div class="perf-date">Ends {{ \Carbon\Carbon::parse($topSupplier->contract_end)->format('M d') }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Upcoming Renewals --}}
            <div class="bottom-card">
                <div class="bottom-card-header">
                    <div class="bottom-card-title">Upcoming Renewals</div>
                </div>
                @php
                    $expiringSoon = $supplier->filter(function($item) {
                        return \Carbon\Carbon::parse($item->contract_end)->diffInDays(now()) <= 30;
                    })->take(4);
                @endphp
                @forelse($expiringSoon as $expiringSupplier)
                <div class="renewal-row">
                    <div>
                        <div class="renewal-name">{{ $expiringSupplier->name }}</div>
                        <div class="renewal-date">{{ \Carbon\Carbon::parse($expiringSupplier->contract_end)->format('M d, Y') }}</div>
                    </div>
                    <span class="renewal-countdown">
                        {{ \Carbon\Carbon::parse($expiringSupplier->contract_end)->diffForHumans() }}
                    </span>
                </div>
                @empty
                <div style="padding: 32px 24px; text-align: center;">
                    <div style="font-size: 13px; color: var(--text-muted);">No upcoming renewals</div>
                </div>
                @endforelse
                <div class="renewal-summary">
                    <span class="renewal-summary-label">Total expiring soon</span>
                    <span class="renewal-summary-value">{{ $stats['expiring_soon'] ?? 0 }} suppliers</span>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ── View Modal ── --}}
<div class="view-modal-backdrop" id="viewModalBackdrop" onclick="handleViewBackdropClick(event)">
    <div class="view-modal">
        <div class="modal-header">
            <div style="display:flex;align-items:center;gap:10px;">
                <div class="modal-title">Supplier Details</div>
                <span class="modal-id" id="viewModalId"></span>
            </div>
            <button class="modal-close" onclick="closeViewModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Basic Info --}}
        <div class="view-section">
            <div class="view-section-label">Basic Information</div>
            <div class="view-grid">
                <div class="view-item">
                    <div class="view-item-label">Supplier Name</div>
                    <div class="view-item-value" id="viewName"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Contact Person</div>
                    <div class="view-item-value" id="viewContact"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Email</div>
                    <div class="view-item-value" id="viewEmail" style="font-size:13px;"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Phone</div>
                    <div class="view-item-value" id="viewPhone"></div>
                </div>
                <div class="view-item" style="grid-column: 1/-1;">
                    <div class="view-item-label">Address</div>
                    <div class="view-item-value" id="viewAddress" style="font-size:13px;"></div>
                </div>
            </div>
        </div>

        {{-- Fuel Types & Status --}}
        <div class="view-section">
            <div class="view-section-label">Supply Details</div>
            <div class="view-grid">
                <div class="view-item" style="grid-column: 1/-1;">
                    <div class="view-item-label">Fuel Types</div>
                    <div id="viewFuelTypes" style="margin-top:4px;"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Status</div>
                    <span class="status-badge-view" id="viewStatus"></span>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Payment Terms</div>
                    <div class="view-item-value" id="viewPayTerms" style="font-size:13px;"></div>
                </div>
            </div>
        </div>

        {{-- Contract & Performance --}}
        <div class="view-section">
            <div class="view-section-label">Contract & Performance</div>
            <div class="view-grid" style="margin-bottom:16px;">
                <div class="view-item">
                    <div class="view-item-label">Contract Start</div>
                    <div class="view-item-value" id="viewContractStart" style="font-size:13px;"></div>
                </div>
                <div class="view-item">
                    <div class="view-item-label">Contract End</div>
                    <div class="view-item-value" id="viewContractEnd" style="font-size:13px;"></div>
                </div>
            </div>

            {{-- Performance bar --}}
            <div class="view-perf-bar">
                <div class="view-perf-track">
                    <div class="view-perf-fill" id="viewPerfFill"></div>
                </div>
                <div class="view-perf-labels">
                    <span>Performance</span>
                    <strong id="viewPerfValue"></strong>
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="view-section">
            <div class="view-section-label">Notes</div>
            <div class="view-item-value" id="viewNotes" style="font-size:13px;line-height:1.6;font-weight:400;"></div>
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
                <div class="modal-title">Edit Supplier</div>
                <span class="modal-id" id="modalSupplierId"></span>
            </div>
            <button class="modal-close" onclick="closeEditModal()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="editSupplierForm" method="POST" action="">
            @csrf
            @method('PUT')

            {{-- Basic Information --}}
            <div class="modal-section">
                <div class="modal-section-label">Basic Information</div>
                <div class="modal-grid">
                    <div class="form-group">
                        <label class="form-label" for="edit_name">Supplier Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required placeholder="e.g. PetroSupply Inc.">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_contact_person">Contact Person</label>
                        <input type="text" name="contact_person" id="edit_contact_person" class="form-control" required placeholder="e.g. Juan dela Cruz">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_email">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required placeholder="email@example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_phone">Phone</label>
                        <input type="text" name="phone" id="edit_phone" class="form-control" required placeholder="+63 912 345 6789">
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="edit_address">Address</label>
                        <textarea name="address" id="edit_address" class="form-control" required placeholder="Full business address"></textarea>
                    </div>
                </div>
            </div>

            {{-- Fuel Types --}}
            <div class="modal-section">
                <div class="modal-section-label">Fuel Types Supplied</div>
                <div class="checkbox-row">
                    <input type="checkbox" name="fuel_types[]" value="regular" id="edit_fuel_regular" class="fuel-checkbox">
                    <label for="edit_fuel_regular" class="fuel-checkbox-label"><span class="dot"></span> Regular</label>

                    <input type="checkbox" name="fuel_types[]" value="premium" id="edit_fuel_premium" class="fuel-checkbox">
                    <label for="edit_fuel_premium" class="fuel-checkbox-label"><span class="dot"></span> Premium</label>

                    <input type="checkbox" name="fuel_types[]" value="diesel" id="edit_fuel_diesel" class="fuel-checkbox">
                    <label for="edit_fuel_diesel" class="fuel-checkbox-label"><span class="dot"></span> Diesel</label>

                    <input type="checkbox" name="fuel_types[]" value="unleaded" id="edit_fuel_unleaded" class="fuel-checkbox">
                    <label for="edit_fuel_unleaded" class="fuel-checkbox-label"><span class="dot"></span> Unleaded</label>
                </div>
            </div>

            {{-- Contract Details --}}
            <div class="modal-section">
                <div class="modal-section-label">Contract Details</div>
                <div class="modal-grid">
                    <div class="form-group">
                        <label class="form-label" for="edit_contract_start">Contract Start</label>
                        <input type="date" name="contract_start" id="edit_contract_start" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="edit_contract_end">Contract End</label>
                        <input type="date" name="contract_end" id="edit_contract_end" class="form-control" required>
                    </div>

                    <div class="form-group full">
                        <label class="form-label" for="edit_payment_terms">Payment Terms</label>
                        <input type="text" name="payment_terms" id="edit_payment_terms" class="form-control" required placeholder="e.g. Net 30, COD">
                    </div>
                </div>
            </div>

            {{-- Status & Performance --}}
            <div class="modal-section">
                <div class="modal-section-label">Status & Performance</div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Status</label>
                    <div class="status-row">
                        <input type="radio" name="status" value="active" id="edit_status_active" class="status-radio">
                        <label for="edit_status_active" class="status-radio-label active-label"><span class="dot"></span> Active</label>

                        <input type="radio" name="status" value="pending" id="edit_status_pending" class="status-radio">
                        <label for="edit_status_pending" class="status-radio-label pending-label"><span class="dot"></span> Pending</label>

                        <input type="radio" name="status" value="inactive" id="edit_status_inactive" class="status-radio">
                        <label for="edit_status_inactive" class="status-radio-label inactive-label"><span class="dot"></span> Inactive</label>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label" for="edit_performance_rating">Performance Rating <span class="optional">(optional)</span></label>
                    <div class="perf-slider-wrap">
                        <input type="range" name="performance_rating" id="edit_performance_rating"
                               class="perf-slider" min="0" max="100" step="1" value="50"
                               oninput="document.getElementById('editPerfDisplay').textContent = this.value + '%'">
                        <span class="perf-value-display" id="editPerfDisplay">50%</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="edit_notes">Notes <span class="optional">(optional)</span></label>
                    <textarea name="notes" id="edit_notes" class="form-control" placeholder="Any additional notes..."></textarea>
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
function openEditModal(s) {
    document.getElementById('modalSupplierId').textContent = '#' + s.id;
    document.getElementById('editSupplierForm').action = '/supplier/' + s.id;

    document.getElementById('edit_name').value = s.name;
    document.getElementById('edit_contact_person').value = s.contact_person;
    document.getElementById('edit_email').value = s.email;
    document.getElementById('edit_phone').value = s.phone;
    document.getElementById('edit_address').value = s.address || '';
    document.getElementById('edit_contract_start').value = s.contract_start;
    document.getElementById('edit_contract_end').value = s.contract_end;
    document.getElementById('edit_payment_terms').value = s.payment_terms || '';
    document.getElementById('edit_notes').value = s.notes || '';

    // Performance slider
    var perf = s.performance_rating || 50;
    document.getElementById('edit_performance_rating').value = perf;
    document.getElementById('editPerfDisplay').textContent = perf + '%';

    // Fuel type checkboxes
    ['regular', 'premium', 'diesel', 'unleaded'].forEach(function(type) {
        document.getElementById('edit_fuel_' + type).checked =
            Array.isArray(s.fuel_types) && s.fuel_types.indexOf(type) !== -1;
    });

    // Status radio
    var statusId = 'edit_status_' + (s.status || 'active');
    var statusEl = document.getElementById(statusId);
    if (statusEl) statusEl.checked = true;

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
function openViewModal(s) {
    document.getElementById('viewModalId').textContent = '#' + s.id;

    // Basic info
    document.getElementById('viewName').textContent = s.name;
    document.getElementById('viewContact').textContent = s.contact_person || '—';
    document.getElementById('viewEmail').innerHTML = s.email
        ? s.email
        : '<span style="color:var(--text-muted);font-weight:400;font-style:italic;">Not set</span>';
    document.getElementById('viewPhone').textContent = s.phone || '—';
    document.getElementById('viewAddress').innerHTML = s.address
        ? s.address
        : '<span style="color:var(--text-muted);font-weight:400;font-style:italic;">Not set</span>';

    // Fuel types badges
    var fuelContainer = document.getElementById('viewFuelTypes');
    fuelContainer.innerHTML = '';
    if (Array.isArray(s.fuel_types) && s.fuel_types.length > 0) {
        s.fuel_types.forEach(function(type) {
            var t = type.toLowerCase();
            var cls = 'other';
            if (t === 'regular') cls = 'regular';
            else if (t === 'premium') cls = 'premium';
            else if (t === 'diesel') cls = 'diesel';
            else if (t === 'unleaded') cls = 'unleaded';
            var badge = document.createElement('span');
            badge.className = 'fuel-badge-view ' + cls;
            badge.textContent = type.charAt(0).toUpperCase() + type.slice(1);
            fuelContainer.appendChild(badge);
        });
    } else {
        fuelContainer.innerHTML = '<span style="color:var(--text-muted);font-style:italic;font-size:13px;">None specified</span>';
    }

    // Status
    var statusEl = document.getElementById('viewStatus');
    var st = (s.status || 'active').toLowerCase();
    statusEl.className = 'status-badge-view ' + st;
    statusEl.textContent = st.charAt(0).toUpperCase() + st.slice(1);

    // Payment terms
    document.getElementById('viewPayTerms').innerHTML = s.payment_terms
        ? s.payment_terms
        : '<span style="color:var(--text-muted);font-weight:400;font-style:italic;">Not set</span>';

    // Contract dates
    document.getElementById('viewContractStart').textContent = s.contract_start || '—';
    document.getElementById('viewContractEnd').textContent = s.contract_end || '—';

    // Performance bar
    var perf = s.performance_rating || 0;
    var perfFill = document.getElementById('viewPerfFill');
    perfFill.style.width = perf + '%';
    perfFill.className = 'view-perf-fill';
    if (perf >= 80) perfFill.classList.add('high');
    else if (perf >= 60) perfFill.classList.add('medium');
    else perfFill.classList.add('low');
    document.getElementById('viewPerfValue').textContent = perf + '%';

    // Notes
    document.getElementById('viewNotes').innerHTML = s.notes
        ? s.notes.replace(/\n/g, '<br>')
        : '<span style="color:var(--text-muted);font-style:italic;">No notes</span>';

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
</script>

@endsection