@extends('layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">
            <div class="row mb-4 align-items-center">
                <div class="col-md-8">
                    <h3 class="font-weight-bold text-primary mb-0">{{ $restaurant->name }} - Global Analytics</h3>
                    <p class="text-muted">Consolidated report for {{ $restaurant->branches->count() }} active branches</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('User.home') }}" class="btn btn-outline-primary btn-rounded shadow-sm">
                        <i class="fa fa-arrow-left me-2"></i> Back to Restaurants
                    </a>
                </div>
            </div>

            <div class="row">
                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-success border-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p class="text-uppercase fw-bold text-success small mb-1">Total Revenue</p>
                                    <h4 class="mb-0 fw-bold">Rs. {{ number_format($stats['total_revenue'], 2) }}</h4>
                                </div>
                                <div class="ms-3">
                                    <span class="badge bg-success-light text-success p-3 rounded-circle">
                                        <i class="fas fa-wallet fa-2x"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-info border-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p class="text-uppercase fw-bold text-info small mb-1">Delivery Sales</p>
                                    <h4 class="mb-0 fw-bold">Rs. {{ number_format($stats['delivery_sales'], 2) }}</h4>
                                </div>
                                <div class="ms-3 text-info opacity-50">
                                    <i class="fas fa-motorcycle fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-primary border-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p class="text-uppercase fw-bold text-primary small mb-1">Total Orders</p>
                                    <h4 class="mb-0 fw-bold">{{ number_format($stats['total_orders']) }}</h4>
                                    <small class="text-muted">{{ $stats['cancelled_orders'] }} Cancelled</small>
                                </div>
                                <div class="ms-3 text-primary opacity-50">
                                    <i class="fas fa-shopping-basket fa-2x"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-sm-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 border-start border-danger border-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    <p class="text-uppercase fw-bold text-danger small mb-1">Estimated Loss</p>
                                    <h4 class="mb-0 fw-bold text-danger">Rs. {{ number_format($stats['estimated_loss'], 2) }}</h4>
                                    <small class="text-muted">From {{ $stats['cancelled_orders'] }} orders</small>
                                </div>
                                <div class="ms-3">
                                    <span class="badge bg-danger-light text-danger p-3 rounded-circle">
                                        <i class="fas fa-chart-line-down fa-2x" style="transform: rotate(180deg);"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-dark fw-bold">Consolidated Recent Orders</h5>
                                <span class="badge bg-primary">{{ $recent_orders->total() }} Total</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Order Details</th>
                                            <th>Branch</th>
                                            <th>Customer</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th class="text-end pe-3">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recent_orders as $order)
                                            <tr>
                                                <td class="ps-3">
                                                    <span class="fw-bold text-dark">#{{ $order->id }}</span>
                                                    <br><small class="text-muted text-uppercase">{{ $order->order_type }}</small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">{{ $order->branch->name ?? 'N/A' }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-xs me-2">
                                                            <span class="avatar-title rounded-circle bg-soft-primary text-primary small">
                                                                {{ substr($order->customer_name ?? 'W', 0, 1) }}
                                                            </span>
                                                        </div>
                                                        {{ $order->customer_name ?? 'Walk-in' }}
                                                    </div>
                                                </td>
                                                <td class="fw-bold text-dark">Rs. {{ number_format($order->total_amount, 2) }}</td>
                                                <td>
                                                    @if($order->order_status == 'delivered')
                                                        <span class="badge bg-success">Delivered</span>
                                                    @elseif($order->order_status == 'cancelled')
                                                        <span class="badge bg-danger">Cancelled</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">{{ ucfirst($order->order_status) }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-end pe-3">
                                                    <span class="text-muted small">{{ $order->created_at->format('d M, Y') }}</span>
                                                    <br><small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="80" class="opacity-25 mb-3">
                                                    <p class="text-muted">No orders found for this restaurant.</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <p class="text-muted small mb-0">Showing {{ $recent_orders->firstItem() }} to {{ $recent_orders->lastItem() }} of {{ $recent_orders->total() }} entries</p>
                                <div>
                                    {!! $recent_orders->links() !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Professional Styling Enhancements */
        .bg-success-light { background-color: rgba(40, 167, 69, 0.1); }
        .bg-danger-light { background-color: rgba(220, 53, 69, 0.1); }
        .bg-soft-primary { background-color: #eef2ff; }
        .border-left-success { border-left: 4px solid #28a745 !important; }
        .card { border-radius: 12px; transition: transform 0.2s; }
        .table thead th { font-size: 12px; text-uppercase; letter-spacing: 0.5px; border-top: none; }
        .avatar-xs { width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; }
        .avatar-title { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 600; }
    </style>
@endsection
