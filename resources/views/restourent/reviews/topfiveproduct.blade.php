@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12 col-lg-12 mx-auto">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title fw-bold mb-0">🏆 Top 5 Selling Products</h4>
                            <small class="text-muted">Analysis based on total units sold</small>
                        </div>
                        <i class="fa fa-chart-line text-primary fs-3"></i>
                    </div>
                    
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-borderless align-middle">
                                <thead class="text-muted small text-uppercase" style="background: #fafafa;">
                                    <tr>
                                        <th class="ps-3">Product Name</th>
                                        <th class="text-center">Units Sold</th>
                                        <th class="text-center">Market Share</th>
                                        <th class="text-end pe-3">Total Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $maxSold = $topProducts->first()->total_sold ?? 1; @endphp
                                    @foreach($topProducts as $index => $product)
                                    @php 
                                        $percentage = ($product->total_sold / $maxSold) * 100;
                                        $colors = ['bg-primary', 'bg-success', 'bg-info', 'bg-warning', 'bg-danger'];
                                    @endphp
                                    <tr class="border-bottom">
                                        <td class="ps-3 py-3">
                                            <div class="d-flex align-items-center">
                                                <span class="badge bg-light text-dark me-2">{{ $index + 1 }}</span>
                                                <span class="fw-bold">{{ $product->item_name_snapshot }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center fw-bold text-dark">
                                            {{ number_format($product->total_sold) }}
                                        </td>
                                        <td style="width: 200px;">
                                            <div class="progress" style="height: 6px; background-color: #eee;">
                                                <div class="progress-bar {{ $colors[$index] ?? 'bg-primary' }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $percentage }}%" 
                                                     aria-valuenow="{{ $percentage }}" 
                                                     aria-valuemin="0" 
                                                     aria-valuemax="100">
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end pe-3">
                                            <span class="text-success fw-bold">PKR {{ number_format($product->total_revenue, 2) }}</span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if($topProducts->isEmpty())
                            <div class="text-center py-5">
                                <p class="text-muted">No sales data recorded yet.</p>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-light-soft border-0 text-center py-3">
                        <p class="mb-0 small text-muted">Data updates automatically upon every completed order.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection