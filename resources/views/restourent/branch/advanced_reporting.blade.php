@extends('layouts.app')

@section('content')
    <div class="content-body">
        <div class="container-fluid">

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card bg-primary text-white shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-white-50 text-uppercase">Delivered Revenue</h6>
                                    <h2 id="card_total_revenue" class="text-white font-weight-bold">RS 0.00</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-money-bill-wave fa-2x text-white-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-warning text-white shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-white-50 text-uppercase">Pending Orders</h6>
                                    <h2 id="card_pending_orders" class="text-white font-weight-bold">0</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-clock fa-2x text-white-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-success text-white shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-white-50 text-uppercase">Total Orders (All)</h6>
                                    <h2 id="card_total_orders" class="text-white font-weight-bold">0</h2>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-shopping-basket fa-2x text-white-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body bg-light rounded">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <label class="font-weight-bold text-dark">Category Filter</label>
                            <select id="category_id" class="form-control">
                                <option value="">All Categories</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="font-weight-bold text-dark">Area Filter</label>
                            <select id="area_id" class="form-control">
                                <option value="">All Areas</option>
                                @foreach($areas as $a)
                                    <option value="{{ $a->id }}">{{ ucfirst($a->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="font-weight-bold text-dark">Select Date Range</label>
                            <div class="input-group">
                                <input type="date" id="start_date" class="form-control" value="{{ date('Y-m-d') }}">
                                <input type="date" id="end_date" class="form-control" value="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button id="filter_btn" class="btn btn-dark w-100 shadow-sm">
                                <i class="fas fa-sync-alt mr-1"></i> UPDATE DATA
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-trophy mr-2"></i>Top 5 Selling Items</h6>
                        </div>
                        <div class="card-body p-0" id="top_item_list">
                            <div class="text-center p-5 text-muted">Loading...</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-white border-bottom py-3">
                            <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-chart-pie mr-2"></i>Category Wise Sales (Delivered)</h6>
                        </div>
                        <div class="card-body p-0" id="cat_list">
                            <div class="text-center p-5 text-muted">Loading...</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white">
                    <h6 class="mb-0 font-weight-bold text-dark">Transactions Detail</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover w-100" id="orderTable">
                            <thead class="bg-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#orderTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('advanced.report') }}",
                    data: function (d) {
                        d.category_id = $('#category_id').val();
                        d.area_id = $('#area_id').val();
                        d.start_date = $('#start_date').val();
                        d.end_date = $('#end_date').val();
                    }
                },
                columns: [
                    {data: 'unique_order_id', name: 'unique_order_id', defaultContent: 'N/A'},
                    {data: 'total_amount', name: 'total_amount'},
                    {data: 'order_status', name: 'order_status'},
                    {data: 'created_at', name: 'created_at'}
                ],
                drawCallback: function(settings) {
                    let res = settings.json;
                    if(res) {
                        // 1. Stats Cards Update
                        $('#card_total_revenue').text('RS ' + res.sumTotal);
                        $('#card_pending_orders').text(res.pendingOrders);
                        $('#card_total_orders').text(res.totalOrders);

                        // 2. Render Top 5 Products List
                        let topHtml = '';
                        if(res.topProducts.length > 0) {
                            res.topProducts.forEach((p, i) => {
                                topHtml += `
                                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge badge-primary mr-2">${i+1}</span>
                                        <strong class="text-dark">${p.label}</strong>
                                        <br><small class="text-muted ml-4">Quantity: ${p.qty}</small>
                                    </div>
                                    <span class="text-primary font-weight-bold">RS ${parseFloat(p.total).toLocaleString()}</span>
                                </div>`;
                            });
                        } else {
                            topHtml = '<p class="p-4 text-center">No data available</p>';
                        }
                        $('#top_item_list').html(topHtml);

                        // 3. Render Category Sales List
                        let catHtml = '';
                        if(res.catRevenue.length > 0) {
                            res.catRevenue.forEach(c => {
                                catHtml += `
                                <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
                                    <span class="font-weight-bold text-secondary">${c.label}</span>
                                    <span class="badge badge-soft-success px-3 py-2">RS ${parseFloat(c.total).toLocaleString()}</span>
                                </div>`;
                            });
                        } else {
                            catHtml = '<p class="p-4 text-center">No data available</p>';
                        }
                        $('#cat_list').html(catHtml);
                    }
                }
            });

            $('#filter_btn').on('click', function() {
                table.draw();
            });
        });
    </script>

    <style>
        .badge-soft-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border: 1px solid rgba(40, 167, 69, 0.2);
        }
        .card { border-radius: 10px; transition: transform 0.2s; }
        .card:hover { transform: translateY(-2px); }
    </style>
@endsection
