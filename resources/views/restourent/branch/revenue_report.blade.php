@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-white opacity-80">Total Revenue</h5>
                        <h2 id="card_total_revenue" class="font-weight-bold">RS 0.00</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-white opacity-80">Total Orders</h5>
                        <h2 id="card_total_orders" class="font-weight-bold">0</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-info text-white shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-white opacity-80">Avg. Order Value (AOV)</h5>
                        <h2 id="card_aov" class="font-weight-bold">RS 0.00</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3 shadow-sm">
            <div class="card-header bg-white">
                <h4 class="text-capitalize mb-0">Orders Revenue Report</h4>
            </div>
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-2">
                        <label class="font-weight-bold">Order Type</label>
                        <select id="order_type" class="form-control">
                            <option value="">All Types</option>
                            <option value="delivery">Delivery</option>
                            <option value="takeaway">Takeaway</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="font-weight-bold">Order Status</label>
                        <select id="order_status" class="form-control">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="delivered">Delivered</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="accepted">Accepted</option>
                            <option value="preparing">Preparing</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label class="font-weight-bold">Start Date</label>
                        <input type="date" id="start_date" class="form-control" value="{{ \Carbon\Carbon::now('Asia/Karachi')->subDays(30)->format('Y-m-d') }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label class="font-weight-bold">End Date</label>
                        <input type="date" id="end_date" class="form-control" value="{{ \Carbon\Carbon::now('Asia/Karachi')->format('Y-m-d') }}">
                    </div>
                    
                    <div class="col-md-3">
                        <button id="filter_btn" class="btn btn-primary w-100 shadow">Filter Data</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="orderTable">
                        <thead class="bg-light text-dark">
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr class="bg-light text-center">
                                <th colspan="4" class="text-right">Grand Total:</th>
                                <th id="total_footer" class="text-primary font-weight-bold" style="font-size: 1.2rem;">RS 0.00</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#orderTable').DataTable({
            processing: true,
            serverSide: true,
            order: [[0, "desc"]],
            ajax: {
                url: "{{ route('revenue.report') }}", 
                data: function (d) {
                    d.order_type = $('#order_type').val();
                    d.order_status = $('#order_status').val();
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                }
            },
            columns: [
                {data: 'id', name: 'id'},
                {data: 'delivery_name', name: 'delivery_name', defaultContent: 'Guest'},
                {data: 'order_type', name: 'order_type'},
                {data: 'order_status', name: 'order_status'},
                {data: 'total_amount', name: 'total_amount'},
                {data: 'created_at', name: 'created_at', render: function(data){
                    return data ? moment(data).format('DD-MM-YYYY') : '';
                }},
            ],
            drawCallback: function(settings) {
                var json = settings.json;
                if(json) {
                    // Updating Cards from Backend Data
                    $('#card_total_revenue').html('RS ' + json.sumTotal);
                    $('#total_footer').html('RS ' + json.sumTotal);
                    $('#card_total_orders').html(json.totalOrders);
                    $('#card_aov').html('RS ' + json.avgOrderValue);
                }
            }
        });

        // Filter functionality
        $('#filter_btn').click(function() { table.draw(); });
        $('#order_type, #order_status').change(function() { table.draw(); });
    });
</script>
@endsection