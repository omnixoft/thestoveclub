@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        
        {{-- Stats Row --}}
       <div class="row">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Today's Personal Sale</h5>
                {{-- number_format use karein taake 1000, 1,000 dikhe --}}
                <h2>Rs. {{ number_format($todaySales, 2) }}</h2>
                <p>Total Orders: {{ $orderCount }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="mb-1">Quick POS</h4>
                    <p class="mb-0 text-muted">Punch new takeaway or dine-in orders quickly.</p>
                </div>
                <a href="" class="btn btn-success btn-lg px-4">
                    <i class="fa fa-shopping-cart me-2"></i> Open POS
                </a>
            </div>
        </div>
    </div>
</div>

        {{-- Pending Online Orders --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4 class="card-title text-white">New Online Orders (Incoming)</h4>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table text-center">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Customer</th>
                                        <th>Amount</th>
                                        <th>Items</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pendingOrders as $order)
                                    <tr>
                                        <td>{{ $order->unique_order_id }}</td>
                                        <td>{{ $order->delivery_name }}</td>
                                        <td>Rs. {{ $order->total_amount }}</td>
                                        <td>{{ $order->items->count() }} Items</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary accept-order" data-id="{{ $order->id }}">
                                                ✅ Accept Order
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5">No new online orders at the moment.</td>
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
</div>
@endsection

@section('scripts')
<script>
    $(document).on('click', '.accept-order', function() {
        let id = $(this).data('id');
        let url = "{{ url('order/accept') }}/" + id;
        
        // Simple Ajax call to update status to 'accepted' and tag cashier ID
        myAjax(url, {}, 'POST');
    });
</script>
@endsection