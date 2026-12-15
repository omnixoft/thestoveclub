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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @include('restourent.website.partials.fb_pixel')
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
        color: #f39c12 !important;
        border: 2px solid #f39c12 !important;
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
        background: #f39c12 !important;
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
        background-color: #f39c12;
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
        border-color: #f39c12 !important;
        box-shadow: 0 0 0 4px rgba(255, 69, 0, 0.1) !important;
    }

    .btn-orange {
        background-color: #f39c12;
        color: white;
        border-radius: 10px;
        font-weight: 700;
        border: none;
        transition: 0.3s;
    }

    .btn-orange:hover {
        background-color: #f39c12;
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
        border-color: #e7a85b;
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
        background-color: #f39c12;
        border-color: #f39c12;
    }
</style>
<style>
    :root {
        --primary: #f39c12;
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
                <span class=""><img src="{{ asset('public/restaurant/logos/'.$restaurant->logo) }}" alt="" height="50"
                        width="50" style="border-radius: 50%">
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
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Full Name</label>
                                <input type="text" name="delivery_name" class="form-control custom-input"
                                    placeholder="Enter your name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Mobile Number</label>
                                <div>
                                    <input id="phone" type="tel" name="delivery_phone"
                                        class="form-control custom-input w-100" placeholder="  Mobile Number">
                                </div>
                                {{--
                                <link rel="stylesheet"
                                    href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css" />

                                <script
                                    src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js">
                                </script> --}}

                            </div>
                            <!--<div class="col-md-4">-->
                            <!--    <label class="form-label small fw-bold"> Address</label>-->
                            <!--    <input type="text" name="delivery_address" placeholder="Address"-->
                            <!--        class="form-control custom-input">-->
                            <!--</div>-->
                        </div>

                        <div class="checkout-section shadow-sm mb-4 mt-4">
                            <h5 class="fw-bold mb-3 h6 text-uppercase text-muted" style="letter-spacing: 1px;">
                                Full Address (House No, Street No, Area)</h5>
                            <textarea class="form-control custom-input" rows="3" name="fulladdress"
                                placeholder="."></textarea>
                        </div>
                    </div>




                    <div class="checkout-section  mb-4">
                        <div class="review-section   mt-4 pt-4 mb-5 ">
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
                        <h5 class="fw-bold mb-4 h6 text-uppercase text-muted mt-5" style="letter-spacing: 1px;">Payment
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
                            <!--<div class="col-md-6">-->
                            <!--    <div class="payment-card shadow-sm" onclick="selectPayment('stripe')">-->
                            <!--        <div class="d-flex align-items-center">-->
                            <!--            <div class="icon-box me-3">💳</div>-->
                            <!--            <div>-->
                            <!--                <span class="d-block fw-bold">Credit/Debit Card</span>-->
                            <!--                <small class="text-muted">Pay online securely</small>-->
                            <!--            </div>-->
                            <!--        </div>-->
                            <!--    </div>-->
                            <!--</div>-->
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
                                <span class="badge  rounded-pill" style="color: #f39c12">{{ $totalQty }} {{
                                    Str::plural('Item',
                                    $totalQty) }}</span>
                            </div>

                            <div class="p-3">
                                <div class="cart-items-scroll mb-3" style="max-height: 400px; overflow-y: auto;">
                                    @forelse($cart as $id => $item)
                                    @php
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $subtotal += $itemTotal;

                                    // Data ko backend ke liye prepare kar rahe hain
                                    $variantData = json_encode($item['variant'] ?? []);
                                    $addonsData = json_encode($item['addons'] ?? []);
                                    $optionData = $item['option'] ?? '';
                                    @endphp

                                    <input type="hidden" name="items[{{ $loop->index }}][product_id]"
                                        value="{{ $item['id'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][name]"
                                        value="{{ $item['name'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][qty]"
                                        value="{{ $item['quantity'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][price]"
                                        value="{{ $item['price'] }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][variant]"
                                        value="{{ $variantData }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][option]"
                                        value="{{ $optionData }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][addons]"
                                        value="{{ $addonsData }}">
                                    <input type="hidden" name="items[{{ $loop->index }}][restaurant_id]"
                                        value="{{ $item['restaurant_id'] }}">

                                    <div class="d-flex gap-3 mb-4 border-bottom pb-3 item-row">
                                        <img src="{{ asset('public/restaurant_images/product/'.$item['image']) }}"
                                            class="rounded-3 border object-fit-cover" style="width: 65px; height: 65px;"
                                            alt="{{ $item['name'] }}">

                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="fw-bold mb-0 small text-dark">{{ $item['name'] }}</h6>

                                                    @if(!empty($item['variant']['name']))
                                                    <div style="font-size: 11px; color: #666;">Size: {{
                                                        $item['variant']['name'] }}</div>
                                                    @endif
                                                    @if(!empty($item['option']))
                                                    <div style="font-size: 11px; color: #888;">Drink: {{ $item['option']
                                                        }}</div>
                                                    @endif
                                                </div>

                                                <button type="button" onclick="changeQty('{{ $id }}', 'remove')"
                                                    class="btn btn-link p-0 text-muted">
                                                    <i class="fas fa-times small"></i>
                                                </button>
                                            </div>

                                            <div
                                                class="d-flex justify-content-between align-items-center bg-light p-2 rounded-3 mt-2">
                                                <div class="d-flex align-items-center">
                                                    <button type="button" onclick="changeQty('{{ $id }}', 'minus')"
                                                        class="btn btn-xs btn-white border rounded-circle shadow-sm py-0 px-2">-</button>
                                                    <span class="mx-3 fw-bold small">{{ $item['quantity'] }}</span>
                                                    <button type="button" onclick="changeQty('{{ $id }}', 'plus')"
                                                        class="btn btn-xs btn-white border rounded-circle shadow-sm py-0 px-2">+</button>
                                                </div>
                                                <span class="fw-bold small" style="color: #f39c12">Rs. {{
                                                    number_format($itemTotal) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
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
                                        <span>Rs. {{ $subtotal }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Delivery Fee</span>
                                        <span id="displayDeliveryFee" style="color: #f39c12">Rs. {{ $deliveryFee
                                            }}</span>
                                    </div>

                                    <input type="hidden" name="area_id" id="input_area_id" value="{{ $areaId }}">
                                    <input type="hidden" name="branch_id" id="input_branch_id" value="">
                                    <input type="hidden" name="order_type" id="input_order_type" value="delivery">
                                    <input type="hidden" name="delivery_fee" id="input_delivery_fee"
                                        value="{{ $deliveryFee }}">
                                    <input type="hidden" name="subtotal" id="input_subtotal" value="{{ $subtotal }}">
                                    <input type="hidden" name="grand_total" id="input_grand_total"
                                        value="{{ $grandTotal }}">
                                    <div class="d-flex justify-content-between mb-4">
                                        <strong class="h5">Total</strong>
                                        <strong class="h5 " id="displayGrandTotal" style="color: #f39c12">Rs. {{
                                            $grandTotal
                                            }}</strong>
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
    <footer class="bg-dark py-5 mt-5 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100 h-100"
            style="background: radial-gradient(circle at 10% 20%, rgba(243, 156, 18, 0.05) 0%, transparent 50%); pointer-events: none;">
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row gy-4 gy-lg-5">
                <div class="col-12 col-md-12 col-lg-4 text-center text-lg-start">
                    <h3 class="fw-bold text-white mb-3 responsive-h3">
                        {{$restaurant->name}}<span style="color: #f39c12;">.</span>
                    </h3>
                    <p class="text-white-50 mb-4 mx-auto mx-lg-0 pe-lg-5 responsive-p"
                        style="line-height: 1.6; max-width: 400px;">
                        Premium food experience delivered with love. We ensure the highest quality ingredients for every
                        bite.
                    </p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <a href="{{$restaurant->facebook_social_link}}" target="_blank" class="social-icon-btn">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="{{$restaurant->instagram_social_link}}" target="_blank" class="social-icon-btn">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="{{$restaurant->youtube_social_link}}" target="_blank" class="social-icon-btn">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4 text-center text-md-start">
                    <h6 class="text-white fw-bold mb-3 text-uppercase tracking-wider responsive-h6"
                        style="letter-spacing: 1px;">
                        Contact Details</h6>
                    <ul class="list-unstyled text-white-50 footer-contact mb-0">
                        <li
                            class="d-flex align-items-start justify-content-center justify-content-md-start mb-2 responsive-li">
                            <i class="bi bi-geo-alt-fill me-2 text-warning"></i>
                            <span>{{$restaurant->address}}</span>
                        </li>
                        <li
                            class="d-flex align-items-center justify-content-center justify-content-md-start mb-2 responsive-li">
                            <i class="bi bi-telephone-fill me-2 text-warning"></i>
                            <span>{{$restaurant->phone}}</span>
                        </li>
                        <li
                            class="d-flex align-items-start justify-content-center justify-content-md-start mb-2 responsive-li">
                            <i class="bi bi-clock-fill me-2 text-warning"></i>
                            <span>{{ $restaurant->business_hours }}</span>
                        </li>
                    </ul>
                </div>

                <div class="col-12 col-md-6 col-lg-4 text-center text-md-start">
                    <h6 class="text-white fw-bold mb-3 text-uppercase tracking-wider responsive-h6"
                        style="letter-spacing: 1px;">
                        Newsletter</h6>
                    <p class="text-white-50 mb-3 responsive-small">Get updates on latest deals and menu items.</p>
                    <div class="input-group p-1 bg-white bg-opacity-10 rounded-pill border border-secondary border-opacity-25 mx-auto mx-md-0"
                        style="max-width: 320px;">
                        <input type="text"
                            class="form-control bg-transparent border-0 text-white ps-3 shadow-none small-placeholder"
                            placeholder="Email Address" style="font-size: 0.9rem;">
                        <button class="btn btn-warning rounded-pill px-3 py-1 fw-bold" type="button"
                            style="background: #f39c12; color: white; font-size: 0.85rem;">Join</button>
                    </div>
                </div>
            </div>

            <hr class="mt-5 mb-4 border-white opacity-10">

            <div
                class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-start">
                <p class="text-white-50 mb-0 responsive-copy">
                    © 2026 <strong>{{$restaurant->name}}</strong>. All Rights Reserved.
                </p>
                <div class="footer-bottom-links mt-2 mt-md-0">
                    <a href="#" class="text-white-50 text-decoration-none me-3 hover-white responsive-copy">Privacy
                        Policy</a>
                    <a href="#" class="text-white-50 text-decoration-none hover-white responsive-copy">Terms</a>
                </div>
            </div>
        </div>
    </footer>
    <div id="print-section" style="display:none;"></div>
@include('layouts.partials.thermal_print')

<style>
    /* Printing Styles */
    @media print {
        body * { visibility: hidden; }
        #print-section, #print-section * { visibility: visible; }
        #print-section {
            position: absolute;
            left: 0;
            top: 0;
            width: 80mm; /* Standard Thermal Paper */
            margin: 0;
            padding: 2mm;
            background: #fff;
            color: #000;
        }
        @page { margin: 0; size: auto; }
    }

    /* Professional Receipt Styling */
    .receipt-header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
    .receipt-brand { font-size: 18px; font-weight: 800; margin: 0; text-transform: uppercase; }
    .receipt-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    .receipt-table th { border-bottom: 1px solid #000; text-align: left; font-size: 12px; }
    .receipt-table td { padding: 5px 0; font-size: 12px; border-bottom: 1px dotted #eee; }
    .receipt-total-row { display: flex; justify-content: space-between; font-size: 13px; margin-top: 5px; }
    .grand-total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 16px; border-top: 1px solid #000; margin-top: 5px; padding-top: 5px; }
</style>
  <style>
        /* Desktop default fonts */
        .responsive-h3 {
            font-size: 1.75rem;
        }

        .responsive-p {
            font-size: 1rem;
        }

        .responsive-h6 {
            font-size: 1rem;
        }

        .responsive-li {
            font-size: 0.95rem;
        }

        .responsive-small {
            font-size: 0.875rem;
        }

        .responsive-copy {
            font-size: 0.85rem;
        }

        .social-icon-btn {
            width: 40px;
            height: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        /* Mobile specific adjustments */
        @media (max-width: 767.98px) {
            .responsive-h3 {
                font-size: 1.4rem;
            }

            .responsive-p {
                font-size: 0.85rem;
            }

            .responsive-h6 {
                font-size: 0.9rem;
            }

            .responsive-li {
                font-size: 0.8rem;
            }

            .responsive-small {
                font-size: 0.8rem;
            }

            .responsive-copy {
                font-size: 0.75rem;
            }

            .social-icon-btn {
                width: 35px;
                height: 35px;
                font-size: 0.9rem;
            }

            .py-5 {
                padding-top: 3rem !important;
                padding-bottom: 3rem !important;
            }
        }

        .social-icon-btn:hover {
            background: #f39c12;
            border-color: #f39c12;
            color: white;
        }

        .hover-white:hover {
            color: #f39c12 !important;
        }

        .small-placeholder::placeholder {
            font-size: 0.8rem;
        }
    </style>
    <style>
        .wa-float-circle {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 30px;
            right: 30px;
            background-color: #25d366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.4);
            z-index: 1000;
            transition: all 0.3s ease-in-out;
            text-decoration: none;
        }

        /* Hover effect: halka sa upar slide hoga aur color dark hoga */
        .wa-float-circle:hover {
            background-color: #128c7e;
            color: #fff;
            transform: translateY(-8px) scale(1.05);
        }

        /* Mobile ke liye size thoda chota */
        @media (max-width: 768px) {
            .wa-float-circle {
                width: 50px;
                height: 50px;
                bottom: 20px;
                right: 20px;
                font-size: 26px;
            }
        }

        /* Pulse animation (optional): Attention grab karne ke liye */
        .wa-float-circle::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid #25d366;
            animation: wa-pulse 2s infinite;
            z-index: -1;
        }

        @keyframes wa-pulse {
            0% {
                transform: scale(1);
                opacity: 0.8;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        /* whatsapp ico end*/
    </style>

    <a href="https://wa.me/03118135074" class="wa-float-circle" target="_blank" aria-label="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('public/assets/mycode.js') }}"></script>
    <script>
        $(document).ready(function() {
    $('.star-btn').on('click', function() {
        let index = $(this).data('index');
        $('#rating_input').val(index); // Hidden input update
        $('#rating-text').text(index + " Stars Selected");

        // UI Update: Stars ko fill karna
        $('.star-btn').each(function() {
            if ($(this).data('index') <= index) {
                $(this).removeClass('far').addClass('fas'); // Solid star
            } else {
                $(this).removeClass('fas').addClass('far'); // Empty star
            }
        });
    });
});
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        // 1. Stripe Setup (Dynamic Key from Database)
        const stripeKey = "{{ $restaurant->integration->stripe_key ?? '' }}";
        let stripe, elements, cardElement;

        if (stripeKey) {
            stripe = Stripe(stripeKey);
            elements = stripe.elements();
            cardElement = elements.create('card', { 
                hidePostalCode: true,
                style: {
                    base: { fontSize: '16px', fontFamily: '"Poppins", sans-serif' }
                }
            });
            cardElement.mount('#card-element');
        }

        // 2. Payment Card Toggle (Original Logic)
        document.querySelectorAll('.payment-card').forEach(card => {
            card.addEventListener('click', function () {
                document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('active'));
                this.classList.add('active');

                if (this.innerText.includes('Cash')) {
                    document.getElementById('payment_method').value = 'cod';
                    document.getElementById('stripe-card-container').style.display = 'none';
                } else {
                    document.getElementById('payment_method').value = 'stripe';
                    document.getElementById('stripe-card-container').style.display = 'block';
                }
            });
        });

        // 3. Form Submission
        
    });
$(document).on('submit', '.myform', async function(e) {
    e.preventDefault();
    var form = this;
    var formdata = new FormData(form);
    var paymentMethod = $('#payment_method').val();
    var submitBtn = $(form).find('button[type="submit"]');
    var originalBtnText = submitBtn.text();

    submitBtn.prop('disabled', true).text('Placing Order...');

    // Area / branch check before hitting server
    var orderType = ($('#input_order_type').val() || 'delivery').toLowerCase();
    if (orderType === 'delivery' && !$('#input_area_id').val()) {
        submitBtn.prop('disabled', false).text(originalBtnText);
        Swal.fire('Error', 'Please select your delivery area from the home page before ordering.', 'error');
        return;
    }
    if (orderType === 'pickup' && !$('#input_branch_id').val()) {
        submitBtn.prop('disabled', false).text(originalBtnText);
        Swal.fire('Error', 'Please select a pickup branch before ordering.', 'error');
        return;
    }

    $.ajax({
        url: $(form).attr('action'),
        method: 'POST',
        data: formdata,
        processData: false,
        contentType: false,
        success: function(res) {
            if(res.status === 'success') {
                if (typeof trackFbEvent === 'function') {
                    const purchaseValue = parseFloat(String(res.total).replace(/[^0-9.]/g, '')) || 0;
                    trackFbEvent('Purchase', {
                        value: purchaseValue,
                        currency: 'PKR',
                        content_type: 'product'
                    }, res.event_id);
                }
                
                // 1. Items Table Logic (Clean Variant)
                let itemsTableHtml = '';
                res.items.forEach(item => {
                    let vName = '';
                    if(item.variant) {
                        try {
                            // Agar JSON string hai toh parse karein warna clean karein
                            let parsed = (typeof item.variant === 'string' && item.variant.includes('{')) 
                                         ? JSON.parse(item.variant) 
                                         : item.variant;
                            vName = (parsed.name) ? parsed.name : parsed.toString().replace(/[\[\]"]/g, '');
                        } catch(e) { vName = item.variant.toString().replace(/[\[\]"]/g, ''); }
                    }

                    itemsTableHtml += `
                        <tr>
                            <td>
                                <b>${item.name}</b>
                                ${vName ? `<br><small style="font-size:10px;">• ${vName}</small>` : ''}
                            </td>
                            <td style="text-align:center;">${item.qty}x</td>
                            <td style="text-align:right;">${item.price}</td>
                        </tr>`;
                });

                // 2. Receipt HTML (Luxury Thermal Design)
                let receiptHtml = `
                <div style="font-family: 'Courier New', monospace;">
                    <div class="receipt-header">
                        <div class="receipt-brand">${res.restaurant}</div>
                        <div style="font-size:12px;">${res.branch} Branch</div>
                        <div style="font-size:11px; margin-top:5px;">Order #${res.order_id}</div>
                        <div style="font-size:10px;">${res.order_date || ''}</div>
                    </div>

                    <div style="font-size:11px; margin-bottom:10px;">
                        <div><b>Customer:</b> ${res.customer}</div>
                        <div><b>Contact:</b> ${res.customerphone}</div>
                            <div><b>Address:</b> ${res.customeraddress}</div>
                        <div><b>Type:</b> ${formdata.get('order_type').toUpperCase()}</div>
                    </div>

                    <table class="receipt-table">
                        <thead>
                            <tr><th>ITEM</th><th style="text-align:center;">QTY</th><th style="text-align:right;">PRICE</th></tr>
                        </thead>
                        <tbody>${itemsTableHtml}</tbody>
                    </table>

                    <div style="border-top: 1px dashed #000; margin-top:10px; padding-top:5px;">
                        <div class="receipt-total-row"><span>Subtotal:</span><span>${res.subtotal}</span></div>
                        <div class="receipt-total-row"><span>delivery Charges:</span><span>${res.fee}</span></div>
                        <div class="grand-total-row"><span>GRAND TOTAL:</span><span>RS ${res.total}</span></div>
                    </div>

                    <div style="text-align:center; margin-top:15px; font-size:11px;">
                        <div style="border: 1px solid #000; padding: 5px; margin-bottom:10px;">
                            ETA: <b>${res.eta}  </b> Mins
                        </div>
                        <p>*** THANK YOU ***</p>
                        <p style="font-size:8px; opacity:0.6;">Powered by TEAM URAAN</p>
                    </div>
                </div>`;

                // 3. Swal Popup with Print Option
                Swal.fire({
                    title: 'Order Successful!',
                    html: `<div style="text-align:left; border:1px solid #ddd; padding:10px; background:#fff;">${receiptHtml}</div>`,
                    width: '400px',
                    showCancelButton: true,
                    confirmButtonText: '<i class="fa fa-print"></i> Download Receipt',
                    confirmButtonColor: '#008060',
                    cancelButtonText: 'Ok',
                    allowOutsideClick: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        printThermal(receiptHtml);
                    }
                    localStorage.removeItem('cart');
                    window.location.href = res.redirect;
                });
            } else {
                submitBtn.prop('disabled', false).text(originalBtnText);
                Swal.fire('Error', (res && (res.message || res.error)) ? (res.message || res.error) : 'Something went wrong!', 'error');
            }
        },
        error: function(xhr) {
            submitBtn.prop('disabled', false).text(originalBtnText);
            let msg = 'Something went wrong!';
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
                else if (xhr.responseJSON.error) msg = xhr.responseJSON.error;
                else if (xhr.responseJSON.errors) {
                    const first = Object.values(xhr.responseJSON.errors)[0];
                    if (first && first[0]) msg = first[0];
                }
            }
            Swal.fire('Error', msg, 'error');
        }
    });
});

// Thermal Print Function
function printThermal(content) {
    if (typeof printThermalReceipt === 'function') {
        printThermalReceipt(content);
        return;
    }
    $('#print-section').html(content).show();
    window.print();
    $('#print-section').hide().empty();
}
    // 4. selectPayment Function (For compatibility)
    function selectPayment(method) {
        document.getElementById('payment_method').value = method;
        document.querySelectorAll('.payment-card').forEach(card => card.classList.remove('active'));
        event.currentTarget.classList.add('active');

        if (method === 'stripe') {
            $('#stripe-card-container').fadeIn();
        } else {
            $('#stripe-card-container').fadeOut();
        }
    }
    // 5. Phone Input
    const phoneInputField = document.querySelector("#phone");
    if(phoneInputField) {
        window.intlTelInput(phoneInputField, {
            initialCountry: "auto",
            geoIpLookup: function(success) {
                fetch("https://ipapi.co/json").then(res => res.json()).then(data => success(data.country_code)).catch(() => success("pk"));
            },
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
        });
    }

    // 6. Change Quantity
    function changeQty(id, action) {
        $.post("{{ route('cart.update') }}", {
            _token: "{{ csrf_token() }}",
            id: id,
            action: action,
            restaurant_id: "{{ $restaurant->id }}"
        }, function(response) {
            if(response.status == 'success') location.reload();
        });
    }

    // 7. Slider Initialization
    $(document).ready(function(){
        $(".main-slider").owlCarousel({
            items: 1, loop: true, autoplay: true, nav: true, dots: false,
            navText: ["<i class='fas fa-chevron-left'></i>","<i class='fas fa-chevron-right'></i>"],
            smartSpeed: 800
        });
    });
    </script>

    <script>
        $(document).ready(function() {
    // 1. LocalStorage se values fetch karein
    let orderType = localStorage.getItem('orderType') || 'delivery';
    let areaId = localStorage.getItem('areas');
    let branchId = localStorage.getItem('selectedBranchId');
    let deliveryFee = parseFloat(localStorage.getItem('selectedDeliveryFee')) || 0;
    let subtotal = parseFloat("{{ $subtotal }}");

    if (typeof trackFbEvent === 'function') {
        trackFbEvent('InitiateCheckout', {
            value: parseFloat("{{ $grandTotal }}") || subtotal,
            currency: 'PKR',
            num_items: {{ count($cart) }}
        });
    }

    // 2. Order Type set karein
    $('#input_order_type').val(orderType);

    if (orderType === 'delivery') {
        // Agar delivery hai to Area ID set karein
        if(areaId) {
            $('#input_area_id').val(areaId);
            console.log("Area ID set from LocalStorage:", areaId);
        }
        
        // Price Update Logic
        $('#input_delivery_fee').val(deliveryFee);
        $('#displayDeliveryFee').text('Rs. ' + deliveryFee);
        
        let grandTotal = subtotal + deliveryFee;
        $('#displayGrandTotal').text('Rs. ' + grandTotal.toFixed(2));
        $('#input_grand_total').val(grandTotal.toFixed(2));

    } else if (orderType === 'pickup') {
        // Agar pickup hai to Branch ID set karein aur area_id empty rakhein
        $('#input_area_id').val(''); 
        $('#input_branch_id').val(branchId);
        
        // Fee zero karein
        $('#input_delivery_fee').val(0);
        $('#displayDeliveryFee').text('Rs. 0 (Pickup)');
        
        $('#displayGrandTotal').text('Rs. ' + subtotal.toFixed(2));
        $('#input_grand_total').val(subtotal.toFixed(2));
    }
});



    </script>