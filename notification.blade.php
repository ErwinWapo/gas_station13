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

.notif-wrap {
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

.topbar-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-primary {
    display: flex;
    align-items: center;
    gap: 7px;
    background: var(--ink);
    color: #fff;
    border: none;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s, transform 0.1s;
    text-decoration: none;
}

.btn-primary:hover {
    background: var(--ink-soft);
    transform: translateY(-1px);
    color: #fff;
}

.btn-primary svg { width: 14px; height: 14px; }

.btn-ghost {
    display: flex;
    align-items: center;
    gap: 7px;
    background: none;
    color: var(--text-secondary);
    border: 1px solid var(--border);
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.15s, border-color 0.15s;
}

.btn-ghost:hover {
    background: var(--surface-2);
    border-color: #c0bdb5;
}

.btn-ghost svg { width: 14px; height: 14px; }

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
.stat-card:nth-child(3)::before { background: var(--border); }
.stat-card:nth-child(4)::before { background: var(--border); }
.stat-card:nth-child(3).has-alerts::before { background: var(--accent); }
.stat-card:nth-child(4).has-alerts::before { background: var(--gold); }

.stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
}

.stat-icon.blue    { background: #e8eeff; color: var(--accent-3); }
.stat-icon.green   { background: #e8f5ef; color: var(--accent-2); }
.stat-icon.orange  { background: #fff0ea; color: var(--accent); }
.stat-icon.gold    { background: #fef3cc; color: var(--gold); }
.stat-icon.neutral { background: var(--surface-2); color: var(--text-muted); }
.stat-icon svg { width: 20px; height: 20px; }

.text-alert { color: var(--accent) !important; }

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

/* ── Notification Row ── */
.notif-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.notif-row {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 16px 24px;
    border-bottom: 1px solid var(--surface-2);
    cursor: pointer;
    transition: background 0.1s;
    position: relative;
}

.notif-row:last-child { border-bottom: none; }
.notif-row:hover { background: #fafaf8; }
.notif-row.unread { background: #f0f4ff; }
.notif-row.unread:hover { background: #e8eeff; }

/* Unread dot */
.unread-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--accent-3);
    flex-shrink: 0;
    margin-top: 6px;
}

.read-dot {
    width: 8px; height: 8px;
    flex-shrink: 0;
    margin-top: 6px;
}

/* Type icon */
.notif-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    font-size: 16px;
}

.notif-icon.critical { background: #fee2e2; }
.notif-icon.high     { background: #fff0ea; }
.notif-icon.medium   { background: #fef3cc; }
.notif-icon.low      { background: #e8eeff; }
.notif-icon.default  { background: var(--surface-2); }

/* Content */
.notif-content {
    flex: 1;
    min-width: 0;
}

.notif-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 3px;
}

.notif-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--ink);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.notif-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.priority-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 8px;
    border-radius: 20px;
    white-space: nowrap;
}

.priority-badge::before {
    content: '';
    width: 5px; height: 5px;
    border-radius: 50%;
    display: inline-block;
}

.priority-badge.critical { background: #fee2e2; color: #b91c1c; }
.priority-badge.critical::before { background: #ef4444; }
.priority-badge.high     { background: #fff0ea; color: var(--accent); }
.priority-badge.high::before     { background: var(--accent); }
.priority-badge.medium   { background: #fef3cc; color: #b45309; }
.priority-badge.medium::before   { background: #f59e0b; }
.priority-badge.low      { background: #e8eeff; color: var(--accent-3); }
.priority-badge.low::before      { background: var(--accent-3); }

.notif-date {
    font-size: 11.5px;
    color: var(--text-muted);
    white-space: nowrap;
}

.notif-message {
    font-size: 12.5px;
    color: var(--text-secondary);
    line-height: 1.5;
}

.notif-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 8px;
}

.notif-tag {
    font-size: 11px;
    background: var(--surface-2);
    border: 1px solid var(--border);
    color: var(--text-secondary);
    padding: 2px 8px;
    border-radius: 4px;
}

.mark-read-hint {
    font-size: 11px;
    color: var(--accent-3);
    margin-top: 6px;
    display: flex;
    align-items: center;
    gap: 4px;
}

.mark-read-hint svg { width: 11px; height: 11px; }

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
}

/* Pagination */
.pagination-wrap {
    padding: 16px 24px;
    border-top: 1px solid var(--surface-2);
    display: flex;
    justify-content: flex-end;
}

/* Responsive */
@media (max-width: 1200px) {
    .stats-row { grid-template-columns: repeat(2, 1fr); }
}

@media (max-width: 1100px) {
    .notif-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
}

@media (max-width: 640px) {
    .stats-row { grid-template-columns: 1fr 1fr; }
    .topbar-actions { gap: 6px; }
    .btn-ghost span { display: none; }
    .notif-top { flex-wrap: wrap; }
}
</style>

<div class="notif-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">Notifications</div>
            <div class="topbar-sub">System alerts and important updates</div>
        </div>
        <div class="topbar-actions">
            <button class="btn-ghost" onclick="markAllAsRead()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Mark all read</span>
            </button>
            <button class="btn-primary" onclick="clearAllNotifications()">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                <span>Clear all</span>
            </button>
        </div>
    </div>

    <div class="page-body">

        {{-- ── Stats ── --}}
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <div class="stat-label">Total</div>
                <div class="stat-value">{{ $notifications->total() }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="stat-label">Unread</div>
                <div class="stat-value">{{ $unreadCount }}</div>
            </div>

            @php
                $highPriorityCount = $notifications->whereIn('priority', ['high', 'critical'])->count();
                $fuelAlertCount    = $notifications->where('type', 'fuel_low')->count();
            @endphp

            <div class="stat-card {{ $highPriorityCount > 0 ? 'has-alerts' : '' }}">
                <div class="stat-icon {{ $highPriorityCount > 0 ? 'orange' : 'neutral' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                </div>
                <div class="stat-label">High Priority</div>
                <div class="stat-value {{ $highPriorityCount > 0 ? 'text-alert' : '' }}">{{ $highPriorityCount }}</div>
            </div>

            <div class="stat-card {{ $fuelAlertCount > 0 ? 'has-alerts' : '' }}">
                <div class="stat-icon {{ $fuelAlertCount > 0 ? 'gold' : 'neutral' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                    </svg>
                </div>
                <div class="stat-label">Fuel Alerts</div>
                <div class="stat-value">{{ $fuelAlertCount }}</div>
            </div>
        </div>

        {{-- ── Notifications List ── --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">All Notifications</div>
                @if($notifications->count() > 0)
                <span class="table-count">{{ $notifications->total() }} records</span>
                @endif
            </div>

            @if($notifications->count() > 0)
            <ul class="notif-list">
                @foreach($notifications as $notification)
                @php
                    $priority = $notification->priority ?? 'low';
                    $iconClass = match($priority) {
                        'critical' => 'critical',
                        'high'     => 'high',
                        'medium'   => 'medium',
                        default    => 'low',
                    };
                @endphp
                <li class="notif-row {{ !$notification->is_read ? 'unread' : '' }}"
                    onclick="markAsRead({{ $notification->id }})">

                    {{-- Unread indicator --}}
                    @if(!$notification->is_read)
                        <div class="unread-dot"></div>
                    @else
                        <div class="read-dot"></div>
                    @endif

                    {{-- Type icon --}}
                    <div class="notif-icon {{ $iconClass }}">
                        {{ $notification->type_icon }}
                    </div>

                    {{-- Content --}}
                    <div class="notif-content">
                        <div class="notif-top">
                            <span class="notif-title">{{ $notification->title }}</span>
                            <div class="notif-meta">
                                @if(in_array($priority, ['critical', 'high', 'medium']))
                                <span class="priority-badge {{ $priority }}">{{ ucfirst($priority) }}</span>
                                @endif
                                <span class="notif-date">
                                    {{ $notification->created_at->format('M d, Y') }}
                                    <span style="display:block;font-size:10.5px;color:var(--border);text-align:right;">
                                        {{ $notification->created_at->format('h:i A') }}
                                    </span>
                                </span>
                            </div>
                        </div>

                        <p class="notif-message">{{ $notification->message }}</p>

                        {{-- Related entity link --}}
                        @if($notification->notifiable_type && $notification->related_url)
                        <div class="notif-tags" style="margin-top: 6px;">
                            <a href="{{ $notification->related_url }}" 
                               class="notif-tag" 
                               style="color: var(--accent-3); text-decoration: none; border-color: var(--accent-3); cursor: pointer;"
                               onclick="event.stopPropagation();">
                                🔗 View {{ $notification->related_label }}
                            </a>
                        </div>
                        @endif

                        @if($notification->data)
                        <div class="notif-tags">
                            @foreach($notification->data as $key => $value)
                            <span class="notif-tag">{{ $key }}: {{ is_array($value) ? json_encode($value) : $value }}</span>
                            @endforeach
                        </div>
                        @endif

                        @if(!$notification->is_read)
                        <div class="mark-read-hint">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Click to mark as read
                        </div>
                        @endif
                    </div>
                </li>
                @endforeach
            </ul>

            {{-- Pagination --}}
            @if($notifications instanceof \Illuminate\Pagination\LengthAwarePaginator && $notifications->hasPages())
            <div class="pagination-wrap">
                {{ $notifications->links() }}
            </div>
            @endif

            @else
            <div class="empty-state">
                <div class="empty-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="empty-title">All caught up!</div>
                <div class="empty-sub">You don't have any notifications at the moment.</div>
            </div>
            @endif
        </div>

    </div>
</div>

<script>
function markAsRead(notificationId) {
    fetch(`/notification/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
    }).then(response => {
        if (response.ok) location.reload();
    });
}

function markAllAsRead() {
    fetch('/notification/read-all', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
    }).then(response => {
        if (response.ok) location.reload();
    });
}

function clearAllNotifications() {
    if (confirm('Clear all notifications? This cannot be undone.')) {
        fetch('/notification/clear-all', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
        }).then(response => {
            if (response.ok) location.reload();
        });
    }
}
</script>

@endsection