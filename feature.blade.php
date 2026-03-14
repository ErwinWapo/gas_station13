@extends('layout')

@section('page-title', 'System Feature Module')
@section('page-description', 'The system includes a Backup and Recovery Module, Search and Filter Module, and Export and Import Module')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

.system-wrap {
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

.stat-card:nth-child(1)::before { background: var(--accent-3); }
.stat-card:nth-child(2)::before { background: var(--accent-2); }
.stat-card:nth-child(3)::before { background: #7c3aed; }
.stat-card:nth-child(4)::before { background: var(--accent); }

.stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
    font-size: 16px;
}

.stat-icon.blue   { background: #e8eeff; color: var(--accent-3); }
.stat-icon.green  { background: #e8f5ef; color: var(--accent-2); }
.stat-icon.purple { background: #f3e8ff; color: #7c3aed; }
.stat-icon.orange { background: #fff0ea; color: var(--accent); }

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

/* ── Feature Cards Grid ── */
.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}

.feature-card {
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 28px;
    position: relative;
    overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
}

.feature-card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.07);
    transform: translateY(-2px);
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    border-radius: 16px 16px 0 0;
}

.feature-card.red::before    { background: var(--accent); }
.feature-card.green::before  { background: var(--accent-2); }
.feature-card.blue::before   { background: var(--accent-3); }

.feature-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 16px;
}

.feature-icon {
    width: 46px; height: 46px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
}

.feature-icon.red    { background: #fff0ea; color: var(--accent); }
.feature-icon.green  { background: #e8f5ef; color: var(--accent-2); }
.feature-icon.blue   { background: #e8eeff; color: var(--accent-3); }

.feature-title {
    font-family: 'Syne', sans-serif;
    font-size: 15px;
    font-weight: 700;
    color: var(--ink);
    margin-bottom: 2px;
}

.feature-subtitle {
    font-size: 11.5px;
    color: var(--text-muted);
}

.feature-desc {
    font-size: 13px;
    color: var(--text-secondary);
    line-height: 1.6;
    margin-bottom: 18px;
}

.feature-list {
    list-style: none;
    margin: 0 0 20px;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.feature-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
    color: var(--text-secondary);
}

.feature-list li i {
    width: 16px;
    text-align: center;
    color: var(--accent-3);
    font-size: 12px;
}

.feature-actions {
    display: flex;
    gap: 10px;
}

.btn-feature-primary {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    background: var(--ink);
    color: #fff;
    border: none;
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s, transform 0.1s;
}

.btn-feature-primary:hover {
    background: var(--ink-soft);
    transform: translateY(-1px);
}

.btn-feature-ghost {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    background: none;
    color: var(--text-secondary);
    border: 1px solid var(--border);
    padding: 9px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s;
}

.btn-feature-ghost:hover {
    background: var(--surface-2);
    border-color: #c0bdb5;
}

/* ── Table Card (Quick Actions + Activity) ── */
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
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-card-title i {
    font-size: 13px;
    color: var(--text-muted);
}

/* ── Quick Actions Grid ── */
.quick-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
}

.quick-action {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px 24px;
    border-right: 1px solid var(--surface-2);
    text-decoration: none;
    transition: background 0.1s;
}

.quick-action:last-child { border-right: none; }
.quick-action:hover { background: #fafaf8; text-decoration: none; }

.quick-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
    transition: transform 0.15s;
}

.quick-action:hover .quick-icon { transform: scale(1.08); }

.quick-icon.blue   { background: #e8eeff; color: var(--accent-3); }
.quick-icon.green  { background: #e8f5ef; color: var(--accent-2); }
.quick-icon.purple { background: #f3e8ff; color: #7c3aed; }
.quick-icon.orange { background: #fff0ea; color: var(--accent); }

.quick-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 2px;
}

.quick-sub {
    font-size: 11.5px;
    color: var(--text-muted);
}

/* ── Activity List ── */
.activity-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.activity-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 24px;
    border-bottom: 1px solid var(--surface-2);
    transition: background 0.1s;
}

.activity-row:last-child { border-bottom: none; }
.activity-row:hover { background: #fafaf8; }

.activity-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.activity-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.activity-icon.green  { background: #e8f5ef; color: var(--accent-2); }
.activity-icon.blue   { background: #e8eeff; color: var(--accent-3); }
.activity-icon.purple { background: #f3e8ff; color: #7c3aed; }

.activity-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    margin-bottom: 2px;
}

.activity-desc {
    font-size: 12px;
    color: var(--text-muted);
}

.activity-right {
    text-align: right;
    flex-shrink: 0;
}

.activity-time {
    font-size: 12px;
    color: var(--text-muted);
    margin-bottom: 5px;
}

.activity-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 9px;
    border-radius: 20px;
}

.activity-badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    display: inline-block;
}

.activity-badge.success    { background: #e8f5ef; color: var(--accent-2); }
.activity-badge.success::before    { background: #10b981; }
.activity-badge.completed  { background: #e8eeff; color: var(--accent-3); }
.activity-badge.completed::before  { background: var(--accent-3); }
.activity-badge.processing { background: #f3e8ff; color: #7c3aed; }
.activity-badge.processing::before { background: #7c3aed; }

/* ── Toast Notification ── */
.toast {
    position: fixed;
    top: 24px;
    right: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    background: #fff;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 14px 18px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    z-index: 999;
    max-width: 360px;
    animation: toast-in 0.25s ease;
}

@keyframes toast-in {
    from { opacity: 0; transform: translateY(-10px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}

.toast-icon {
    width: 34px; height: 34px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
}

.toast-icon.success { background: #e8f5ef; color: var(--accent-2); }
.toast-icon.info    { background: #e8eeff; color: var(--accent-3); }

.toast-body { flex: 1; }
.toast-title { font-size: 13px; font-weight: 600; color: var(--ink); }
.toast-sub   { font-size: 11.5px; color: var(--text-muted); margin-top: 1px; }

.toast-close {
    background: none;
    border: none;
    color: var(--text-muted);
    cursor: pointer;
    font-size: 14px;
    padding: 2px;
    display: flex;
}

.toast-close:hover { color: var(--ink); }

/* Responsive */
@media (max-width: 1200px) {
    .stats-row    { grid-template-columns: repeat(2, 1fr); }
    .features-grid { grid-template-columns: 1fr 1fr; }
    .quick-grid   { grid-template-columns: 1fr 1fr; }
    .quick-action:nth-child(2) { border-right: none; }
    .quick-action:nth-child(1),
    .quick-action:nth-child(2) { border-bottom: 1px solid var(--surface-2); }
}

@media (max-width: 1100px) {
    .system-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
}

@media (max-width: 768px) {
    .features-grid { grid-template-columns: 1fr; }
    .stats-row { grid-template-columns: 1fr 1fr; }
    .quick-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 480px) {
    .stats-row { grid-template-columns: 1fr; }
    .quick-grid { grid-template-columns: 1fr; }
    .quick-action { border-right: none; border-bottom: 1px solid var(--surface-2); }
}
</style>

<div class="system-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">System Feature Module</div>
            <div class="topbar-sub">Backup & recovery, search & filter, and export/import capabilities</div>
        </div>
    </div>

    <div class="page-body">

        {{-- ── Stats Row ── --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-database"></i></div>
                <div class="stat-label">Total Backups</div>
                <div class="stat-value">{{ $totalBackups ?? '—' }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-search"></i></div>
                <div class="stat-label">Searches Today</div>
                <div class="stat-value">{{ $searchesToday ?? '—' }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-file-export"></i></div>
                <div class="stat-label">Exports This Month</div>
                <div class="stat-value">{{ $exportsThisMonth ?? '—' }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-shield-alt"></i></div>
                <div class="stat-label">System Uptime</div>
                <div class="stat-value">{{ $systemUptime ?? '—' }}</div>
            </div>
        </div>

        {{-- ── Feature Cards ── --}}
        <div class="features-grid">

            {{-- Backup & Recovery --}}
            <div class="feature-card red">
                <div class="feature-header">
                    <div class="feature-icon red"><i class="fas fa-database"></i></div>
                    <div>
                        <div class="feature-title">Backup & Recovery Module</div>
                        <div class="feature-subtitle">Data protection and system recovery</div>
                    </div>
                </div>
                <p class="feature-desc">
                    Ensures data protection through scheduled backups and recovery options in case of system failure.
                </p>
                <ul class="feature-list">
                    <li><i class="fas fa-calendar-check"></i> Automated scheduled backups</li>
                    <li><i class="fas fa-cloud-upload-alt"></i> Cloud storage integration</li>
                    <li><i class="fas fa-history"></i> Point-in-time recovery</li>
                    <li><i class="fas fa-shield-alt"></i> Encryption and security</li>
                </ul>
                <div class="feature-actions">
                    <button class="btn-feature-primary btn" data-action="Run Backup" data-feature="Backup & Recovery">
                        <i class="fas fa-play-circle"></i> Run Backup
                    </button>
                    <button class="btn-feature-ghost btn" data-action="Configure" data-feature="Backup & Recovery">
                        <i class="fas fa-cog"></i> Configure
                    </button>
                </div>
            </div>

            {{-- Search & Filter --}}
            <div class="feature-card green">
                <div class="feature-header">
                    <div class="feature-icon green"><i class="fas fa-search"></i></div>
                    <div>
                        <div class="feature-title">Search & Filter Module</div>
                        <div class="feature-subtitle">Efficient data retrieval</div>
                    </div>
                </div>
                <p class="feature-desc">
                    Provides advanced search and filtering tools for quick access to transactions, inventory items, and supplier records.
                </p>
                <ul class="feature-list">
                    <li><i class="fas fa-filter"></i> Multi-criteria filtering</li>
                    <li><i class="fas fa-search-plus"></i> Advanced full-text search</li>
                    <li><i class="fas fa-save"></i> Save search queries</li>
                    <li><i class="fas fa-bolt"></i> Real-time search results</li>
                </ul>
                <div class="feature-actions">
                    <button class="btn-feature-primary btn" data-action="Advanced Search" data-feature="Search & Filter">
                        <i class="fas fa-search"></i> Advanced Search
                    </button>
                    <button class="btn-feature-ghost btn" data-action="Filter Builder" data-feature="Search & Filter">
                        <i class="fas fa-sliders-h"></i> Filter Builder
                    </button>
                </div>
            </div>

            {{-- Export & Import --}}
            <div class="feature-card blue">
                <div class="feature-header">
                    <div class="feature-icon blue"><i class="fas fa-file-export"></i></div>
                    <div>
                        <div class="feature-title">Export & Import Module</div>
                        <div class="feature-subtitle">Bulk data management</div>
                    </div>
                </div>
                <p class="feature-desc">
                    Allows users to export data to formats such as Excel or PDF for reporting and import files for bulk updates and efficient data management.
                </p>
                <ul class="feature-list">
                    <li><i class="fas fa-file-excel"></i> Excel export / import</li>
                    <li><i class="fas fa-file-pdf"></i> PDF report generation</li>
                    <li><i class="fas fa-file-csv"></i> CSV data exchange</li>
                    <li><i class="fas fa-tasks"></i> Bulk update operations</li>
                </ul>
                <div class="feature-actions">
                    <button class="btn-feature-primary btn" data-action="Export Data" data-feature="Export & Import">
                        <i class="fas fa-download"></i> Export Data
                    </button>
                    <button class="btn-feature-ghost btn" data-action="Import Data" data-feature="Export & Import">
                        <i class="fas fa-upload"></i> Import Data
                    </button>
                </div>
            </div>
        </div>

        {{-- ── Quick Actions ── --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">
                    <i class="fas fa-bolt"></i>
                    Quick Actions
                </div>
            </div>
            <div class="quick-grid">
                <a href="{{ route('system.features.backup.schedule') }}" class="quick-action">
                    <div class="quick-icon blue"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="quick-title">Schedule Backup</div>
                        <div class="quick-sub">Configure automated backup</div>
                    </div>
                </a>
                <a href="{{ route('reports.index') }}" class="quick-action">
                    <div class="quick-icon green"><i class="fas fa-search-dollar"></i></div>
                    <div>
                        <div class="quick-title">Search Transactions</div>
                        <div class="quick-sub">Find specific transactions</div>
                    </div>
                </a>
                <a href="{{ route('reports.export') }}" class="quick-action">
                    <div class="quick-icon purple"><i class="fas fa-file-excel"></i></div>
                    <div>
                        <div class="quick-title">Monthly Report</div>
                        <div class="quick-sub">Export monthly sales report</div>
                    </div>
                </a>
                <a href="{{ route('supplier.index') }}" class="quick-action">
                    <div class="quick-icon orange"><i class="fas fa-user-check"></i></div>
                    <div>
                        <div class="quick-title">Filter Suppliers</div>
                        <div class="quick-sub">Filter active suppliers</div>
                    </div>
                </a>
            </div>
        </div>

        {{-- ── Recent Activity ── --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">
                    <i class="fas fa-history"></i>
                    Recent System Activity
                </div>
                @if(isset($recentActivity) && $recentActivity->count() > 0)
                <span style="font-size:12px;color:var(--text-muted);background:var(--surface-2);border:1px solid var(--border);padding:4px 10px;border-radius:20px;">{{ $recentActivity->count() }} records</span>
                @endif
            </div>

            @if(isset($recentActivity) && $recentActivity->count() > 0)
            <ul class="activity-list">
                @foreach($recentActivity as $activity)
                <li class="activity-row">
                    <div class="activity-left">
                        <div class="activity-icon {{ $activity->icon_color ?? 'blue' }}">
                            <i class="fas fa-{{ $activity->icon ?? 'circle' }}"></i>
                        </div>
                        <div>
                            <div class="activity-title">{{ $activity->title }}</div>
                            <div class="activity-desc">{{ $activity->description }}</div>
                        </div>
                    </div>
                    <div class="activity-right">
                        <div class="activity-time">{{ $activity->created_at->diffForHumans() }}</div>
                        <span class="activity-badge {{ $activity->status_class ?? 'completed' }}">{{ ucfirst($activity->status ?? 'Completed') }}</span>
                    </div>
                </li>
                @endforeach
            </ul>
            @else
            <div style="text-align:center;padding:48px 24px;">
                <div style="width:48px;height:48px;margin:0 auto 14px;background:var(--surface-2);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-history" style="color:var(--text-muted);font-size:18px;opacity:0.5;"></i>
                </div>
                <div style="font-family:'Syne',sans-serif;font-size:15px;font-weight:700;color:var(--ink);margin-bottom:5px;">No activity yet</div>
                <div style="font-size:13px;color:var(--text-muted);">System activity will appear here once actions are performed.</div>
            </div>
            @endif
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Button loading + toast ──
    document.querySelectorAll('.btn[data-action]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const action  = this.dataset.action;
            const feature = this.dataset.feature;
            const original = this.innerHTML;

            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            this.disabled = true;

            setTimeout(() => {
                this.innerHTML = original;
                this.disabled = false;
                showToast(action + ' initiated', feature, 'success');
            }, 1500);
        });
    });

    // ── Toast ──
    function showToast(title, sub, type) {
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `
            <div class="toast-icon ${type}"><i class="fas fa-check"></i></div>
            <div class="toast-body">
                <div class="toast-title">${title}</div>
                <div class="toast-sub">${sub}</div>
            </div>
            <button class="toast-close" onclick="this.closest('.toast').remove()">
                <i class="fas fa-times"></i>
            </button>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    }

});
</script>

@endsection