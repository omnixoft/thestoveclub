@extends('layouts.app') {{-- Apne layout ka naam yahan likhein --}}

@section('content')
<div class="content-body">

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h3 class="font-weight-bold text-primary">{{ $branch->name }} - Detailed Report</h3>
            <p class="text-muted">Branch Address: {{ $branch->location ?? $branch->Location ?? $branch->address }}, {{ $branch->city->name ?? '' }}</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('index.Branch') }}" class="btn btn-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Back to Branches
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Revenue</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rs. {{ number_format($stats['total_revenue'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Delivery Sales</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rs. {{ number_format($stats['delivery_sales'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-motorcycle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Takeaway Sales</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rs. {{ number_format($stats['takeaway_sales'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-bag fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Cancelled (Loss)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rs. {{ number_format($stats['estimated_loss'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-2">
        <div class="col-md-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Order Statistics</h6>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Orders Received <span class="badge badge-primary badge-pill">{{ $stats['total_orders'] }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Cancelled Orders <span class="badge badge-danger badge-pill">{{ $stats['cancelled_orders'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Orders ({{ $branch->name }})</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recent_orders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->delivery_name ?? $order->customer_name ?? 'Walk-in' }}</td>
                                    <td>
                                        <span class="badge {{ $order->order_type == 'delivery' ? 'badge-info' : 'badge-secondary' }}">
                                            {{ ucfirst($order->order_type) }}
                                        </span>
                                    </td>
                                    <td>Rs. {{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        @if($order->order_status == 'delivered')
                                            <span class="text-success"><i class="fa fa-check-circle"></i> Delivered</span>
                                        @elseif($order->order_status == 'cancelled')
                                            <span class="text-danger"><i class="fa fa-times-circle"></i> Cancelled</span>
                                        @else
                                            <span class="text-warning"><i class="fa fa-clock"></i> {{ ucfirst($order->order_status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No orders found for this branch.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                   <style>
    /* Pagination ko sundar banane ke liye custom CSS */
    .pagination {
        margin-bottom: 0;
        display: flex;
        gap: 5px;
    }
    .page-item.active .page-link {
        background-color: #4e73df !important; /* Aapka primary color */
        border-color: #4e73df !important;
        color: white !important;
    }
    .page-link {
        color: #4e73df;
        border-radius: 5px !important;
        padding: 6px 12px;
    }
    .pagination svg {
        width: 20px; /* Agar icons bade ho rahe hain toh unhe control karne ke liye */
    }
</style>

<div class="card-footer bg-white d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        Showing {{ $recent_orders->firstItem() }} to {{ $recent_orders->lastItem() }} of {{ $recent_orders->total() }} entries
    </div>
    
    <nav>
        {!! $recent_orders->links() !!}
    </nav>
</div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@endsection