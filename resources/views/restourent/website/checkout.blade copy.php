<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<style>
    /* General Styling */
    body {
        background-color: #f4f4f4;
        font-family: 'Poppins', sans-serif;
    }

    /* Slider Customization */
    /* --- Banner Main Container --- */
    .slider-bg {
        height: 500px;
        /* Desktop height */
        background-size: cover;
        background-position: center;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Dark Overlay taake text saaf nazar aie */
    .slider-bg::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* background: rgba(0, 0, 0, 0.3); Halfa black shadow */
        z-index: 1;
    }

    /* Banner Text Caption */
    .caption {
        position: relative;
        z-index: 2;
        /* Overlay ke upar */
        text-align: center;
        color: #ffffff;
    }

    .italic-text {
        font-style: italic;
        text-shadow: 2px 4px 10px rgba(0, 0, 0, 0.5);
    }

    /* --- Prev/Next Buttons (Owl Carousel) --- */
    .main-slider .owl-nav button {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: rgba(220, 53, 69, 0.8) !important;
        /* Pizza Max Red color */
        color: #fff !important;
        width: 50px;
        height: 50px;
        border-radius: 50% !important;
        font-size: 24px !important;
        transition: all 0.3s ease;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid transparent !important;
    }

    .main-slider .owl-nav button:hover {
        background: #ffffff !important;
        color: #dc3545 !important;
        border: 2px solid #dc3545 !important;
    }

    /* Arrows ki position adjust karna */
    .main-slider .owl-prev {
        left: 20px;
    }

    .main-slider .owl-next {
        right: 20px;
    }

    /* Bottom Dots (Pagination) */
    .main-slider .owl-dots {
        position: absolute;
        bottom: 20px;
        width: 100%;
        text-align: center;
    }

    .main-slider .owl-dot span {
        width: 12px !important;
        height: 12px !important;
        background: rgba(255, 255, 255, 0.5) !important;
    }

    .main-slider .owl-dot.active span {
        background: #dc3545 !important;
        /* Active dot red */
    }

    /* --- Mobile Responsiveness --- */
    @media (max-width: 768px) {
        .slider-bg {
            height: 250px;
            /* Mobile par banner chota ho jaye */
        }

        .main-slider .owl-nav button {
            width: 35px;
            height: 35px;
            font-size: 16px !important;
        }

        .display-3 {
            font-size: 2rem !important;
            /* Heading choti mobile ke liye */
        }
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.4);
    }

    .caption {
        position: relative;
        z-index: 2;
        text-align: center;
    }

    .italic-text {
        font-style: italic;
        text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
    }

    /* Sticky Category Strip */
    .category-strip {
        top: 56px;
        z-index: 1000;
        padding: 10px 10px
    }

    .cat-link {
        text-decoration: none;
        color: #333;
        padding: 10px 18px;
        border-radius: 25px;
        font-weight: 500;
        font-size: 14px;
        white-space: nowrap;
        transition: 0.3s;
    }

    .cat-link.active,
    .cat-link:hover {
        background-color: #dc3545;
        color: #fff;
    }

    /* Card Effects */
    .deal-card,
    .pizza-card {
        border: none;
        transition: 0.3s;
        border-radius: 12px;
    }

    .deal-card:hover,
    .pizza-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }

    .scroll-hide::-webkit-scrollbar {
        display: none;
    }

    /* Responsive Tweaks */
    @media (max-width: 768px) {
        .slider-bg {
            height: 250px;
        }

        .display-3 {
            font-size: 2rem;
        }
    }
</style>

