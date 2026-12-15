@foreach ($products as $product)
<div class="col-xxl-3 col-xl-4 col-sm-6">
    <div class="card product-card h-100 shadow-sm" 
         onclick="addToCart('{{ $product->name }}', {{ $product->price }}, '{{ asset('storage/' . $product->image) }}')">
        <div class="product-img-container">
            <img src="{{ asset('storage/' . $product->image) }}" 
                 onerror="this.src='{{ asset('restaurant_images/product/burger.jpg') }}'" 
                 class="img-fluid">
            <span class="position-absolute top-0 start-0 m-3 badge bg-white text-success rounded-pill shadow-sm py-2 px-3 fw-bold" style="font-size: 10px;">Available</span>
        </div>
        <div class="card-body pt-1">
            <h6 class="fw-800 text-dark mb-2">{{ $product->name }}</h6>
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-primary fw-bold fs-5">RS {{ number_format($product->price, 0) }}</span>
                <div class="btn btn-light btn-sm rounded-3"><i class="fa fa-plus"></i></div>
            </div>
        </div>
    </div>
</div>
@endforeach

@if($products->isEmpty())
<div class="col-12 text-center py-5">
    <h5 class="text-muted">No products found in this category.</h5>
</div>
@endif