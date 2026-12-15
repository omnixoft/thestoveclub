@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --primary: #008060;
        --primary-dark: #004c3f;
        --bg: #f4f6f8;
        --surface: #ffffff;
        --border: #e3e5e8;
        --text: #1a1c1e;
        --muted: #6d7175;
    }

    .content-body {
        background-color: var(--bg) !important;
        padding-top: 7.5rem !important;
        padding-bottom: 24px !important;
        padding-left: 15px !important;
        padding-right: 15px !important;
        font-family: 'Inter', sans-serif;
        color: var(--text);
        min-height: 100vh;
    }

    @media only screen and (max-width: 74.9375rem) {
        .content-body {
            padding-top: 6.5rem !important;
        }
    }

    @media only screen and (max-width: 47.9375rem) {
        .content-body {
            padding-top: 5.5rem !important;
        }
    }

    /* Page Header — keep clear of fixed admin header */
    .dash-header {
        background: linear-gradient(135deg, #004c3f 0%, #008060 100%);
        border-radius: 16px;
        padding: 28px 28px 24px;
        color: #fff;
        margin-top: 24px !important;
        margin-bottom: 24px;
        position: relative;
        overflow: visible;
    }
    .dash-header::after {
        content: '';
        position: absolute;
        right: -40px;
        top: -40px;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.06);
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
    }
    .dash-header > * {
        position: relative;
        z-index: 1;
    }
    .dash-header h1 {
        font-size: 1.5rem !important;
        font-weight: 800 !important;
        margin: 0 0 6px 0 !important;
        padding-top: 4px;
        letter-spacing: -0.5px;
        line-height: 1.4 !important;
        color: #fff !important;
        display: block;
    }
    .dash-header p {
        margin: 6px 0 0;
        opacity: 0.85;
        font-size: 0.875rem;
    }
    .store-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
        border-radius: 50px;
        padding: 5px 14px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 12px;
    }
    .store-status-pill .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4ade80;
    }
    .store-status-pill.closed .dot { background: #f87171; }

    /* Clock */
    .clock-box {
        background: rgba(255,255,255,0.12);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 12px;
        padding: 10px 18px;
        text-align: right;
        backdrop-filter: blur(4px);
    }
    #current-time {
        font-size: 1.1rem;
        font-weight: 800;
        line-height: 1.1;
        color: #fff;
    }
    #current-date {
        font-size: 11px;
        opacity: 0.8;
        margin-top: 2px;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    /* Cards */
    .shopify-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 1px 4px rgba(0,0,0,0.04);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .card-header-s {
        padding: 16px 22px;
        border-bottom: 1px solid var(--border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .card-header-s h6 {
        margin: 0;
        font-weight: 700;
        font-size: 14px;
    }

    /* KPI Grid */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }
    .kpi-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px 22px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        transition: box-shadow 0.2s, transform 0.2s;
    }
    .kpi-card:hover {
        box-shadow: 0 6px 20px rgba(0,0,0,0.07);
        transform: translateY(-2px);
    }
    .kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .kpi-icon.green  { background: #e3f5ef; color: var(--primary); }
    .kpi-icon.blue   { background: #e8f0fe; color: #1a73e8; }
    .kpi-icon.orange { background: #fff3e0; color: #e65100; }
    .kpi-icon.purple { background: #f3e8ff; color: #7c3aed; }
    .kpi-icon.red    { background: #fee2e2; color: #dc2626; }
    .kpi-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .kpi-value {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--text);
        margin-top: 4px;
        line-height: 1.2;
    }
    .kpi-sub {
        font-size: 11px;
        color: var(--muted);
        margin-top: 3px;
    }

    /* Mini list cards */
    .mini-list-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 18px 20px;
        margin-bottom: 14px;
    }
    .mini-list-card .list-title {
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .mini-list-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 7px 0;
        border-bottom: 1px solid #f0f1f3;
        font-size: 13px;
    }
    .mini-list-row:last-child { border-bottom: none; }

    /* Table */
    .table-s { width: 100%; margin-bottom: 0; }
    .table-s thead th {
        background: #f9fafb;
        padding: 11px 22px;
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        border-bottom: 1px solid var(--border);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }
    .table-s tbody td {
        padding: 13px 22px;
        font-size: 13px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f1f3;
    }
    .table-s tbody tr:last-child td { border-bottom: none; }
    .table-s tbody tr:hover { background: #fafbfc; }

    /* Status badges */
    .badge-s {
        padding: 4px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
        white-space: nowrap;
    }
    .badge-delivered  { background: #e3f5ef; color: #005d46; }
    .badge-pending    { background: #fff8e1; color: #b45309; }
    .badge-cancelled  { background: #fee2e2; color: #b91c1c; }
    .badge-dispatched { background: #e8f0fe; color: #1a56db; }
    .badge-default    { background: #f1f2f4; color: #4b5563; }

    /* Location tags */
    .location-tag {
        background: #f9fafb;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 1px solid transparent;
        transition: border-color 0.15s;
    }
    .location-tag:hover { border-color: var(--border); background: #fff; }

    /* Channel card */
    .channel-card {
        background: linear-gradient(160deg, #004c3f, #008060);
        color: #fff;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
    }
    .channel-card h6 { color: #fff; font-weight: 700; margin-bottom: 18px; }

    .btn-dash {
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        padding: 7px 16px;
    }
    .btn-manage {
        background: #1a1c1e;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 11px;
        font-weight: 600;
        width: 100%;
        transition: background 0.15s;
    }
    .btn-manage:hover { background: #333; color: #fff; }

    @media (max-width: 767px) {
        .dash-header { padding: 20px; }
        .clock-box { margin-top: 16px; text-align: left; }
    }
</style>

<div class="content-body" style="padding-top: 7.5rem !important;">
    <div class="container-fluid px-3 px-md-4" style="padding-top: 1.5rem !important;">

        {{-- Header Banner --}}
        <div class="dash-header" style="margin-top: 12px;">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <h1 style="margin-top: 0; padding-top: 0; line-height: 1.4; color: #fff;">{{ $restaurant->name ?? 'Restaurant Dashboard' }}</h1>
                    <p>Performance overview across <strong>{{ $total_branches }}</strong> {{ Str::plural('branch', $total_branches) }}</p>
                    <div class="store-status-pill {{ ($restaurant?->is_closed || ($restaurant?->off_until && \Carbon\Carbon::parse($restaurant->off_until)->isFuture())) ? 'closed' : '' }}">
                        <span class="dot"></span>
                        @if($restaurant?->is_closed || ($restaurant?->off_until && \Carbon\Carbon::parse($restaurant->off_until)->isFuture()))
                            Store Closed
                            @if($restaurant?->close_reason)
                                &nbsp;·&nbsp; {{ \Illuminate\Support\Str::limit($restaurant->close_reason, 40) }}
                            @endif
                        @else
                            Store Open
                            @if($restaurant?->opening_time && $restaurant?->closing_time)
                                &nbsp;·&nbsp; {{ date('g:i A', strtotime($restaurant->opening_time)) }} – {{ date('g:i A', strtotime($restaurant->closing_time)) }}
                            @endif
                        @endif
                    </div>
                </div>
                <div class="col-md-5 mt-3 mt-md-0">
                    <div class="d-flex align-items-center justify-content-md-end gap-2 flex-wrap">
                        <div class="clock-box">
                            <div id="current-time">--:--:--</div>
                            <div id="current-date">Loading...</div>
                        </div>
                        <button type="button" class="btn btn-light btn-dash d-flex align-items-center gap-2"
                            data-bs-toggle="modal" data-bs-target="#storeStatusModal">
                            <i class="fas fa-clock text-warning"></i> Manage Status
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Store Status Modal --}}
        <div class="modal fade" id="storeStatusModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Store Availability</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('update.user') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="edit_id" value="{{ $user->id }}">
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-check form-switch p-3 bg-dark text-white rounded-3 d-flex align-items-center justify-content-between">
                                        <label class="form-check-label fw-bold mb-0" for="is_closed">Close Website / Store</label>
                                        <input class="form-check-input ms-0" style="width: 45px; height: 22px;"
                                            type="checkbox" name="is_closed" id="is_closed" value="1"
                                            {{ $restaurant?->is_closed ? 'checked' : '' }}>
                                    </div>
                                    <small class="text-muted">On karne se website closed page dikhegi.</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Opening Time</label>
                                    <input type="time" name="opening_time" class="form-control" value="{{ $restaurant?->opening_time }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Closing Time</label>
                                    <input type="time" name="closing_time" class="form-control" value="{{ $restaurant?->closing_time }}">
                                </div>

                                <div class="col-12">
                                    <hr class="my-1">
                                    <label class="form-label small fw-bold mb-0">Closed Period (Days)</label>
                                    <small class="text-muted d-block mb-2">Example: Friday se Monday tak — From &amp; Until date select karein</small>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Closed From</label>
                                    <input type="date" name="closed_from" id="closed_from_input" class="form-control"
                                        value="{{ $restaurant?->closed_from }}" min="{{ date('Y-m-d') }}">
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between">
                                        <label class="form-label small fw-bold">Closed Until</label>
                                        <a href="javascript:void(0)"
                                            onclick="document.getElementById('closed_from_input').value=''; document.getElementById('off_until_input').value=''; document.getElementById('close_reason_input').value='';"
                                            class="text-danger small fw-bold text-decoration-none">
                                            <i class="fas fa-times-circle"></i> Clear
                                        </a>
                                    </div>
                                    <input type="date" name="off_until" id="off_until_input" class="form-control"
                                        value="{{ $restaurant?->off_until }}" min="{{ date('Y-m-d') }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label small fw-bold">Close Reason</label>
                                    <textarea name="close_reason" id="close_reason_input" class="form-control" rows="3"
                                        placeholder="e.g. Closed for Eid holidays / Kitchen renovation / Private event">{{ $restaurant?->close_reason }}</textarea>
                                    <small class="text-muted">Yeh reason customers ko closed page par dikhega.</small>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary px-4" style="background-color: #008060; border: none;">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Primary KPIs --}}
        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-icon green"><i class="bi bi-wallet2"></i></div>
                <div>
                    <div class="kpi-label">Total Revenue</div>
                    <div class="kpi-value">Rs {{ number_format($total_revenue) }}</div>
                    <div class="kpi-sub">Delivered orders only</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon blue"><i class="bi bi-receipt"></i></div>
                <div>
                    <div class="kpi-label">Avg. Order Value</div>
                    <div class="kpi-value">Rs {{ number_format($avg_order_value) }}</div>
                    <div class="kpi-sub">Per delivered order</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon orange"><i class="bi bi-box-seam"></i></div>
                <div>
                    <div class="kpi-label">Products</div>
                    <div class="kpi-value">{{ $total_products }}</div>
                    <div class="kpi-sub">{{ $total_categories }} categories</div>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon purple"><i class="bi bi-shop"></i></div>
                <div>
                    <div class="kpi-label">Branches</div>
                    <div class="kpi-value">{{ $total_branches }}</div>
                    <div class="kpi-sub">{{ $total_cities }} cities · {{ $total_areas }} areas</div>
                </div>
            </div>
            @if($total_loss > 0)
            <div class="kpi-card">
                <div class="kpi-icon red"><i class="bi bi-x-circle"></i></div>
                <div>
                    <div class="kpi-label">Cancelled Loss</div>
                    <div class="kpi-value">Rs {{ number_format($total_loss) }}</div>
                    <div class="kpi-sub">Cancelled orders value</div>
                </div>
            </div>
            @endif
        </div>

        <div class="row">
            <div class="col-lg-8">
                {{-- Revenue Chart --}}
                <div class="shopify-card">
                    <div class="card-header-s">
                        <h6><i class="bi bi-graph-up me-2 text-success"></i>Revenue Analysis</h6>
                        <span class="badge bg-light text-muted border small">Last 7 Days</span>
                    </div>
                    <div class="p-4">
                        <canvas id="shopifyChart" style="height: 300px;"></canvas>
                    </div>
                </div>

                {{-- Branch & Area Sales --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="mini-list-card mb-0 h-100">
                            <div class="list-title"><i class="bi bi-shop text-success"></i> Branch Wise Sales</div>
                            @forelse($branchSales as $sale)
                            <div class="mini-list-row">
                                <span class="text-muted">{{ $sale->branch?->name ?? 'Main' }}</span>
                                <span class="fw-bold text-success">Rs {{ number_format($sale->total_revenue) }}</span>
                            </div>
                            @empty
                            <div class="text-muted small">No sales data yet</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mini-list-card mb-0 h-100">
                            <div class="list-title"><i class="bi bi-geo-alt text-primary"></i> Area Wise Sales</div>
                            @forelse($areaSales as $sale)
                            <div class="mini-list-row">
                                <span class="text-muted">{{ $sale->area?->name ?? 'Unknown' }}</span>
                                <span class="fw-bold text-primary">Rs {{ number_format($sale->total_revenue) }}</span>
                            </div>
                            @empty
                            <div class="text-muted small">No sales data yet</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Recent Orders --}}
                <div class="shopify-card">
                    <div class="card-header-s">
                        <h6><i class="bi bi-clock-history me-2"></i>Recent Orders</h6>
                        <a href="{{ route('order.home') }}" class="btn btn-sm btn-light border btn-dash">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table-s">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Branch</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_orders as $order)
                                @php
                                    $status = strtolower($order->order_status ?? 'pending');
                                    $badgeClass = match($status) {
                                        'delivered'  => 'badge-delivered',
                                        'pending'    => 'badge-pending',
                                        'cancelled'  => 'badge-cancelled',
                                        'dispatched' => 'badge-dispatched',
                                        default      => 'badge-default',
                                    };
                                @endphp
                                <tr>
                                    <td class="fw-bold text-primary">#{{ $order->id }}</td>
                                    <td class="text-muted small">{{ $order->created_at?->timezone('Asia/Karachi')->format('d M Y, h:i A') }}</td>
                                    <td>{{ $order->branch?->name ?? 'Main Branch' }}</td>
                                    <td class="fw-bold">Rs {{ number_format($order->total_amount) }}</td>
                                    <td><span class="badge-s {{ $badgeClass }}">{{ $order->order_status ?? 'pending' }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center p-5 text-muted">No orders found for this period.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                {{-- Menu Categories --}}
                <div class="shopify-card text-center p-4 mb-3">
                    <div class="kpi-icon green mx-auto mb-3" style="width:56px;height:56px;font-size:24px;">
                        <i class="bi bi-grid-3x3-gap"></i>
                    </div>
                    <div class="kpi-label mb-1">Menu Categories</div>
                    <div style="font-size:2rem;font-weight:800;">{{ $total_categories }}</div>
                    <p class="text-muted small mb-3">Active groups in menu</p>
                    <a href="{{ route('Category.home') }}" class="btn-manage d-block text-decoration-none text-center">
                        Manage Menu
                    </a>
                </div>

                {{-- Live Locations --}}
                <div class="shopify-card">
                    <div class="card-header-s">
                        <h6><i class="bi bi-pin-map me-2"></i>Active Branches</h6>
                    </div>
                    <div class="p-3">
                        @forelse($active_branches as $branch)
                        <div class="location-tag">
                            <div>
                                <i class="bi bi-circle-fill text-success me-2" style="font-size:7px;"></i>
                                <span class="fw-semibold" style="font-size:13px;">{{ $branch->name }}</span>
                            </div>
                            <span class="text-muted small">{{ $branch->city?->name ?? '—' }}</span>
                        </div>
                        @empty
                        <p class="text-muted small text-center py-3 mb-0">No active branches</p>
                        @endforelse
                    </div>
                </div>

                {{-- Order Channels --}}
                <div class="channel-card">
                    <h6><i class="bi bi-pie-chart me-2"></i>Order Channels</h6>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small opacity-75">Takeaway</span>
                            <span class="fw-bold">{{ $takeaway_percent }}%</span>
                        </div>
                        <div class="progress" style="height:6px;background:rgba(255,255,255,0.2);border-radius:10px;">
                            <div class="progress-bar bg-white" style="width:{{ $takeaway_percent }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small opacity-75">Delivery</span>
                            <span class="fw-bold">{{ $delivery_percent }}%</span>
                        </div>
                        <div class="progress" style="height:6px;background:rgba(255,255,255,0.2);border-radius:10px;">
                            <div class="progress-bar bg-white" style="width:{{ $delivery_percent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('shopifyChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($days) !!},
                datasets: [{
                    label: 'Revenue (Rs)',
                    data: {!! json_encode($salesData) !!},
                    borderColor: '#008060',
                    backgroundColor: 'rgba(0, 128, 96, 0.08)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2.5,
                    pointRadius: 5,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#008060',
                    pointBorderWidth: 2,
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: ctx => ' Rs ' + Number(ctx.raw).toLocaleString()
                        }
                    }
                },
                scales: {
                    y: {
                        grid: { color: '#f0f1f3', drawBorder: false },
                        ticks: {
                            color: '#6d7175',
                            font: { size: 11 },
                            callback: v => 'Rs ' + Number(v).toLocaleString()
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#6d7175', font: { size: 11 } }
                    }
                }
            }
        });

        function updateClock() {
            const now = new Date();
            document.getElementById('current-time').innerText = now.toLocaleTimeString('en-PK', {
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true
            });
            document.getElementById('current-date').innerText = now.toLocaleDateString('en-PK', {
                weekday: 'long', year: 'numeric', month: 'short', day: 'numeric'
            });
        }
        setInterval(updateClock, 1000);
        updateClock();
    </script>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#008060',
                timer: 3000,
                timerProgressBar: true
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                confirmButtonColor: '#d33'
            });
        @endif
    });
</script>
@endsection