<style>
    /* Professional Overrides */
    body {
        background-color: #fcfcfc;
        color: #2d3436;
    }

    .checkout-section {
        background: #ffffff;
        border-radius: 16px;
        padding: 2rem;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .cart-sidebar {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .custom-input {
        background-color: #f8f9fa !important;
        border: 1px solid #e9ecef !important;
        border-radius: 10px !important;
        padding: 12px 15px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .custom-input:focus {
        background-color: #fff !important;
        border-color: #ff4500 !important;
        box-shadow: 0 0 0 4px rgba(255, 69, 0, 0.1) !important;
    }

    .btn-orange {
        background-color: #ff4500;
        color: white;
        border-radius: 10px;
        font-weight: 700;
        border: none;
        transition: 0.3s;
    }

    .btn-orange:hover {
        background-color: #e63e00;
        color: white;
        transform: translateY(-2px);
    }

    .payment-card {
        border: 2px solid #f1f2f6;
        padding: 1rem;
        border-radius: 12px;
        display: flex;
        align-items: center;
        cursor: pointer;
        transition: 0.3s;
        background: #fff;
    }

    .payment-card.active {
        border-color: #ff4500;
        background-color: #fffaf9;
    }

    .icon-box {
        width: 40px;
        height: 40px;
        background: #f8f9fa;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<style>
    .hover-white:hover {
        color: white !important;
        padding-left: 5px;
        transition: 0.3s;
    }

    .btn-outline-light:hover {
        background-color: #EE2A00;
        border-color: #EE2A00;
    }
</style>
<style>
    :root {
        --primary: #EE2A00;
        --dark: #121212;
        --light-grey: #f8f9fa;
        --text-main: #2d3436;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #fcfcfc;
        color: var(--text-main);
    }

    /* Navbar */
    .main-nav {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .brand-dot {
        width: 12px;
        height: 12px;
        background: var(--primary);
        border-radius: 3px;
        display: inline-block;
    }

    .icon-circle {
        width: 35px;
        height: 35px;
        background: rgba(238, 42, 0, 0.1);
        color: var(--primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cart-wrapper {
        position: relative;
        font-size: 1.4rem;
        cursor: pointer;
    }

    .cart-count {
        position: absolute;
        top: -5px;
        right: -10px;
        background: var(--primary);
        color: white;
        font-size: 0.65rem;
        padding: 2px 6px;
        border-radius: 50px;
    }

    /* Hero Slider */
    .hero-slide {
        height: 60vh;
        min-height: 400px;
        background-size: cover;
        background-position: center;
        /* border-radius: 0 0 40px 40px; */
    }

    /* Category Strip */
    .category-wrapper {
        top: 58px;
        background: linear-gradient(4000deg, #000000, #b30000ea);


        z-index: 999;
    }

    .cat-pill {
        text-decoration: none;
        color: #666;
        background: var(--light-grey);
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: 0.3s;
        display: flex;
        align-items: center;
        border: 1px solid transparent;
        white-space: nowrap;
    }

    .cat-pill.active,
    .cat-pill:hover {
        background: #fff;
        color: var(--primary);
        border-color: var(--primary);
        box-shadow: 0 4px 15px rgba(238, 42, 0, 0.1);
    }

    /* Product Card - Horizontal Premium */
    .product-card-horizontal {
        background: white;
        border-radius: 20px;
        display: flex;
        overflow: hidden;
        height: 160px;
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.02);
    }

    .product-card-horizontal:hover {
        transform: scale(1.02);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.08);
    }

    .img-container {
        width: 40%;
    }

    .img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-info {
        width: 60%;
        padding: 15px;
        display: flex;
        flex-direction: column;
    }

    .price-tag {
        font-weight: 800;
        color: var(--dark);
        font-size: 1.1rem;
    }

    .btn-add {
        background: var(--dark);
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        transition: 0.3s;
    }

    .btn-add:hover {
        background: var(--primary);
        transform: rotate(90deg);
    }

    .title-line {
        width: 50px;
        height: 4px;
        background: var(--primary);
        margin-top: 8px;
        border-radius: 2px;
    }

    /* Footer */
    .main-footer {
        background: var(--dark);
        padding-top: 80px;
    }

    .social-links a {
        width: 40px;
        height: 40px;
        background: #222;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        text-decoration: none;
        transition: 0.3s;
    }

    .social-links a:hover {
        background: var(--primary);
    }

    /* Utilities */
    .scroll-hide::-webkit-scrollbar {
        display: none;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }


    .cart-count {
        transition: all 0.3s ease;
        transform: scale(1);
    }

    /* Jab count change ho toh thoda bara ho kar wapis aye */
    .cart-count.bump {
        transform: scale(1.4);
        background-color: #28a745;
        /* Success Green for a second */
    }

    .btn-add.bg-success {
        background-color: #28a745 !important;
        border-color: #28a745 !important;
    }

    .offcanvas-footer {
        background-color: #fff;
        box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.05);
    }

    .quantity-control button {
        border: none;
        background: none;
        color: var(--primary);
    }

    .quantity-control span {
        min-width: 30px;
        text-align: center;
    }

    #cartItemsList {
        max-height: 60vh;
        overflow-y: auto;
    }

    /* Scrollbar styling */
    #cartItemsList::-webkit-scrollbar {
        width: 4px;
    }

    #cartItemsList::-webkit-scrollbar-thumb {
        background: #eee;
        border-radius: 10px;
    }

    .offcanvas-footer {
        display: none;
        /* Pehle se hide rakhein */
    }

    /* Section & Category Headers */
    .category-block {
        margin-bottom: 3rem;
        scroll-margin-top: 100px;
    }

    .category-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--dark);
        letter-spacing: -0.5px;
    }

    .subcategory-label {
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--primary);
        font-weight: 700;
        display: block;
        margin-bottom: 10px;
    }

    /* Enhanced Product Card */
    .product-card-premium {
        background: #ffffff;
        border-radius: 20px;
        display: flex;
        padding: 12px;
        gap: 15px;
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
    }

    .product-card-premium:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
        border-color: rgba(238, 42, 0, 0.2);
    }

    .card-img-wrapper {
        width: 110px;
        height: 110px;
        min-width: 110px;
        position: relative;
    }

    .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 15px;
    }

    .card-content {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 100%;
    }

    .item-meta {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        background: #fff0ed;
        color: var(--primary);
    }
