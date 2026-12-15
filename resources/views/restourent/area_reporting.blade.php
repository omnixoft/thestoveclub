@extends('layouts.app')

@section('content')
<style>
    /* Aapka purana clean CSS style yahan aayega */
    .area-box { border-radius: 12px; border: 1px solid #edf2f7; transition: 0.3s; }
    .area-box:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="page-header mb-4">
            <h4 class="text-dark fw-bold">Area-Wise Performance</h4>
            <h6 class="text-muted">Analyze sales distribution across different delivery zones</h6>
        </div>

        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body">
             <form action="{{ route('restaurant.area.report') }}" method="GET" class="row g-3 align-items-end">
    <div class="col-md-3">
        <label class="form-label small fw-bold text-muted">BRANCH</label>
        <select name="branch_id" id="branch_select" class="form-select" required>
            <option value="">Select Branch</option>
            @foreach($branches as $b)
            <option value="{{ $b->id }}" data-areas="{{ $b->area_id }}" {{ request('branch_id') == $b->id ? 'selected' : '' }}>
                {{ $b->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-3">
        <label class="form-label small fw-bold text-muted">AREA</label>
        <select name="area_id" id="area_select" class="form-select" required>
            <option value="">Select Area</option>
            </select>
    </div>

    <div class="col-md-4">
        <label class="form-label small fw-bold text-muted">DATE RANGE</label>
        <input type="date" name="from_date" class="form-control" value="{{ request('from_date', date('Y-m-d')) }}">
    </div>

    <div class="col-md-2">
        <button type="submit" class="btn btn-dark w-100">Get Orders</button>
    </div>
</form>

<div class="card mt-4 shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Order ID</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th class="text-end pe-4">Status</th>
                    <th class="text-end pe-4">Delivered Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="ps-4 fw-bold">#{{ $order->unique_order_id }}</td>
                    <td>{{ $order->delivery_name }}</td>
                    <td class="fw-bold">RS {{ number_format($order->total_amount, 0) }}</td>
                    <td class="text-end pe-4"><span class="badge bg-success-light text-success">DELIVERED</span></td>
                    <td class="text-end pe-4"><span class="badge bg-success-light text-success">{{ $order->order_delivery_time}}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-4 text-muted">No orders found for this area.</td></tr>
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

@section('scripts')
<script>
$(document).ready(function() {
    var allAreas = @json($allAreas);
    var selectedArea = "{{ request('area_id') }}";

    function loadAreas(branchElement) {
        let areaIds = $(branchElement).find(':selected').data('areas'); // [1, 2, 5]
        let areaDrop = $('#area_select');
        
        areaDrop.empty().append('<option value="">Select Area</option>');
        
        if(areaIds) {
            // Agar areaIds string hai (JSON), toh parse karein
            if(typeof areaIds === 'string') areaIds = JSON.parse(areaIds);

            areaIds.forEach(id => {
                let area = allAreas.find(x => x.id == id);
                if(area) {
                    let selected = (id == selectedArea) ? 'selected' : '';
                    areaDrop.append(`<option value="${id}" ${selected}>${area.name}</option>`);
                }
            });
        }
    }

    // Trigger on change
    $('#branch_select').on('change', function() {
        loadAreas(this);
    });

    // Trigger on page load if branch is already selected
    if($('#branch_select').val()) {
        loadAreas('#branch_select');
    }
});
</script>
@endsection