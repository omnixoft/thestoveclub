@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --sa-bg: #f4f7fe;
            --sa-primary: #4318FF;
            --sa-secondary: #6AD2FF;
            --sa-text-dark: #1B2559;
            --sa-text-gray: #A3AED0;
            --sa-white: #ffffff;
        }

        .content-body {
            background-color: var(--sa-bg) !important;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--sa-text-dark);
        }

        /* Executive Metric Cards */
        .metric-card {
            background: var(--sa-white);
            border: none;
            border-radius: 20px;
            padding: 20px;
            display: flex;
            align-items: center;
            transition: transform 0.2s ease;
            box-shadow: 14px 17px 40px 4px rgba(112, 144, 176, 0.08);
        }

        .metric-card:hover { transform: translateY(-5px); }

        .icon-box {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-right: 15px;
            background: #F4F7FE;
            color: var(--sa-primary);
        }

        .metric-info h3 { font-size: 24px; font-weight: 700; margin-bottom: 0; color: var(--sa-text-dark); }
        .metric-info span { font-size: 14px; font-weight: 500; color: var(--sa-text-gray); }

        /* Revenue Card (Gradient) */
        .revenue-card {
            background: linear-gradient(135deg, #4318FF 0%, #707EFF 100%);
            border-radius: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .revenue-card .revenue-label { opacity: 0.8; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .revenue-card .revenue-amount { font-size: 32px; font-weight: 800; }

        /* Professional Table */
        .sa-card {
            background: var(--sa-white);
            border-radius: 20px;
            border: none;
            box-shadow: 14px 17px 40px 4px rgba(112, 144, 176, 0.08);
        }

        .sa-table thead th {
            background: transparent;
            border-bottom: 1px solid #E9EDF7;
            color: var(--sa-text-gray);
            font-size: 12px;
            text-transform: uppercase;
            font-weight: 700;
            padding: 15px 24px;
        }

        .sa-table tbody td {
            padding: 18px 24px;
            border-bottom: 1px solid #F4F7FE;
            vertical-align: middle;
            font-size: 14px;
        }

        /* Status Badges */
        .status-badge {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .badge-active { background: #E6FAF5; color: #01B574; }
        .badge-trial { background: #FFF9E6; color: #FFB547; }
        .badge-expired { background: #FEEEEE; color: #EE5D50; }

        .btn-action {
            width: 35px; height: 35px; border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            background: #F4F7FE; color: var(--sa-primary); border: none;
            transition: 0.3s;
        }
        .btn-action:hover { background: var(--sa-primary); color: white; }
    </style>

    <div class="content-body">
        <div class="container-fluid p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold" style="color: var(--sa-text-dark);">Network Overview</h2>
                    <p class="text-muted small">Managing {{ $total_restaurants }} nodes across the restaurant ecosystem.</p>
                </div>
                <div>
                    <button class="btn btn-white shadow-sm rounded-pill px-4 fw-bold border">
                        <i class="fas fa-download me-2"></i> Report
                    </button>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="icon-box"><i class="fas fa-store"></i></div>
                        <div class="metric-info">
                            <h3>{{ $total_restaurants }}</h3>
                            <span>Total Outlets</span>
                        </div>
                    </div> 
                </div> 
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="icon-box" style="color: #01B574;"><i class="fas fa-check-double"></i></div>
                        <div class="metric-info">
                            <h3>{{ $active_subscriptions }}</h3>
                            <span>Paid Accounts</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="icon-box" style="color: #FFB547;"><i class="fas fa-clock"></i></div>
                        <div class="metric-info">
                            <h3>{{ $pending_subscriptions }}</h3>
                            <span>Trial Periods</span>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="metric-card">
                        <div class="icon-box" style="color: #EE5D50;"><i class="fas fa-layer-group"></i></div>
                        <div class="metric-info">
                            <h3>{{ $total_plans }}</h3>
                            <span>Active Plans</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-xl-4">
                    <div class="revenue-card p-4 h-100 shadow-lg">
                        <div class="d-flex justify-content-between mb-4">
                            <div class="icon-box bg-white bg-opacity-20 text-primary border-0">
                                <i class="fas fa-wallet"></i>
                            </div>
                            <span class="badge bg-white bg-opacity-20 text-dark rounded-pill">Monthly Forecast</span>
                        </div>
                        <p class="revenue-label mb-1">Estimated Monthly Revenue</p>
                        <h1 class="revenue-amount mb-4">Rs {{ number_format($total_subscription_revenue) }}</h1>

                        <div class="mt-auto p-3 bg-white bg-opacity-10 rounded-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small">Billing Accuracy</span>
                                <span class="fw-bold">99.2%</span>
                            </div>
                            <div class="progress mt-2" style="height: 4px; background: rgba(255,255,255,0.2);">
                                <div class="progress-bar bg-white" style="width: 99%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-8">
                    <div class="sa-card h-100">
                        <div class="p-4 d-flex justify-content-between align-items-center border-bottom border-light">
                            <h5 class="fw-bold mb-0">Subscription Ledger</h5>
                            <a href="#" class="btn btn-link btn-sm fw-bold text-decoration-none" style="color: var(--sa-primary);">View All Accounts</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table sa-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Restaurant</th>
                                        <th>Plan Type</th>
                                        <th>Renewal Date</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recent_requests as $sub)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-light-primary text-primary rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" style="width: 35px; height: 35px; font-size: 12px;">
                                                        {{ substr($sub->restaurant->name ?? 'N', 0, 1) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold">{{ $sub->restaurant->name ?? 'N/A' }}</div>
                                                        <small class="text-muted">UID: #{{ $sub->restaurant_id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="fw-600 text-dark">{{ $sub->plan->name ?? 'Standard' }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-bold">{{ \Carbon\Carbon::parse($sub->end_date)->format('d M, Y') }}</div>
                                            </td>
                                            <td>
                                                @if($sub->status == 'active')
                                                    <span class="status-badge badge-active"><i class="fas fa-check-circle"></i> Active</span>
                                                @elseif($sub->status == 'trial')
                                                    <span class="status-badge badge-trial"><i class="fas fa-hourglass-start"></i> Trial</span>
                                                @else
                                                    <span class="status-badge badge-expired"><i class="fas fa-exclamation-triangle"></i> Expired</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <button class="btn-action"><i class="fas fa-chevron-right"></i></button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">No active records found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