</style>


<body>



    <nav class="navbar navbar-expand-lg sticky-top main-nav" style="z-index: 9999 !important;">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <span class=""><img src="{{ asset('restaurant/logos/'.$restaurant->logo) }}" alt="" height="50"
                        width="50">
                    <span class="ms-2 fw-bold">{{$restaurant->name}}</span>
            </a>

            <div class="delivery-badge d-none d-md-flex align-items-center ms-4 me-auto">
                {{-- <div class="icon-circle me-2"><i class="fas fa-map-marker-alt"></i></div> --}}
                {{-- <div class="text-start">
                    <small class="d-block opacity-75">Deliver to</small>
                    <span class="fw-semibold">Select Location <i class="fas fa-chevron-down small"></i></span>
                </div> --}}
            </div>

            {{-- <div class="nav-actions d-flex align-items-center">
                <div class="cart-wrapper ms-3" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar"
                    style="cursor: pointer;">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count">0</span>
                </div>
            </div> --}}
        </div>
    </nav>

    <div class="container py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item small"><a href="#" class="text-decoration-none text-muted">Home</a></li>
                <li class="breadcrumb-item small active text-danger fw-bold" aria-current="page">Checkout</li>
            </ol>
        </nav>
        @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li><i class="fas fa-exclamation-circle me-2"></i>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <form action="{{ route('order.place') }}" class="myform" method="POST">
            @csrf
            <div class="row g-4">

                <div class="col-lg-8">
                    <div class="checkout-section shadow-sm mb-4">
                        <h5 class="fw-bold mb-4 h6 text-uppercase text-muted" style="letter-spacing: 1px;">Customer
                            Information</h5>
                        <div class="row g-3">
                            {{-- <div class="col-md-4"> --}}
                                {{-- <label class="form-label small fw-bold">Full Name</label> --}}
                                {{-- <input type="text" name="order_type" value="delivery"
                                    class="form-control custom-input" placeholder="Enter your name">
                                --}}
                                {{--
                            </div> --}}
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" name="delivery_name" class="form-control custom-input"
                                    placeholder="Enter your name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Mobile Number</label>
                                <div>
                                    <input id="phone" type="tel" name="delivery_phone"
                                        class="form-control custom-input w-100">
                                </div>
                                <link rel="stylesheet"
                                    href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />

                                <script
                                    src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js">
                                </script>

                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold">Email Address</label>
                                <input type="email" name="delivery_address" class="form-control custom-input"
                                    placeholder="name@example.com">
                            </div>
                        </div>

                           <div class="checkout-section shadow-sm mb-4 mt-4">
                        <h5 class="fw-bold mb-3 h6 text-uppercase text-muted" style="letter-spacing: 1px;">Special
                            Instructions (Optional)</h5>
                        <textarea class="form-control custom-input" rows="3" name="fulladdress"
                            placeholder="Allergies, door codes, or delivery notes..."></textarea>
                    </div>
                    </div>

               

                    <div class="checkout-section shadow-sm mb-4">    
                    <div class="review-section shadow-sm  mt-4 pt-4 ">
                            <h6 class="fw-bold mb-3 h6 text-uppercase text-muted" style="letter-spacing: 1px;">
                                Leave a Review <small class="text-lowercase" style="font-size: 10px;">(Optional)</small>
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="star-rating"
                                            style="color: #f39c12; cursor: pointer; font-size: 1.4rem;">
                                            <i class="far fa-star star-btn" data-index="1"></i>
                                            <i class="far fa-star star-btn" data-index="2"></i>
                                            <i class="far fa-star star-btn" data-index="3"></i>
                                            <i class="far fa-star star-btn" data-index="4"></i>
                                            <i class="far fa-star star-btn" data-index="5"></i>
                                        </div>
                                        <span id="rating-text" class="small text-muted">Tap to rate</span>
                                        <input type="hidden" name="rating" id="rating_input" value="">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <textarea class="form-control custom-input" name="review_comment" rows="2"
                                        placeholder="How was your experience today?"></textarea>
                                </div>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-4 h6 text-uppercase text-muted" style="letter-spacing: 1px;">Payment
                            Method</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="payment-card active shadow-sm" onclick="selectPayment('cod')">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box me-3">💵</div>
                                        <div>
                                            <span class="d-block fw-bold">Cash On Delivery</span>
                                            <small class="text-muted">Pay at your doorstep</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="payment-card shadow-sm" onclick="selectPayment('stripe')">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box me-3">💳</div>
                                        <div>
                                            <span class="d-block fw-bold">Credit/Debit Card</span>
                                            <small class="text-muted">Pay online securely</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="stripe-card-container" class="mt-4" style="display: none;">
                            <label class="form-label small fw-bold">Card Details</label>
                            <div id="card-element" class="form-control p-3 custom-input">
                            </div>
                            <div id="card-errors" class="text-danger small mt-2" role="alert"></div>
                        </div>
                    </div>

                    <input type="hidden" name="payment_method" id="payment_method" value="cod">
                    <input type="hidden" name="stripe_token" id="stripe_token">
                </div>
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 100px;">
                        <div class="cart-sidebar shadow-sm bg-white rounded-3 overflow-hidden">
                            <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light">
                                <h6 class="fw-bold mb-0">Order Summary</h6>
                                @php
                                // Controller se aane wala $cart use ho raha hai
                                $totalQty = array_sum(array_column($cart, 'quantity'));
                                $subtotal = 0;
                                @endphp
                                <span class="badge bg-danger rounded-pill">{{ $totalQty }} {{ Str::plural('Item',
                                    $totalQty) }}</span>
                            </div>

                            <div class="p-3">
                                <div class="cart-items-scroll mb-3" style="max-height: 400px; overflow-y: auto;">
                                    @forelse($cart as $id => $item)
                                    @php
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $subtotal += $itemTotal;
                                    @endphp

                                    <input type="hidden" name="items[{{ $loop->index }}][product_id]"
                                        value="{{ $item['id'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][name]"
                                        value="{{ $item['name'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][qty]"
                                        value="{{ $item['quantity'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][price]"
                                        value="{{ $item['price'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][restaurant_id]"
                                        value="{{ $item['restaurant_id'] }}">

                                    <div class="d-flex gap-3 mb-4 border-bottom pb-3 item-row">
                                        <img src="{{ asset('restaurant_images/product/'.$item['image']) }}"
                                            class="rounded-3 border object-fit-cover" style="width: 65px; height: 65px;"
                                            alt="{{ $item['name'] }}">

                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <h6 class="fw-bold mb-1 small text-dark">{{ $item['name'] }}</h6>
                                                <button type="button" onclick="changeQty({{ $item['id'] }}, 'remove')"
                                                    class="btn btn-link p-0 text-muted">
                                                    <i class="fas fa-times small"></i>
                                                </button>
                                            </div>

                                            <div
                                                class="d-flex justify-content-between align-items-center bg-light p-2 rounded-3 mt-2">
                                                <div class="d-flex align-items-center">
                                                    <button type="button"
                                                        onclick="changeQty({{ $item['id'] }}, 'minus')"
                                                        class="btn btn-xs btn-white border rounded-circle shadow-sm py-0 px-2">-</button>
                                                    <span class="mx-3 fw-bold small">{{ $item['quantity'] }}</span>
                                                    <button type="button" onclick="changeQty({{ $item['id'] }}, 'plus')"
                                                        class="btn btn-xs btn-white border rounded-circle shadow-sm py-0 px-2">+</button>
                                                </div>
                                                <span class="fw-bold text-danger small">Rs. {{ number_format($itemTotal)
                                                    }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="text-center py-4">
                                        <i class="fas fa-shopping-basket fa-3x text-light mb-2"></i>
                                        <p class="text-muted small">Your cart is empty</p>
                                    </div>
                                    @endforelse
                                </div>

                                @php
                                $subtotal = 0;
                                foreach($cart as $item) {
                                $subtotal += ($item['price'] * $item['quantity']);
                                }
                                $grandTotal = $subtotal + $deliveryFee;
                                @endphp

                                <div class="billing-details small">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <span>Rs. {{ number_format($subtotal) }}</span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Delivery ({{ $areaName }})</span>
                                        <span class="text-success">Rs. {{ number_format($deliveryFee) }}</span>
                                    </div>

                                    <input type="hidden" name="area_id" value="{{ $areaId }}">
                                    <input type="hidden" name="delivery_fee" value="{{ $deliveryFee }}">
                                    <input type="hidden" name="subtotal" value="{{ $subtotal }}">
                                    <input type="hidden" name="grand_total" value="{{ $grandTotal }}">

                                    <div
                                        class="d-flex justify-content-between fw-bold fs-5 text-danger border-top pt-2">
                                        <span>Total</span>
                                        <span>Rs. {{ number_format($grandTotal) }}</span>
                                    </div>
                                </div>

                                <button type="submit"
                                    class="btn btn-orange btn-save w-100 py-3 fw-bold mt-3 shadow rounded-3 {{ count($cart) == 0 ? 'disabled' : '' }}">
                                    PLACE ORDER <i class="fas fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <input type="hidden" name="payment_method" id="payment_method" value="cod">
            {{-- <div id="card-element" class="form-control p-3"></div>
            <div id="card-errors" class="text-danger small mt-2"></div> --}}

            <input type="hidden" name="stripe_token" id="stripe_token">

        </form>

    </div>

    <footer class="main-footer">
        <div class="container">
            <div class="row gy-5">
                <div class="col-lg-4">
                    <h3 class="fw-bold text-white mb-4">{{$restaurant->name}}<span class="text-danger">.</span></h3>
                    <p class="text-white mb-4 pe-lg-5">Premium food experience delivered with love. We ensure the
                        highest quality ingredients for every bite.</p>
                    <div class="social-links d-flex gap-3">
                        {{-- <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a> --}}
                    </div>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white fw-bold mb-4">Contact Details</h6>
                    <ul class="list-unstyled text-white footer-contact">
                        <li class="mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i> {{$restaurant->address}}
                        </li>
                        <li class="mb-3"><i class="fas fa-phone-alt text-danger me-2"></i> {{$restaurant->phone}}</li>
                        <li class="mb-3"><i class="fas fa-clock text-danger me-2"></i> {{ $restaurant->business_hours }}
                        </li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="text-white fw-bold mb-4">Newsletter</h6>
                    <p class="small text-white">Get updates on our latest deals and menu items.</p>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-dark border-0 text-white" placeholder="Email Address">
                        <button class="btn btn-danger" type="button">Join</button>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4 border-secondary opacity-25">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pb-4">
                <p class="small text-white mb-0">© 2025 {{$restaurant->name}}. Crafted by <a href="#"
                        class="text-white">TeamUraan</a></p>
                <div class="footer-bottom-links small mt-3 mt-md-0">
                    <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
                    <a href="#" class="text-white text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script src="https://js.stripe.com/v3/"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('public/assets/mycode.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

    // Stripe Setup
    const stripe = Stripe('YOUR_STRIPE_PUBLISHABLE_KEY'); // Replace with your key
    const cardElementDiv = document.getElementById('card-element');
    const elements = stripe.elements();
    const cardElement = elements.create('card', { hidePostalCode: true });
    cardElement.mount(cardElementDiv);

    // Payment Card Toggle
    document.querySelectorAll('.payment-card').forEach(card => {
        card.addEventListener('click', function () {
            document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            if (this.innerText.includes('Cash')) {
                document.getElementById('payment_method').value = 'cod';
                cardElementDiv.style.display = 'none';
            } else {
                document.getElementById('payment_method').value = 'stripe';
                cardElementDiv.style.display = 'block';
            }
        });
    });

    // Initially hide card element if COD is default
    if(document.getElementById('payment_method').value === 'cod') {
        cardElementDiv.style.display = 'none';
    }

    // AJAX Form Submission
    $(document).on('submit', '.myform', async function(e) {
        e.preventDefault();
        var form = this;
        var paymentMethod = $('#payment_method').val();

        // COD → normal AJAX submit
        if(paymentMethod === 'cod') {
            var formdata = new FormData(form);
            myAjax($(form).attr('action'), formdata, $(form).attr('method'));
            return;
        }

        // Stripe → create payment method token first
        const { paymentMethod: stripePaymentMethod, error } = await stripe.createPaymentMethod({
            type: 'card',
            card: cardElement,
        });

        if(error) {
            $('#card-errors').text(error.message);
            return;
        }

        // Add token to hidden input
        $('#stripe_token').val(stripePaymentMethod.id);

        // Send form via AJAX
        // var formdata = new FormData(form);
        // myAjax($(form).attr('action'), formdata, $(form).attr('method'));
    });

});
    </script>

    <script>
        function selectPayment(method) {
    // Hidden input update karein
    document.getElementById('payment_method').value = method;
    
    // UI Classes update karein
    document.querySelectorAll('.payment-card').forEach(card => {
        card.classList.remove('active');
    });
    event.currentTarget.classList.add('active');

    // Card element show/hide karein
    const cardContainer = document.getElementById('stripe-card-container');
    if (method === 'stripe') {
        $(cardContainer).fadeIn();
    } else {
        $(cardContainer).fadeOut();
    }
}

