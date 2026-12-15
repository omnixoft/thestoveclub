@extends('layouts.app')

@section('content')
<style>
    /* Ultra-Clean Professional UI */
    .content-body { background-color: #fcfcfd; }
    .page-header h4 { font-weight: 700; color: #111827; letter-spacing: -0.5px; }
    .page-header h6 { color: #6b7280; font-size: 0.85rem; font-weight: 400; }
    
    /* Card Styling - No Dark, Only Soft Shadows */
    .card { border-radius: 12px; border: 1px solid #edf2f7 !important; background: #ffffff; }
    .card-body { padding: 1.5rem; }
    
    /* Stats Cards - White & Clean */
    .stat-card { border-left: 4px solid #e2e8f0 !important; }
    .stat-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.8px; color: #718096; font-weight: 600; }
    .stat-value { font-size: 1.5rem; font-weight: 700; color: #2d3748; margin-top: 5px; }
    
    /* Modern Input Styling */
    .form-control, .form-select { 
        border: 1px solid #e2e8f0; 
        background-color: #f8fafc; 
        font-size: 0.9rem;
        padding: 0.6rem 0.75rem;
    }
    .form-control:focus, .form-select:focus { 
        background-color: #fff; 
        border-color: #cbd5e1; 
        box-shadow: none; 
    }
    
    /* Filter Buttons - Light & Professional */
    .filter-btn { 
        border-radius: 8px; 
        font-weight: 600; 
        padding: 6px 16px; 
        font-size: 0.75rem;
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #64748b;
        transition: 0.2s;
    }
    .filter-btn.active { 
        background: #f1f5f9 !important; 
        color: #1e293b !important; 
        border-color: #94a3b8 !important; 
    }
    .filter-label { min-width: 100px; font-weight: 700; color: #475569; font-size: 0.75rem; text-transform: uppercase; }
    
    /* Action Buttons */
    .btn-apply { background: #fff; border: 1px solid #1e293b; color: #1e293b; font-weight: 600; }
    .btn-apply:hover { background: #f8fafc; }
    
    /* Table Styling */
    .table thead th { 
        background-color: #f8fafc; 
        text-transform: uppercase; 
        font-size: 0.7rem; 
        letter-spacing: 0.5px;
        color: #64748b;
        padding: 12px 15px;
        border-top: none;
    }
    .table td { vertical-align: middle; padding: 1rem; color: #475569; font-size: 0.9rem; }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="content">
            <div class="page-header d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1 text-dark">Executive Reporting</h4>
                    <h6>Monitoring branch performance and real-time analytics</h6>
                </div>
                <button onclick="window.print()" class="btn btn-white border shadow-sm px-4 fw-bold">
                    <i class="fa fa-print me-2"></i> Print Report
                </button>
            </div>

            <div class="card mb-3 shadow-sm border-0">
                <div class="card-body">
                    <form id="filterForm" action="{{ route('restaurant.admin.report') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted">BRANCH</label>
                            <select name="branch_id" id="branch_id" class="form-select">
                                <option value="">All Branches</option>
                                @foreach($branches as $b)
                                <option value="{{ $b->id }}" data-areas="{{ $b->area_id }}" {{ request('branch_id')==$b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted">AREA</label>
                            <select name="area_id" id="area_id" class="form-select">
                                <option value="">All Areas</option>
                            </select>
                        </div>
                        {{-- <div class="col-md-2">
                            <label class="form-label small fw-bold text-muted">PRODUCT</label>
                            <select name="product_id" class="form-select">
                                <option value="">All Products</option>
                                @foreach($products as $prod)
                                <option value="{{ $prod->id }}" {{ request('product_id')==$prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
                                @endforeach
                            </select>
                        </div> --}}
                        <div class="col-md-2">
        <label class="form-label small fw-bold text-muted">CATEGORY</label>
        <select name="category_id" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <label class="form-label small fw-bold text-muted">PRODUCT</label>
        <select name="product_id" class="form-select">
            <option value="">All Products</option>
            @foreach($products as $prod)
            <option value="{{ $prod->id }}" {{ request('product_id')==$prod->id ? 'selected' : '' }}>{{ $prod->name }}</option>
            @endforeach
        </select>
    </div>
    
 <div class="col-md-2">
    <label class="form-label small fw-bold text-muted">Customer Phone</label>
    <div class="input-group shadow-sm">
        <span class="input-group-text bg-white border-end-0">
            <i class="fa fa-phone text-muted small"></i>
        </span>
        <input type="text" name="customer_phone" class="form-control border-start-0 ps-0" 
               placeholder="Enter Phone..." 
               value="{{ request('customer_phone') }}">
    </div>
</div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-muted">PERIOD</label>
                            <div class="input-group">
                                <input type="date" name="from_date" class="form-control" value="{{ request('from_date', \Carbon\Carbon::now('Asia/Karachi')->subDays(30)->format('Y-m-d')) }}">
                                <span class="input-group-text bg-white border-start-0 border-end-0 text-muted">to</span>
                                <input type="date" name="to_date" class="form-control" value="{{ request('to_date', \Carbon\Carbon::now('Asia/Karachi')->format('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-apply w-100 py-2">Filter Results</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body py-3">
                    <div class="d-flex align-items-center mb-3">
                        <span class="filter-label">Order Type</span>
                        <div class="d-flex gap-2">
                            <button class="btn btn-xs filter-btn active" data-group="type" data-filter="">All</button>
                            @foreach(['DELIVERY', 'TAKEAWAY', 'DINE_IN'] as $type)
                            <button class="btn btn-xs filter-btn" data-group="type" data-filter="{{ $type }}">{{ $type }}</button>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex align-items-center pt-3 border-top">
                        <span class="filter-label">Channels</span>
                        <div class="d-flex gap-2">
                            <button class="btn btn-xs filter-btn active" data-group="source" data-filter="">All Sources</button>
                            @foreach(['website','offline'] as $src)
                            <button class="btn btn-xs filter-btn" data-group="source" data-filter="{{ strtoupper($src) }}">{{ ucfirst($src) }}</button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm border-0">
                        <div class="card-body">
                            <p class="stat-label">Total Revenue</p>
                            <div class="stat-value">RS {{ number_format($stats['total_sale'], 0) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card stat-card shadow-sm border-0">
                        <div class="card-body">
                            <p class="stat-label">Orders</p>
                            <div class="stat-value">{{ $stats['order_count'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card stat-card shadow-sm border-0">
                        <div class="card-body">
                            <p class="stat-label">Avg. Value</p>
                            <div class="stat-value">{{ number_format($stats['aov'], 0) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="card stat-card shadow-sm border-0">
                        <div class="card-body">
                            <p class="stat-label">Cancelled</p>
                            <div class="stat-value text-danger opacity-75">{{ $stats['cancelled'] }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card shadow-sm border-0" style="border-left-color: #3b82f6 !important;">
                        <div class="card-body">
                            <p class="stat-label text-primary">New vs Repeat</p>
                            <div class="stat-value">70% / 30%</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0" id="orderTable">
                            <thead>
                                <tr>
                                    <th class="ps-4">Order ID</th>
                                    <th>Branch</th>
                                    <th>Customer Information</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Order Acceptance Time</th>
                                    <th class="text-end pe-4">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td class="ps-4 fw-bold text-primary">#{{ $order->unique_order_id }}</td>
                                    <td><span class="badge bg-light text-dark border fw-normal px-2 py-1">{{ $order->branch->name ?? 'N/A' }}</span></td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $order->delivery_name ?? 'Guest' }}</div>
                                        <span class="d-none filter-string">
                                            {{ strtoupper($order->order_type) }} {{ strtoupper($order->order_source) }} {{ strtoupper($order->order_status) }}
                                        </span>
                                        <small class="text-muted">{{ $order->order_type }} via {{ $order->order_source }}</small>
                                    </td>
                                    <td class="fw-bold">RS {{ number_format($order->total_amount, 2) }}</td>
                                    <td>
                                        <span class="badge {{ $order->order_status == 'delivered' ? 'bg-success-light text-success' : 'bg-warning-light text-warning' }} px-3">
                                            {{ strtoupper($order->order_status) }}
                                        </span>
                                    </td>
                                      <td>
                                          {{ $order->order_acceptance_time ?? 'pending'}}
                                       
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-light border-0 view-items" data-items='{!! json_encode($order->items) !!}'>
                                            <i class="fa fa-chevron-right text-muted"></i>
                                        </button>
                                    </td>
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
@endsection
@section('scripts')
<script>
    $(document).ready(function() {
    var activeFilters = { type: '', source: '' };

    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        if (settings.nTable.id !== 'orderTable') {
            return true;
        }
        var rowNode = settings.aoData[dataIndex].nTr;
        var filterText = ($(rowNode).find('.filter-string').text() || '').toUpperCase();
        if (activeFilters.type && filterText.indexOf(activeFilters.type) === -1) {
            return false;
        }
        if (activeFilters.source && filterText.indexOf(activeFilters.source) === -1) {
            return false;
        }
        return true;
    });

    var table = $('#orderTable').DataTable({
        order: [[0, 'desc']],
        pageLength: 25
    });
    var allAreas = @json($allAreas);

    // Branch to Area Dynamic Loading
    $('#branch_id').on('change', function() {
        let areas = $(this).find(':selected').data('areas');
        let areaDrop = $('#area_id');
        areaDrop.empty().append('<option value="">All Areas</option>');
        if(areas) {
            if (typeof areas === 'string') {
                try { areas = JSON.parse(areas); } catch (e) { areas = areas.split(','); }
            }
            areas.forEach(id => {
                let a = allAreas.find(x => x.id == id);
                if(a) areaDrop.append(`<option value="${id}">${a.name}</option>`);
            });
        }
    }).trigger('change');

    @if(request('area_id'))
        $('#area_id').val('{{ request('area_id') }}');
    @endif

    $('.filter-btn').on('click', function() {
        var group = $(this).data('group');
        var val = ($(this).data('filter') || '').toString().toUpperCase();

        $(`.filter-btn[data-group="${group}"]`).removeClass('active');
        $(this).addClass('active');

        activeFilters[group] = val;
        table.draw();
    });
});
</script>
@endsection