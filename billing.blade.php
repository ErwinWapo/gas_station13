@extends('layout')

@section('page-title', 'Billing')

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

.billing-wrap {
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

.view-btn, .pdf-btn {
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
    background: #e8eeff;
    border-color: #bfcbff;
    color: var(--accent-3);
    text-decoration: none;
}

.pdf-btn:hover {
    background: #fff0ea;
    border-color: #fca5a5;
    color: var(--accent);
    text-decoration: none;
}

.view-btn svg, .pdf-btn svg { width: 13px; height: 13px; }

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
}

/* Pagination */
.pagination-wrap {
    padding: 16px 24px;
    border-top: 1px solid var(--surface-2);
    display: flex;
    justify-content: flex-end;
}

/* Responsive */
@media (max-width: 1100px) {
    .billing-wrap { margin-left: 0; }
    .topbar { padding: 16px 18px; }
    .page-body { padding: 20px 16px 40px; }
    .stats-row { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 640px) {
    .stats-row { grid-template-columns: 1fr; }
    .topbar-title { font-size: 18px; }
}
</style>

<div class="billing-wrap">

    {{-- ── Top Bar ── --}}
    <div class="topbar">
        <div>
            <div class="topbar-title">Billing</div>
            <div class="topbar-sub">View invoices and download receipts</div>
        </div>
    </div>

    <div class="page-body">

        {{-- ── Stats ── --}}
        @php
            $totalRevenue = $sales->sum(fn($s) => $s->total_amount ?? ($s->quantity * ($s->price_per_liter ?? 0)));
            $totalTransactions = $sales->total();
            $avgTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;
        @endphp
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon green">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">₱{{ number_format($totalRevenue, 2) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon blue">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="stat-label">Transactions</div>
                <div class="stat-value">{{ number_format($totalTransactions) }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div class="stat-label">Avg. Transaction</div>
                <div class="stat-value">₱{{ number_format($avgTransaction, 2) }}</div>
            </div>
        </div>

        {{-- ── Table ── --}}
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">Recent Transactions</div>
                @if($sales->count() > 0)
                <span class="table-count">{{ $sales->total() }} records</span>
                @endif
            </div>

            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Fuel Type</th>
                            <th>Amount</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                        <tr>
                            <td><span class="id-cell">#{{ $sale->id }}</span></td>

                            <td>
                                <span class="date-cell">
                                    {{ $sale->created_at?->format('M d, Y') ?? '—' }}
                                    @if($sale->created_at)
                                    <span style="display:block;font-size:11px;color:var(--border);">
                                        {{ $sale->created_at->format('h:i A') }}
                                    </span>
                                    @endif
                                </span>
                            </td>

                            <td>
                                @if($sale->customer_name)
                                    <span class="customer-cell">{{ $sale->customer_name }}</span>
                                @else
                                    <span class="customer-none">Walk-in</span>
                                @endif
                            </td>

                            <td>
                                @php
                                    $fuelClass = match(strtolower($sale->fuel_type ?? '')) {
                                        'regular' => 'regular',
                                        'premium' => 'premium',
                                        'diesel'  => 'diesel',
                                        default   => 'other',
                                    };
                                @endphp
                                <span class="fuel-badge {{ $fuelClass }}">{{ ucfirst($sale->fuel_type ?? '-') }}</span>
                            </td>

                            <td>
                                <span class="amount-cell">₱{{ number_format($sale->total_amount ?? ($sale->quantity * ($sale->price_per_liter ?? 0)), 2) }}</span>
                            </td>

                            <td>
                                <div class="action-group">
                                    <a href="{{ route('billing.invoice', $sale->id) }}" class="view-btn">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        View
                                    </a>
                                    <a href="{{ route('billing.invoice', $sale->id) }}?download=pdf" class="pdf-btn">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6M9 16h6M7 8h10M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z"/>
                                        </svg>
                                    </div>
                                    <div class="empty-title">No transactions yet</div>
                                    <div class="empty-sub">Transactions will appear here once sales are recorded.</div>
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
@endsection