// Stripe initialization (as per your existing code)
const stripe = Stripe('YOUR_STRIPE_PUBLISHABLE_KEY');
const elements = stripe.elements();
const cardElement = elements.create('card', {
    style: {
        base: {
            fontSize: '16px',
            color: '#32325d',
            fontFamily: '"Poppins", sans-serif',
            '::placeholder': { color: '#aab7c4' },
        },
    },
    hidePostalCode: true
});
cardElement.mount('#card-element');
    </script>

    <script>
        const phoneInputField = document.querySelector("#phone");
  const phoneInput = window.intlTelInput(phoneInputField, {
    // Auto detect country based on IP
    initialCountry: "auto",
    geoIpLookup: function(success, failure) {
        fetch("https://ipapi.co/json")
        .then(res => res.json())
        .then(data => success(data.country_code))
        .catch(() => success("pk")); // Fail ho to Pakistan default
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
  });
    </script>
    <script>
        function changeQty(id, action) {
    $.post("{{ route('cart.update') }}", {
        _token: "{{ csrf_token() }}",
        id: id,
        action: action,
        restaurant_id: "{{ $restaurant->id }}" // Ye dena lazmi hai session key ke liye
    }, function(response) {
        if(response.status == 'success') {
            location.reload(); // Checkout par refresh se calculations update ho jayengi
        }
    });
}
    </script>
    <script>
        $(document).ready(function(){
            $(".main-slider").owlCarousel({
                items: 1,
                loop: true,
                autoplay: true,
                nav: true,
                dots: false,
                navText: ["<i class='fas fa-chevron-left'></i>","<i class='fas fa-chevron-right'></i>"],
                smartSpeed: 800
            });
        });
    </script>
</body>

</html>


<script>
    document.addEventListener('DOMContentLoaded', () => {
    const navLinks = document.querySelectorAll('.cat-link');
    const sections = document.querySelectorAll('h3[id]'); // Saare headings jinme ID hai

    // 1. Smooth Scroll on Click
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const targetId = link.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            // Offset calculation (agar header sticky hai toh uski height minus karein)
            const offset = 120; 
            const targetPosition = targetSection.getBoundingClientRect().top + window.pageYOffset - offset;

            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        });
    });

    // 2. Active Class on Scroll (Scrollspy)
    const observerOptions = {
        root: null,
        rootMargin: '-150px 0px -70% 0px', // Screen ke beech me aate hi active hoga
        threshold: 0
    };

    const observerCallback = (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Pehle purane active links hatao
                navLinks.forEach(link => link.classList.remove('active'));
                
                // Current section ka link active karo
                const activeLink = document.querySelector(`.cat-link[href="#${entry.target.id}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                    
                    // Mobile par active category ko center me scroll karna
                    activeLink.scrollIntoView({
                        behavior: 'smooth',
                        inline: 'center',
                        block: 'nearest'
                    });
                }
            }
        });
    };

    const observer = new IntersectionObserver(observerCallback, observerOptions);
    sections.forEach(section => observer.observe(section));
});
</script>