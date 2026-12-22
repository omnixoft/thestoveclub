@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <style>
        :root {
            --p-bg: #f8fafc;
            --p-card: #ffffff;
            --p-border: #e2e8f0;
            --p-accent: #0f172a; /* Midnight Blue for Professionalism */
            --p-brand: #008060;
            --p-text: #1e293b;
            --p-text-muted: #64748b;
        }

        .content-body {
            background-color: var(--p-bg) !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--p-text);
            padding-bottom: 40px;
        }

        /* Professional Header Styling */
        .page-title { font-size: 24px; font-weight: 700; color: var(--p-accent); letter-spacing: -0.02em; }

        /* Sleek Card Design */
        .glass-card {
            background: var(--p-card);
            border: 1px solid var(--p-border);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
        }
        .glass-card:hover { box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05); }

        .card-header-main {
            padding: 20px 24px;
            border-bottom: 1px solid var(--p-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-label { font-size: 14px; font-weight: 600; color: var(--p-accent); margin: 0; }

        /* Performance Metric Widgets */
        .stat-box {
            padding: 24px;
            border-radius: 16px;
            background: white;
            border: 1px solid var(--p-border);
            position: relative;
            overflow: hidden;
        }
        .stat-box::after {
            content: ""; position: absolute; top: 0; right: 0; width: 4px; height: 100%; background: var(--p-brand); opacity: 0.1;
        }
        .stat-icon {
            width: 40px; height: 40px; border-radius: 10px; background: #f1f5f9;
            display: flex; align-items: center; justify-content: center; color: var(--p-brand); font-size: 18px; margin-bottom: 16px;
        }
        .stat-value { font-size: 26px; font-weight: 700; display: block; letter-spacing: -0.03em; }
        .stat-desc { font-size: 12px; color: var(--p-text-muted); font-weight: 500; }

        /* Professional Table */
        .p-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .p-table thead th {
            background: #f8fafc; padding: 12px 24px;
            font-size: 11px; font-weight: 700; text-transform: uppercase;
            color: var(--p-text-muted); letter-spacing: 0.05em;
        }
        .p-table tbody td { padding: 16px 24px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
        .p-table tr:last-child td { border-bottom: none; }

        /* Badge Styling */
        .p-badge {
            padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600;
            display: inline-flex; align-items: center; gap: 4px;
        }
        .p-badge-success { background: #dcfce7; color: #166534; }
        .p-badge-warning { background: #fef9c3; color: #854d0e; }

        /* Utility */
        .scroll-custom { max-height: 400px; overflow-y: auto; }
        .scroll-custom::-webkit-scrollbar { width: 4px; }
        .scroll-custom::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>

    <div class="content-body">
        <div class="container-fluid p-4">
            <div id="notification-container" class="position-fixed top-0 end-0 p-3" style="z-index: 9999;"></div>

            <div class="row align-items-center mb-5">
                <div class="col-md-7">
                    <h1 class="page-title mb-1">Executive Overview</h1>
                    <p class="text-muted small mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-shield-check text-brand"></i> Verified Instance: <strong>{{ auth()->user()->branch->name ?? 'Headquarters' }}</strong>
                    </p>
                </div>
                <div class="col-md-5 text-md-end mt-3 mt-md-0">
                    <div class="d-inline-flex gap-2">
                        <button class="btn btn-white border px-3 py-2 fw-600 rounded-3 shadow-sm bg-white" style="font-size: 13px;">
                            <i class="bi bi-calendar3 me-2"></i> Last 30 Days
                        </button>
                        <div class="bg-dark text-white rounded-3 px-3 py-1 shadow-sm d-flex flex-column align-items-start justify-content-center">
                            <span id="current-time" class="fw-bold" style="font-size: 14px; line-height: 1;">00:00:00</span>
                            <span id="current-date" style="font-size: 9px; opacity: 0.7; text-transform: uppercase;">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-xl-3 col-md-6">
                    <div class="stat-box">
                        <div class="stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <span class="stat-desc">Net Revenue (Today)</span>
                        <span class="stat-value">Rs {{ number_format($today_sale) }}</span>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-box">
                        <div class="stat-icon"><i class="bi bi-person-badge"></i></div>
                        <span class="stat-desc">Human Resources</span>
                        <span class="stat-value">{{ $total_staff }} <small class="fs-6 text-muted">Active</small></span>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-box">
                        <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                        <span class="stat-desc">Operational Backlog</span>
                        <span class="stat-value text-danger">{{ $pending_orders }} <small class="fs-6 text-muted">Orders</small></span>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="stat-box">
                        <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                        <span class="stat-desc">Catalog Assets</span>
                        <span class="stat-value">{{ $total_products }} <small class="fs-6 text-muted">SKUs</small></span>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="glass-card h-100">
                        <div class="card-header-main">
                            <div>
                                <h6 class="card-label">Revenue Growth Analytics</h6>
                                <span class="text-muted" style="font-size: 11px;">Comparative data for the last 7 cycles</span>
                            </div>
                            <i class="bi bi-three-dots-vertical text-muted"></i>
                        </div>
                        <div class="p-4">
                            <div id="mainSalesChart"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="glass-card h-100">
                        <div class="card-header-main">
                            <h6 class="card-label">Strategic Delivery Zones</h6>
                            <span class="p-badge p-badge-success">{{ count($assigned_areas) }} Active</span>
                        </div>
                        <div class="scroll-custom">
                            <table class="p-table">
                                <thead>
                                    <tr>
                                        <th>Region</th>
                                        <th class="text-end">Tariff</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($assigned_areas as $ra)
                                        <tr>
                                            <td>
                                                <div class="fw-600">{{ $ra->area?->name ?? 'N/A' }}</div>
                                                <div class="text-muted" style="font-size: 11px;">{{ $ra->area?->city?->name ?? '' }}</div>
                                            </td>
                                            <td class="text-end fw-bold">Rs {{ number_format($ra->delivery_fee) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="glass-card">
                        <div class="card-header-main">
                            <h6 class="card-label">Recent Transaction Ledger</h6>
                            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3" style="font-size: 11px;">Full Audit Log</button>
                        </div>
                        <div class="table-responsive">
                            <table class="p-table">
                                <thead>
                                    <tr>
                                        <th>Transaction ID</th>
                                        <th>Customer Identity</th>
                                        <th>Fulfillment Status</th>
                                        <th class="text-end">Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recent_orders as $order)
                                        <tr>
                                            <td class="fw-bold">ORD-{{ $order->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div style="width:8px; height:8px; border-radius:50%; background: #cbd5e1;"></div>
                                                    {{ $order->delivery_name ?? $order->customer_name ?? 'Guest' }}
                                                </div>
                                            </td>
                                            <td>
                                                <span class="p-badge {{ $order->order_status == 'delivered' ? 'p-badge-success' : 'p-badge-warning' }}">
                                                    <i class="bi bi-circle-fill" style="font-size: 6px;"></i>
                                                    {{ strtoupper($order->order_status) }}
                                                </span>
                                            </td>
                                            <td class="text-end fw-700">Rs {{ number_format($order->total_amount) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Professional Chart Options
        var options = {
            series: [{ name: 'Net Revenue', data: @json($sales_data->pluck('total')) }],
            chart: {
                type: 'area', height: 320, toolbar: {show: false},
                fontFamily: 'Plus Jakarta Sans', sparkline: {enabled: false}
            },
            colors: ['#008060'],
            stroke: { curve: 'smooth', width: 3 },
            dataLabels: { enabled: false },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1, opacityFrom: 0.45, opacityTo: 0.05,
                    stops: [20, 100]
                }
            },
            grid: { borderColor: '#f1f5f9', strokeDashArray: 5, xaxis: {lines: {show: true}} },
            xaxis: {
                categories: @json($sales_data->pluck('date')),
                axisBorder: {show: false},
                axisTicks: {show: false},
                labels: { style: { colors: '#64748b', fontSize: '11px', fontWeight: 500 } }
            },
            yaxis: { labels: { style: { colors: '#64748b', fontSize: '11px' } } }
        };
        new ApexCharts(document.querySelector("#mainSalesChart"), options).render();

        function updateClock() {
            const now = new Date();
            document.getElementById('current-time').innerText = now.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('current-date').innerText = now.toLocaleDateString('en-GB', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
        }
        setInterval(updateClock, 1000); updateClock();

    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        // Success Message Popup
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#008060', // Shopify green color matches your theme
                timer: 3000,
                timerProgressBar: true
            });
        @endif

        // Error Message Popup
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
