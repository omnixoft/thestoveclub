@extends('layouts.app')

@section('styles')
<style>
    .stat-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }
    .stat-card:hover { transform: translateY(-5px); }
    .icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 15px;
    }
    .bg-soft-success { background: #e8f5e9; color: #2e7d32; }
    .bg-soft-danger { background: #ffebee; color: #c62828; }
    .bg-soft-primary { background: #e3f2fd; color: #1565c0; }
    .filter-section {
        background: #fff;
        border-radius: 15px;
        padding: 20px;
        border: 1px solid #f0f0f0;
    }
    #revenueDataTable thead th {
        background: #f8f9fa;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #eee;
    }
</style>
@endsection

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="font-w600 mb-0">Financial Analytics</h3>
                <p class="text-muted">Real-time revenue and profit tracking for your branch</p>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="icon-circle bg-soft-success">
                            <i class="fa fa-chart-line"></i>
                        </div>
                        <h6 class="text-muted mb-1">Estimated Profit (40%)</h6>
                        <h3 class="font-w700 mb-0">RS {{ number_format($stats['net_profit'], 0) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="icon-circle bg-soft-danger">
                            <i class="fa fa-times-circle"></i>
                        </div>
                        <h6 class="text-muted mb-1">Cancelled (Loss)</h6>
                        <h3 class="font-w700 mb-0">RS {{ number_format($stats['loss_amount'], 0) }}</h3>
                        <small class="text-danger"><i class="fa fa-caret-down"></i> {{ $stats['cancelled_count'] }} Orders</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card stat-card">
                    <div class="card-body">
                        <div class="icon-circle bg-soft-primary">
                            <i class="fa fa-wallet"></i>
                        </div>
                        <h6 class="text-muted mb-1">Total Revenue</h6>
                        <h3 class="font-w700 mb-0">RS {{ number_format($stats['total_revenue'], 0) }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-sm-6">
                <div class="card stat-card">
                    <div class="card-body text-center d-flex align-items-center justify-content-center">
                        <button type="submit" form="filterForm" class="btn btn-danger btn-block btn-lg shadow-sm">
                            <i class="fa fa-file-pdf me-2"></i> Export Report
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="filter-section mb-4 shadow-sm">
            <form id="filterForm" action="{{ route('revenue.pdf') }}" method="GET">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <div class="form-group mb-0">
                            <label class="text-dark font-w500">From Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control border-light" value="{{ \Carbon\Carbon::now('Asia/Karachi')->subDays(30)->format('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-0">
                            <label class="text-dark font-w500">To Date</label>
                            <input type="date" name="end_date" id="end_date" class="form-control border-light" value="{{ \Carbon\Carbon::now('Asia/Karachi')->format('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <button type="button" id="filter_btn" class="btn btn-primary px-4">
                            <i class="fa fa-filter me-2"></i> Apply Filter
                        </button>
                        <button type="button" id="reset_btn" class="btn btn-light px-4 ms-2">Reset</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h4 class="card-title">Transaction History</h4>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table" id="revenueDataTable">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer Name</th>
                                <th>Status</th>
                                <th>Method</th>
                                <th>Amount</th>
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
    var table = $('#revenueDataTable').DataTable({
        processing: true,
        serverSide: true,
        order: [[5, 'desc']], // Default Sort by Date
        ajax: {
            url: "{{ route('revenue.index') }}",
            data: function (d) {
                d.start_date = $('#start_date').val();
                d.end_date = $('#end_date').val();
            }
        },
        columns: [
            {data: 'id', name: 'id'},
            {data: 'delivery_name', name: 'delivery_name', defaultContent: 'Guest'},
            {data: 'order_status', name: 'order_status'},
            {data: 'payment_method', name: 'payment_method'},
            {data: 'total_amount', name: 'total_amount'},
            {data: 'created_at', name: 'created_at'},
        ]
    });

    // Filter Button Click
    $('#filter_btn').click(function() { 
        table.draw(); 
    });

    // Reset Button Click
    $('#reset_btn').click(function() { 
        $('#start_date').val('{{ \Carbon\Carbon::now('Asia/Karachi')->subDays(30)->format('Y-m-d') }}');
        $('#end_date').val('{{ \Carbon\Carbon::now('Asia/Karachi')->format('Y-m-d') }}');
        table.draw(); 
    });
});
</script>
@endsection