@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        {{-- 1. Summary Stats --}}
        <div class="row">
            <div class="col-xl-4 col-sm-6">
                <div class="card bg-danger-light border-0">
                    <div class="card-body">
                        <h4 class="text-danger">Pending Orders</h4>
                        <h2 class="fw-bold">{{ $stats['pending_count'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6">
                <div class="card bg-info-light border-0">
                    <div class="card-body">
                        <h4 class="text-info">In Preparation</h4>
                        <h2 class="fw-bold">{{ $stats['preparing_count'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-sm-6">
                <div class="card bg-success-light border-0">
                    <div class="card-body">
                        <h4 class="text-success">Ready Today</h4>
                        <h2 class="fw-bold">{{ $stats['completed_today'] }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            {{-- 2. NEW ORDERS COLUMN --}}
            <div class="col-md-6">
                <div class="card border-top border-danger border-4">
                    <div class="card-header bg-white">
                        <h4 class="card-title text-danger fw-bold">🔥 New Orders (Accepted)</h4>
                    </div>
                    <div class="card-body" style="height: 600px; overflow-y: auto;">
                        @forelse($newOrders as $order)
                            <div class="card shadow-sm mb-3 border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h5>#{{ $order->id }} - {{ $order->table->table_number ?? 'Online' }}</h5>
                                        <span class="badge badge-outline-danger">{{ $order->created_at->diffForHumans() }}</span>
                                    </div>
                                    <hr>
                                    <ul class="list-unstyled">
                                        @foreach($order->items as $item)
                                            <li class="d-flex justify-content-between">
                                                <span><strong>{{ $item->quantity }}x</strong> {{ $item->product_name }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <button class="btn btn-info btn-sm w-100 mt-2 status-update" data-id="{{ $order->id }}" data-status="preparing">
                                        👨‍🍳 Start Cooking
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted">No new orders yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- 3. PREPARING COLUMN --}}
            <div class="col-md-6">
                <div class="card border-top border-info border-4">
                    <div class="card-header bg-white">
                        <h4 class="card-title text-info fw-bold">🍳 Being Prepared</h4>
                    </div>
                    <div class="card-body" style="height: 600px; overflow-y: auto;">
                        @forelse($preparingOrders as $order)
                            <div class="card shadow-sm mb-3 border bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h5>#{{ $order->id }} - {{ $order->table->table_number ?? 'Online' }}</h5>
                                        <span class="badge badge-info text-white">Cooking...</span>
                                    </div>
                                    <hr>
                                    <ul class="list-unstyled">
                                        @foreach($order->items as $item)
                                            <li><strong>{{ $item->quantity }}x</strong> {{ $item->product_name }}</li>
                                        @endforeach
                                    </ul>
                                    <button class="btn btn-success btn-sm w-100 mt-2 status-update" data-id="{{ $order->id }}" data-status="ready">
                                        🔔 Mark as Ready
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-center text-muted">Nothing on the stove right now.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection