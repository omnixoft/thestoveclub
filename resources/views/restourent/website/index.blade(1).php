<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$restaurant->name}} | Premium Dining</title>
    <link rel="icon" type="image/png" href="{{ asset('public/restaurant/logos/'.$restaurant->logo) }}">
    <link rel="stylesheet" href="">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @if(isset($restaurant->integration->fb_pixel_id))
    <script>
        !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  
  fbq('init', '{{ $restaurant->integration->fb_pixel_id }}');
  fbq('track', 'PageView');
    </script>
    @endif
</head>
  <style>
        /* Hero Banner Container */
        .hero-banner-container {
            width: 100%;
            overflow: hidden;
        }

        /* Image responsive style */
        .hero-img {
            width: 100%;
            height: auto;
            /* Auto height taake image puri dikhe */
            object-fit: contain;
            /* Puri image dikhane ke liye */
            display: block;
        }

        /* Desktop par thodi limit lagane ke liye (optional) */
        @media (min-width: 768px) {
            .hero-img {
                max-height: 600px;
                object-fit: cover;
                /* Desktop par cover hi acha lagta hai */
            }
        }

        /* Carousel controls adjustments */
        .carousel-control-prev,
        .carousel-control-next {
            width: 10%;
            z-index: 5;
        }
    </style>
    <style>
        /* 1. Wrapper: Jo Buttons aur Scroll Container ko hold karta hai */
        /* Aapka purana scroll-container design */

        .scroll-container {
            display: flex;
            overflow-x: auto;
            white-space: nowrap;
            scrollbar-width: none;
            /* Firefox */
            -webkit-overflow-scrolling: touch;
            gap: 5px;
            scroll-behavior: smooth;
            /* Padding zero kar di kyunki ab buttons side par hain */
            padding: 0;
        }

        .scroll-container::-webkit-scrollbar {
            display: none;
            /* Chrome/Safari */
        }

        /* Buttons ko static rakha taake wo apni jagah na chodein */
        .nav-scroll-btn.static-btn {
            position: relative;
            /* Absolute khatam */
            top: 0;
            transform: none;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            /* Button chhota na ho */
            background: white;
            border: 1px solid #ca9a47;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ca9a47;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            z-index: 11;
        }

        @media (max-width: 768px) {

            /* Mobile par agar aap buttons hide karna chahte hain to display: none kar sakte hain */
            /* Lekin agar rakhne hain to size thoda chhota: */
            .nav-scroll-btn.static-btn {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }
        }

        .cat-pill {
            text-decoration: none;
            color: #ca9a47;
            font-weight: 600;
            padding: 10px 15px;
            border-bottom: 3px solid transparent;
            transition: 0.3s;
            flex-shrink: 0;
            font-size: 14px;
        }

        .cat-pill.active {
            border-bottom: 3px solid #ca9a47;
            color: #ca9a47;
        }

        /* Desktop par gap thoda zyada */
        @media (min-width: 992px) {
            .scroll-container {
                gap: 15px;
            }

            .cat-pill {
                font-size: 16px;
                padding: 10px 20px;
            }
        }

        /* The "Foodpanda" style Category Banner */
        /* Banner ko full image container banane ke liye */

        .vip-section-banner {
            width: 100%;
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            /* Mobile rounded corners */
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            /* Default height for mobile */
            height: 120px;
        }

        /* Tablet screens */
        @media (min-width: 768px) {
            .vip-section-banner {
                height: 210px;
                border-radius: 20px;
            }
        }

        /* Desktop screens */
        @media (min-width: 1200px) {
            .vip-section-banner {
                height: 350px;
                /* Ya 400px jo aap pehle use kar rahe the */
            }
        }

        .vip-section-banner img {
            width: 100%;
            height: 100%;
            /* object-fit: cover; Image ko stretch hone se bachata hai */
            object-position: center;
            /* Image ka center dikhayega */
            display: block;
            transition: transform 0.5s ease;
        }

        /* Hover Effect (Optional: Professional look ke liye) */
        .vip-section-banner:hover img {
            transform: scale(1.03);
        }

        /* Image ke upar halka sa gradient (Text readability ke liye agar zaroorat ho) */
        .vip-section-banner::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 40%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.2), transparent);
            pointer-events: none;
        }

        /* Horizontal Product Card */
        .horizontal-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #f1f1f1;
            transition: 0.3s;
            padding: 15px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 15px;
            height: 100%;
            /* Card ki height barabar rakhne ke liye */
        }

        .horizontal-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }

        .product-thumb {
            width: 100px;
            height: 100px;
            min-width: 100px;
            /* Image ko dabne se bachane ke liye */
            border-radius: 15px;
            object-fit: cover;
        }

        .btn-orange-add {
            background: #f39c12;
            color: white;
            border: none;
            padding: 5px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .btn-orange-add:active {
            transform: scale(0.95);
        }

        /* --- Responsive Adjustments --- */
        @media (max-width: 575.98px) {
            .horizontal-card {
                padding: 10px;
                /* Mobile par padding kam */
                gap: 10px;
            }

            .product-thumb {
                width: 80px;
                /* Mobile par image choti */
                height: 80px;
                min-width: 80px;
            }

            .horizontal-card h6 {
                font-size: 0.9rem;
                /* Name thoda chota */
            }

            .btn-orange-add {
                padding: 4px 15px;
                font-size: 0.8rem;
            }
        }
    </style>
    <style>
        /* --- Search Bar Responsive --- */
        .professional-search {
            height: 50px;
            /* Mobile par thodi kam height */
            border-radius: 50px;
            border: 1.5px solid #ffa500;
            padding-left: 20px;
            padding-right: 55px;
            font-size: 14px;
            color: #ffa500;
            background: #fff;
            transition: all 0.3s ease;
        }

        @media (min-width: 768px) {
            .professional-search {
                height: 55px;
                font-size: 16px;
                padding-left: 30px;
            }
        }

        .search-icon-box {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            background: #ffa500;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* --- Popular Section Slider Fix --- */
        .custom-slider-box {
            display: flex;
            flex-nowrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            gap: 15px;
            padding: 5px 2px 15px 2px;
        }

        /* Hide Scrollbar for Chrome/Safari/Firefox */
        .custom-slider-box::-webkit-scrollbar {
            display: none;
        }

        .custom-slider-box {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Card Width: Mobile par choti, Desktop par bari */
        .popular-card {
            width: 180px;
            /* Mobile width */
            flex-shrink: 0;
        }

        @media (min-width: 768px) {
            .popular-card {
                width: 240px;
                /* Desktop/Tablet width */
            }
        }

        .text-orange {
            color: #ffa500;
        }

        .btn-outline-orange {
            border-color: #ffa500;
            color: #ffa500;
        }

        .btn-outline-orange:hover {
            background: #ffa500;
            color: white;
        }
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
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm py-2 px-1">
        <div class="container d-flex align-items-center justify-content-between flex-nowrap">

            <a class="navbar-brand d-flex align-items-center me-1 me-md-4" href="#">
                <img src="{{ asset('public/restaurant/logos/'.$restaurant->logo) }}" alt="Logo"
                    class="rounded-circle shadow-sm border border-light" height="40" width="40"
                    style="object-fit: cover;">
                <span class="ms-2 fw-bold text-dark letter-spacing-1 d-none d-md-inline-block" style="font-size: 1rem;">
                    {{ $restaurant->name }}
                </span>
            </a>

            <div class="delivery-badge d-flex align-items-center bg-light rounded-pill px-2 px-md-3 py-1 border overflow-hidden mx-auto ms-md-0 me-md-auto"
                id="changeLocationBtn"
                style="cursor: pointer; transition: 0.3s; max-width: 160px; md:max-width: fit-content;">

                <div class="icon-circle bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center me-1 me-md-2 text-warning"
                    style="width: 28px; height: 28px; flex-shrink: 0;">
                    <i class="bi bi-geo-alt-fill" style="font-size: 0.8rem;"></i>
                </div>

                <div class="text-start text-truncate">
                    <small class="d-block text-muted fw-bold"
                        style="font-size: 8px; text-transform: uppercase; line-height: 1;">
                        Deliver to <i class="bi bi-chevron-down ms-1" style="font-size: 7px;"></i>
                    </small>
                    <span class="fw-bold text-dark text-truncate d-block" id="currentLocationText"
                        style="font-size: 11px; md:font-size: 13px;">
                        Select Location
                    </span>
                </div>
            </div>

            <div class="nav-actions ms-1 ms-md-2">
                <button class="cart-btn position-relative border-0 bg-transparent p-1" data-bs-toggle="offcanvas"
                    data-bs-target="#cartSidebar">
                    <i class="bi bi-bag-heart-fill fs-4 text-warning"></i>
                    <span class="ms-1 fw-bold d-none d-md-inline-block text-dark">Cart</span>
                    <span
                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow-sm cart-count"
                        id="cart-badge" style="font-size: 0.65rem;">
                        0
                    </span>
                </button>
            </div>

        </div>
    </nav>
  

    <section class="hero-section w-100 p-0 overflow-hidden shadow-sm bg-light">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($Banner as $key => $item)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}" data-bs-interval="4000">
                    <div class="hero-banner-container">
                        <img src="{{ asset('public/restaurant/banners/'.$item->image) }}" class="hero-img" alt="Banner">
                    </div>
                </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span
                    class="d-flex align-items-center justify-content-center border border-white border-opacity-25 rounded-circle shadow-sm"
                    style="width: 35px; height: 35px; background: rgba(0, 0, 0, 0.2); backdrop-filter: blur(4px);">
                    <i class="bi bi-chevron-left text-white"></i>
                </span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span
                    class="d-flex align-items-center justify-content-center border border-white border-opacity-25 rounded-circle shadow-sm"
                    style="width: 35px; height: 35px; background: rgba(0, 0, 0, 0.2); backdrop-filter: blur(4px);">
                    <i class="bi bi-chevron-right text-white"></i>
                </span>
            </button>
        </div>
    </section>


    <div class="category-wrapper sticky-top shadow-sm bg-white" style=" z-index:1000;">
        <div class="container d-flex align-items-center px-2 px-md-3">

            <button class="nav-scroll-btn static-btn me-2" onclick="sideScroll('left')">
                <i class="bi bi-chevron-left"></i>
            </button>

            <div class="scroll-container py-2 flex-grow-1" id="cat-scroll-box">
                @foreach($Category as $item)
                <a href="#cat-{{$item->id}}" class="cat-pill {{ $loop->first ? 'active' : '' }}">
                    {{$item->name}}
                </a>
                @endforeach
            </div>

            <button class="nav-scroll-btn static-btn ms-2" onclick="sideScroll('right')">
                <i class="bi bi-chevron-right"></i>
            </button>

        </div>
    </div>
    <div class="container my-5">
        <div class="container mt-3">
            <div class="row">
                <div class="col-12 p-2 p-md-3">
                    <div class="search-container position-relative">
                        <input type="text" placeholder="Search for dishes..."
                            class="form-control professional-search shadow-sm">
                        <div class="search-icon-box shadow-sm">
                            <i class="fa fa-arrow-right text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="no-results" class="text-center py-5" style="display: none;">
            <i class="bi bi-search fs-1 text-muted"></i>
            <p class="mt-2 text-muted">Item Not Found!</p>
        </div>

        @if(isset($popularProducts) && $popularProducts->count() > 0)
        <div id="popular-section" class="container mt-2 mb-5">
            <div class="d-flex align-items-center justify-content-between mb-3 px-1">
                <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.1rem; md:font-size: 1.25rem;">
                    <span class="text-orange">★</span> Most Popular
                </h5>
                <small class="text-muted d-md-none">Scroll right →</small>
            </div>

            <div class="custom-slider-box">
                @foreach($popularProducts as $item)
                <div class="card border-0 shadow-sm rounded-4 popular-card" onclick='openProductModal(@json($item))'>

                    <div class="position-relative">
                        <img src="{{asset('public/restaurant_images/product/'.$item->image)}}"
                            class="card-img-top rounded-top-4" style="height: 130px; object-fit: cover;"
                            onerror="this.src='https://via.placeholder.com/300x200?text=Food'">
                        <div class="position-absolute top-0 start-0 m-2">
                            <span class="badge bg-warning text-dark rounded-pill shadow-sm"
                                style="font-size: 10px;">Bestseller</span>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <h6 class="fw-bold text-dark mb-1 text-truncate" style="font-size: 14px;">{{$item->name}}</h6>
                        <p class="text-muted small mb-2 text-truncate" style="font-size: 11px;">{{$item->description}}
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold text-orange" style="font-size: 14px;">Rs. {{$item->price}}</span>
                            <button class="btn btn-sm btn-outline-orange rounded-pill px-2 py-0"
                                style="font-size: 12px;">+ Add</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif


        @foreach($Category as $cat)
        <div class="category-block mb-5" id="cat-{{$cat->id}}">

            <div class="container-fluid px-2 px-md-3">
                <div class="row">
                    <div class="col-12">
                        <div class="vip-section-banner">
                            <img src="{{ asset('public/restaurant/categories/'.$cat->image) }}" alt="{{ $cat->name }}"
                                loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            @php
            $groupedBySub = $Product->where('category_id', $cat->id)->groupBy('subcategory_id');
            @endphp

            @foreach($groupedBySub as $subId => $items)
            @php $subName = $items->first()->subcategory->name ?? 'General'; @endphp

            @if($subName !== 'General')
            <h5 class="fw-bold mb-4 mt-2" style="color:#444">
                <span class="text-orange">|</span> {{ $subName }}
            </h5>
            @endif

            <div class="row g-3 g-md-4">
                @foreach($items as $item)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="horizontal-card shadow-sm" onclick='openProductModal(@json($item))'>
                        <img src="{{asset('public/restaurant_images/product/'.$item->image)}}" class="product-thumb"
                            onerror="this.src='https://via.placeholder.com/150'" alt="{{$item->name}}">

                        <div class="flex-grow-1 overflow-hidden">
                            <h6 class="fw-bold mb-1 text-dark text-truncate">{{$item->name}}</h6>
                            <p class="text-muted small mb-2 line-clamp-1" style="font-size: 0.75rem;">
                                {{$item->description}}
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <span class="fw-bold text-dark" style="font-size: 0.95rem;">
                                    Rs. {{ number_format($item->price) }}
                                </span>
                                <button class="btn-orange-add">Add</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endforeach
        </div>
        @endforeach
    </div>

    <div id="cityModal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999;">
        <div class="modal-content-custom"
            style="background:white; margin:10% auto; padding:20px; width:90%; max-width:400px; border-radius:15px; position:relative; text-align:center;">
            <button class="close-modal-btn" onclick="$('#cityModal').fadeOut()"
                style="position:absolute; right:15px; top:10px; border:none; background:none; font-size:24px;">&times;</button>

            <img src="{{ asset('public/restaurant/logos/'.$restaurant->logo) }}" class="modal-logo" alt="Logo"
                style="width:80px; margin-bottom:15px;border-radius:50%">

            <p class="fw-bold mb-1">Select your order type</p>
            <div class="order-type-container d-flex justify-content-center gap-2 mb-3">
                <button type="button" class="btn order-btn delivery-btn-check active btn-danger text-white"
                    onclick="toggleOrderType('delivery', this)">
                    DELIVERY
                </button>

                <button type="button" class="btn order-btn pickup-btn-check btn-outline-danger"
                    onclick="toggleOrderType('pickup', this)">
                    PICK-UP
                </button>
            </div>

            <h6 class="fw-bold mb-3" id="selection-title">Please select your location</h6>

            <div id="delivery-section">
                <button type="button" onclick="getCurrentLocation()"
                    class="btn btn-outline-dark w-100 mb-3 rounded-pill shadow-sm">
                    <i class="fas fa-location-arrow me-2"></i> Use Current Location
                </button>

                <div class="d-flex align-items-center mb-2">
                    <hr class="flex-grow-1"> <span class="mx-2 small text-muted">OR</span>
                    <hr class="flex-grow-1">
                </div>

                <select id="citySelect" class="form-select mb-2">
                    <option value="">Select City</option>
                    @foreach($cities as $item)
                    <option value="{{$item->id}}">{{$item->name}}</option>
                    @endforeach
                </select>
                <select id="areas" class="form-select mb-2">
                    <option value="">Select Area</option>
                </select>
            </div>
            <div id="pickup-section" style="display: none;">
                <select id="pickupBranch" class="form-select mb-2">
                    <option value="">Select Branch</option>
                    @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" data-name="{{ $branch->name }}">
                        {{ $branch->name }} - {{ $branch->Location }}
                    </option>
                    @endforeach
                </select>
            </div>
            <button id="confirmLocationBtn" onclick="saveAndClose()" class="btn btn-danger w-100 rounded-pill mt-3"
                disabled>Confirm</button>
        </div>
    </div>

    <!--<div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">-->
    <!--    <div class="modal-dialog modal-dialog-centered">-->
    <!--        <div class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">-->

    <!--            <div class="modal-header border-0 pb-0 pt-4 px-4 position-relative">-->
    <!--                <h5 class="modal-title fw-bold text-dark fs-4" id="modalProductName">Product Details</h5>-->
    <!--                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"-->
    <!--                    aria-label="Close"></button>-->
    <!--            </div>-->

    <!--            <div class="modal-body p-4">-->
    <!--                <div class="text-center mb-4 position-relative">-->
    <!--                    <img id="modalProductImage" src="" class="rounded-4 shadow-sm w-100"-->
    <!--                        style="max-height: 250px; object-fit: cover; border: 1px solid #f8f9fa;">-->
    <!--                </div>-->

    <!--                <div class="mb-4">-->
    <!--                    <p id="modalProductDescription" class="text-muted mb-0 small lh-base"-->
    <!--                        style="font-size: 0.95rem;"></p>-->
    <!--                </div>-->

    <!--                <div class="addons-container bg-light rounded-4 p-3">-->
    <!--                    <h6 class="fw-bold mb-3 d-flex align-items-center" style="color: #444;">-->
    <!--                        <span class="vr bg-warning me-2" style="width: 3px; height: 16px; opacity: 1;"></span>-->
    <!--                        Add-ons (Optional)-->
    <!--                    </h6>-->
    <!--                    <div id="addonsList" class="d-grid gap-2">-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->

    <!--            <div class="modal-footer d-flex justify-content-between border-0 p-4 pt-0">-->
    <!--                <div class="price-box">-->
    <!--                    <span class="text-muted small d-block mb-0">Total Price</span>-->
    <!--                    <h4 class="fw-bold m-0" style="color: #f39c12;">Rs. <span id="modalTotalPrice">0</span></h4>-->
    <!--                </div>-->

    <!--                <button type="button"-->
    <!--                    class="btn btn-warning btn-lg px-5 py-2 rounded-pill fw-bold text-white shadow-sm border-0"-->
    <!--                    id="confirmAddToCart" style="background: #f39c12;">-->
    <!--                    Add to Cart-->
    <!--                </button>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
     <style>
        /* Blue Radio Dot & Right Alignment */
        /* Professional Selection Rows */
        .selection-row {
            display: flex;
            padding: 14px 16px;
            margin-bottom: 4px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .selection-row:hover {
            background-color: #f8f9fa;
            border-color: #eee;
        }

        /* Radio & Checkbox Styling */
        .form-check-input {
            width: 22px !important;
            height: 22px !important;
            border: 2px solid #ddd !important;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #0d6efd !important;
            /* Blue color */
            border-color: #0d6efd !important;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1) !important;
        }

        /* Addons specific adjustment */
        .addon-checkbox {
            border-radius: 6px !important;
            /* Slightly rounded checkbox */
        }

        /* Text and Labels */
        .selection-row span {
            font-size: 0.95rem;
            letter-spacing: 0.2px;
        }

        #variantsWrapper h6,
        #drinksWrapper h6 {
            letter-spacing: 1px;
            color: #888;
            margin-top: 10px;
        }
    </style>
     <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 overflow-hidden shadow-lg">
                <button type="button"
                    class="btn-close position-absolute end-0 top-0 m-3 z-3 bg-white p-2 rounded-circle shadow-sm"
                    data-bs-dismiss="modal" aria-label="Close"></button>

                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-5 d-none d-md-block">
                            <img id="modalProductImage" src="" class="w-100 h-100"
                                style="object-fit: cover; min-height: 500px;">
                        </div>

                        <div class="col-md-7 bg-white d-flex flex-column">
                            <div class="p-4 flex-grow-1 modal-body-scroll" style="max-height: 550px; overflow-y: auto;">
                                <div class="d-flex justify-content-between">
                                    <h3 id="modalProductName" class="fw-bold text-dark m-0"></h3>
                                    <i class="fa fa-share-alt text-warning mt-2 cursor-pointer"></i>
                                </div>
                                <h4 class="fw-bold text-dark mt-1">Rs. <span id="modalDisplayPrice"></span></h4>
                                <p id="modalProductDescription" class="text-muted small mb-4"></p>

                                <div id="variantsWrapper" class="mb-4 d-none">
                                    <h6 class="fw-bold small text-uppercase text-secondary mb-2">Select Size</h6>
                                    <div id="variantsList" class="border-top"></div>
                                </div>

                                <div id="drinksWrapper" class="mb-4 d-none">
                                    <h6 class="fw-bold small text-uppercase text-secondary mb-2">Choose Your Soft Drink
                                    </h6>
                                    <div id="drinksList" class="border-top"></div>
                                </div>

                                <div class="addons-container mb-4">
                                    <h6 class="fw-bold small text-uppercase text-secondary mb-3">Add-ons (Optional)</h6>
                                    <div id="addonsList"></div>
                                </div>

                                {{-- <div class="instructions-box mt-3">
                                    <label class="fw-bold small mb-2 text-dark">Special Instructions</label>
                                    <textarea class="form-control border-light-subtle bg-light small shadow-none"
                                        id="specialInstructions" rows="3"
                                        placeholder="Please enter instructions about this item"></textarea>
                                </div> --}}
                            </div>

                            <div class="p-3 border-top bg-white d-flex align-items-center gap-2">
                                <div class="d-flex align-items-center bg-light rounded-3 border p-1">
                                    <button class="btn btn-sm btn-light border-0 shadow-none px-2"
                                        onclick="changeQty('modal', 'minus')">
                                        <i class="fa fa-minus text-muted"></i>
                                    </button>

                                    <span class="mx-3 fw-bold" id="modalQtyDisplay">1</span>

                                    <button class="btn btn-sm btn-light border-0 shadow-none px-2"
                                        onclick="changeQty('modal', 'plus')">
                                        <i class="fa fa-plus text-warning"></i>
                                    </button>
                                </div>
                                <button
                                    class="btn btn-warning flex-grow-1 d-flex justify-content-between align-items-center py-2 px-4 rounded-3 text-white fw-bold border-0"
                                    id="confirmAddToCart" style="background-color: #f39c12;">
                                    <span>Rs. <span id="modalTotalPrice">0</span></span>
                                    <span>Add to Cart <i class="fa fa-arrow-circle-right ms-2 fs-5"></i></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--<div class="offcanvas offcanvas-end border-0 shadow-lg rounded-start-5" tabindex="-1" id="cartSidebar"-->
    <!--    aria-labelledby="cartSidebarLabel" style="width: 400px;">-->

    <!--    <div class="offcanvas-header border-bottom py-4 px-4 bg-white">-->
    <!--        <div class="d-flex align-items-center gap-2">-->
    <!--            <i class="bi bi-bag-heart-fill fs-4 text-warning"></i>-->
    <!--            <h5 class="offcanvas-title fw-bold text-dark m-0" id="cartSidebarLabel">Your Order</h5>-->
    <!--        </div>-->
    <!--        <div class="d-flex align-items-center gap-2">-->
    <!--            <button type="button" class="btn btn-link text-danger text-decoration-none fw-bold small p-0 me-2"-->
    <!--                onclick="clearCart()">-->
    <!--                Clear All-->
    <!--            </button>-->
    <!--            <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"-->
    <!--                aria-label="Close"></button>-->
    <!--        </div>-->
    <!--    </div>-->

    <!--    <div class="offcanvas-body bg-light px-3 py-4">-->
    <!--        <div id="cartItemsList">-->
    <!--        </div>-->
    <!--    </div>-->

    <!--    <div class="offcanvas-footer p-4 bg-white border-top shadow-sm">-->
    <!--        <div class="summary-details mb-4">-->
    <!--            <div class="d-flex justify-content-between mb-2">-->
    <!--                <span class="text-secondary fw-medium">Subtotal</span>-->
    <!--                <span class="fw-bold text-dark" id="cartSubtotal">Rs. 0</span>-->
    <!--            </div>-->
    <!--            <div class="d-flex justify-content-between mb-2">-->
    <!--                <span class="text-secondary fw-medium">Delivery Charges</span>-->
    <!--                <span class="fw-bold text-success" id="cartDeliveryCharges">Rs. 0</span>-->
    <!--            </div>-->
    <!--            <hr class="my-3 opacity-50">-->
    <!--            <div class="d-flex justify-content-between align-items-center mb-0">-->
    <!--                <h5 class="fw-bold text-dark mb-0">Grand Total</h5>-->
    <!--                <h4 class="fw-black mb-0 text-warning" id="cartGrandTotal" style="color: #f39c12 !important;">Rs. 0-->
    <!--                </h4>-->
    <!--            </div>-->
    <!--        </div>-->

    <!--        <div id="checkout-button-container">-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
    
     <div class="offcanvas offcanvas-end border-0 shadow-lg rounded-start-5" tabindex="-1" id="cartSidebar"
        aria-labelledby="cartSidebarLabel" style="width: 400px;">

        <div class="offcanvas-header border-bottom py-4 px-4 bg-white">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-bag-heart-fill fs-4 text-warning"></i>
                <h5 class="offcanvas-title fw-bold text-dark m-0" id="cartSidebarLabel">Your Order</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-link text-danger text-decoration-none fw-bold small p-0 me-2"
                    onclick="clearCart()">
                    Clear All
                </button>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"
                    aria-label="Close"></button>
            </div>
        </div>

        <div class="offcanvas-body bg-light px-3 py-4">
            <div id="cartItemsList">
            </div>
        </div>

        <div class="offcanvas-footer p-4 bg-white border-top shadow-sm">
            <div class="summary-details mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-medium">Subtotal</span>
                    <span class="fw-bold text-dark" id="cartSubtotal">Rs. 0</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-secondary fw-medium">Delivery Charges</span>
                    <span class="fw-bold text-success" id="cartDeliveryCharges">Rs. 0</span>
                </div>
                <hr class="my-3 opacity-50">
                <div class="d-flex justify-content-between align-items-center mb-0">
                    <h5 class="fw-bold text-dark mb-0">Grand Total</h5>
                    <h4 class="fw-black mb-0 text-warning" id="cartGrandTotal" style="color: #f39c12 !important;">Rs. 0
                    </h4>
                </div>
            </div>

            <div id="checkout-button-container">
            </div>
        </div>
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

   

    <a href="https://wa.me/{{$restaurant->phone}}" class="wa-float-circle" target="_blank"
        aria-label="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
    <style>
        .hover-white:hover {
            color: white !important;
            transition: 0.3s;
        }

        .tracking-wider {
            letter-spacing: 1.5px;
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
               function handleModalQty(action) {
    let qtyDisplay = document.getElementById('modalQtyDisplay');
    let currentVal = parseInt(qtyDisplay.innerText);

    if (action === 'plus') {
        currentVal++;
    } else {
        if (currentVal > 1) currentVal--;
    }

    // UI Update
    qtyDisplay.innerText = currentVal;
    
    // Global variable update karein taake 'Add to Cart' click par sahi qty jaye
    currentQty = currentVal; 
    
    // Price update function call karein (Jo pehle likha tha)
    updateTotalPrice(); 
}
        function sideScroll(direction) {
    const container = document.getElementById('cat-scroll-box');
    const scrollAmount = 200; 
    if (direction === 'left') {
        container.scrollLeft -= scrollAmount;
    } else {
        container.scrollLeft += scrollAmount;
    }
}
        
        // Areas dropdown change listener
$('#areas').on('change', function() {
    if ($(this).val()) {
        $('#confirmLocationBtn').prop('disabled', false);
    } else {
        $('#confirmLocationBtn').prop('disabled', true);
    }
});

// Pickup dropdown change listener
$('#pickupBranch').on('change', function() {
    if ($(this).val()) {
        $('#confirmLocationBtn').prop('disabled', false);
    } else {
        $('#confirmLocationBtn').prop('disabled', true);
    }
});
//         let currentBasePrice = 0;
// let selectedProduct = null;

// function openProductModal(product) {
//     // 1. Check karein ke user ne location (Delivery) ya Branch (Pickup) select ki hui hai
//     let areaId = localStorage.getItem('areas');
//     let branchId = localStorage.getItem('selectedBranchId');
//     let orderType = localStorage.getItem('orderType');

//     // Agar na Area select hai aur na hi Branch, to pehle Location Modal dikhao
//     if (!orderType || (!areaId && !branchId)) {
//         $('#cityModal').fadeIn();
//         return;
//     }

//     // 2. Product details set karein
//     selectedProduct = product;
//     currentBasePrice = parseFloat(product.price);
    
//     // UI Fill karein
//     document.getElementById('modalProductName').innerText = product.name;
//     document.getElementById('modalProductDescription').innerText = product.description;
    
//     // Image handle karein (agar error ho to placeholder)
//     let imgPath = `/public/restaurant_images/product/${product.image}`;
//     document.getElementById('modalProductImage').src = imgPath;
    
//     document.getElementById('modalTotalPrice').innerText = currentBasePrice.toFixed(2);
    
//     // 3. Addons List clear aur fill karein
//     const addonsContainer = document.getElementById('addonsList');
//     addonsContainer.innerHTML = '';
    
//     if (product.addons && product.addons.length > 0) {
//         product.addons.forEach(addon => {
//             const addonHtml = `
//                 <div class="form-check d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
//                     <div>
//                         <input class="form-check-input addon-checkbox" type="checkbox" 
//                               value="${addon.price}" id="addon-${addon.id}" 
//                               data-id="${addon.id}" data-name="${addon.name}">
//                         <label class="form-check-label ms-2" for="addon-${addon.id}">
//                             ${addon.name}
//                         </label>
//                     </div>
//                     <span class="text-muted small">+ Rs. ${addon.price}</span>
//                 </div>`;
//             addonsContainer.insertAdjacentHTML('beforeend', addonHtml);
//         });
//     } else {
//         addonsContainer.innerHTML = '<p class="text-muted small text-center opacity-50 py-2">No addons available for this item</p>';
//     }

//     // 4. Bootstrap Modal show karein
//     let myModal = new bootstrap.Modal(document.getElementById('productModal'));
//     myModal.show();

//     // 5. Price update ka listener (Purana hata kar naya lagayein taake double calculation na ho)
//     $('.addon-checkbox').off('change').on('change', updateTotalPrice);
// }

// function updateTotalPrice() {
//     let extraPrice = 0;
//     document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
//         extraPrice += parseFloat(cb.value);
//     });
//     document.getElementById('modalTotalPrice').innerText = (currentBasePrice + extraPrice).toFixed(2);
// }

// // Add to Cart Final Button Logic
// document.getElementById('confirmAddToCart').addEventListener('click', function() {
//     let btn = $(this);
//     let selectedAddons = [];
//     let areaId = localStorage.getItem('areas'); // Get Area ID from LocalStorage
//     // Collect Selected Addons
//     document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
//         selectedAddons.push({
//             id: cb.getAttribute('data-id'),
//             name: cb.getAttribute('data-name'),
//             price: cb.value
//         });
//     });

//     let totalPrice = document.getElementById('modalTotalPrice').innerText;

//     // Loader Show
//     btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Adding...');

//     $.ajax({
//         url: "{{ route('cart.add') }}", // Aapka existing route
//         method: "POST",
//         data: {
//             _token: "{{ csrf_token() }}",
//             id: selectedProduct.id,
//             name: selectedProduct.name,
//             price: selectedProduct.price, // Base Price
//             total_price: totalPrice,      // Final Price with Addons
//             image: selectedProduct.image,
//             addons: selectedAddons,       // Array of objects
//             area_id: areaId,              // Location ID
//             restaurant_id: "{{ $restaurant->id }}"
//         },
//         success: function(response) {
//             if(response.status === 'success') {
//                 // Update Navbar Cart Count
//                 $('.cart-count').text(response.cartCount).addClass('bump');
                
//                 // Close Modal
//                 bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
                
//                 // Feedback
//                 setTimeout(() => $('.cart-count').removeClass('bump'), 1000);
                
//                 // If cart sidebar is open, refresh it
//                 if ($('#cartSidebar').hasClass('show')) { loadCartItems(); }
//             }
//         },
//         error: function() {
//             alert("Something went wrong!");
//         },
//         complete: function() {
//             btn.prop('disabled', false).text('Add to Cart');
//         }
//     });
// });
    
    let selectedProduct = null;
let currentBasePrice = 0;
let currentQty = 1;

// Global variables
// let selectedProduct = null;
// let currentBasePrice = 0;
// let currentQty = 1;

function openProductModal(product) {
    selectedProduct = product;
    currentQty = 1; // Hamesha 1 se start ho
    
    document.getElementById('modalQtyDisplay').innerText = currentQty;
    document.getElementById('modalProductName').innerText = product.name;
    document.getElementById('modalProductImage').src = `/public/restaurant_images/product/${product.image}`;
    
    // --- Description Add Karne Ke Liye Ye Line Add Ki Hai ---
    document.getElementById('modalProductDescription').innerText = product.description ? product.description : '';
    // --------------------------------------------------------

    // Variants (Half/Full)
    const variantsList = $('#variantsList').empty();
    if (product.variants && product.variants.length > 0) {
        $('#variantsWrapper').removeClass('d-none');
        product.variants.forEach((v, index) => {
            variantsList.append(`
                <label class="selection-row d-flex justify-content-between align-items-center">
                    <span>${v.name} <small>Rs. ${v.price}</small></span>
                    <input type="radio" name="product_variant" value="${v.price}" data-name="${v.name}" 
                           ${index === 0 ? 'checked' : ''} onchange="updateTotalPrice()">
                </label>
            `);
        });
    } else {
        $('#variantsWrapper').addClass('d-none'); // Safe check agar variants na hon
    }

    // Options (Drinks) - Sirf tab dikhayein agar options maujood hon
    const drinksList = $('#drinksList').empty();
    if (product.options && product.options.length > 0) {
        $('#drinksWrapper').removeClass('d-none');
        product.options.forEach((opt, index) => {
            drinksList.append(`
                <label class="selection-row d-flex justify-content-between align-items-center">
                    <span>${opt}</span>
                    <input type="radio" name="product_option" value="${opt}" ${index === 0 ? 'checked' : ''}>
                </label>
            `);
        });
    } else {
        $('#drinksWrapper').addClass('d-none');
    }

    updateTotalPrice();
    new bootstrap.Modal(document.getElementById('productModal')).show();
}
// Quantity Handler (Fixed)

// Total Price Calculation (Fixed)
function updateTotalPrice() {
    if (!selectedProduct) return;

    let base = 0;
    // Check for selected variant price
    const selectedVariant = document.querySelector('input[name="product_variant"]:checked');
    if (selectedVariant) {
        base = parseFloat(selectedVariant.value);
    } else {
        base = parseFloat(selectedProduct.price);
    }

    // Addons calculation
    let addonsTotal = 0;
    document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
        addonsTotal += parseFloat(cb.value);
    });

    // Total = (Base + Addons) * Qty
    let total = (base + addonsTotal) * currentQty;
    
    // Update Footer Price
    document.getElementById('modalTotalPrice').innerText = total.toLocaleString();
    
    // Update Header/Display Price (Base)
    document.getElementById('modalDisplayPrice').innerText = base.toLocaleString();
}

// Add to Cart Final Button Logic
document.getElementById('confirmAddToCart').addEventListener('click', function() {
    let btn = $(this);
    let areaId = localStorage.getItem('areas');
    
    let selectedVariant = $('input[name="product_variant"]:checked');
    let variantData = null;
    if (selectedVariant.length > 0) {
        variantData = {
            name: selectedVariant.attr('data-name'), // Ab ye value uthayega
            price: selectedVariant.val()
        };
    }

    let selectedOption = $('input[name="product_option"]:checked').val();
    let selectedAddons = [];
    $('.addon-checkbox:checked').each(function() {
        selectedAddons.push({
            id: $(this).attr('data-id'),
            name: $(this).attr('data-name'),
            price: $(this).val()
        });
    });

    // Price se "Rs." aur commas khatam karein
    let totalPriceRaw = document.getElementById('modalTotalPrice').innerText;
    let totalPriceClean = totalPriceRaw.replace(/[^0-9.]/g, ''); 

    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Adding...');

    $.ajax({
        url: "{{ route('cart.add') }}",
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: selectedProduct.id,
            name: selectedProduct.name,
            variant: variantData,
            option: selectedOption,
            instructions: $('#specialInstructions').val(),
            price: currentBasePrice,
            quantity: currentQty,
            total_price: totalPriceClean, // Clean price bheji
            image: selectedProduct.image,
            addons: selectedAddons,
            area_id: areaId,
            restaurant_id: "{{ $restaurant->id }}"
        },
        success: function(response) {
            if (response.status === 'time_error') {
        Swal.fire({
            icon: 'clock', // Clock icon professional lagega
            title: ' Working Hours',
            text: response.message,
            confirmButtonColor: '#ff5e14',
            confirmButtonText: 'Back'
        });
        return; // Process rok do
    }

            if(response.status === 'success') {
                $('.cart-count').text(response.cartCount).addClass('bump');
                bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
                if (typeof loadCartItems === "function") { loadCartItems(); }
            }
        },
        error: function(xhr) { alert("Failed to add: " + xhr.status); },
        complete: function() {
            btn.prop('disabled', false).html(`
                <span>Rs. <span id="modalTotalPrice">${totalPriceRaw}</span></span>
                <span>Add to Cart <i class="fa fa-arrow-circle-right ms-2 fs-5"></i></span>
            `);
        }
    });
});
   
   
   
   
    </script>

    <script>
        $(document).ready(function() {
    // 1. Check if location exists in storage
function initLocation() {
    let orderType = localStorage.getItem('orderType');
    let area = localStorage.getItem('selectedAreaName');
    let city = localStorage.getItem('selectedCityName');
    
    console.log("Current Order Type:", orderType); // Debugging ke liye

    if (orderType === 'delivery' && area && city) {
        $('#currentLocationText').text(area + ', ' + city);
        $('#cityModal').hide(); 
    } 
    else if (orderType === 'pickup' && area) {
        $('#currentLocationText').text('Pickup: ' + area);
        $('#cityModal').hide();
    } 
    else {
        // Agar kuch bhi missing hai to modal dikhao
        $('#cityModal').show(); 
    }
}
    initLocation();

    // 2. Open modal on click
    $('#changeLocationBtn').on('click', function() {
        $('#cityModal').fadeIn();
    });

    // 3. Load Areas based on City


    // 4. Save and Update Header

});
    </script>
    <script>
        // Global Configuration
const currentRestaurantId = "{{ $restaurant->id }}";
const imageBase = "{{ asset('public/restaurant_images/product') }}";

$(document).ready(function() {
    updateCartCount();

    // 1. Checkout Validation (FIXED: Added Event Delegation)
    $(document).on('click', '#checkoutBtn', function(e) {
        let count = parseInt($('.cart-count').first().text());
        if (isNaN(count) || count <= 0) {
            e.preventDefault();
            alert("Aapka cart khali hai!");
            return false;
        }
    });

    // 2. Add to Cart Logic
    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        let btn = $(this);
        let productId = btn.data('id');

        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.ajax({
            url: "{{ route('cart.add') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                id: productId,
                name: btn.data('name'),
                price: btn.data('price'),
                image: btn.data('image'),
                category_id: btn.data('category'),
                restaurant_id: currentRestaurantId
            },
            success: function(response) {
                if(response.status === 'success') {
                    $('.cart-count').text(response.cartCount).addClass('bump');
                    btn.html('<i class="fas fa-check"></i>').addClass('btn-success');
                    
                    setTimeout(() => {
                        btn.prop('disabled', false).html('<i class="fas fa-plus"></i>').removeClass('btn-success');
                        $('.cart-count').removeClass('bump');
                    }, 1000);
                    
                    if ($('#cartSidebar').hasClass('show')) { loadCartItems(); }
                }
            },
            error: function() {
                btn.prop('disabled', false).html('<i class="fas fa-plus"></i>');
                alert("Error adding to cart");
            }
        });
    });

    $('#cartSidebar').on('show.bs.offcanvas', loadCartItems);
});

// --- Functions ---

// --- Functions ---

function updateCartCount() {
    $.get("{{ route('cart.count') }}", { restaurant_id: currentRestaurantId }, function(data) {
        $('.cart-count').text(data.count || 0);
    });
}

// function loadCartItems() {
//     $.get("{{ route('cart.get.details') }}", { restaurant_id: currentRestaurantId }, function(response) {
//         let html = '';
//         let subtotal = 0;
//         let totalQty = 0;
//         let footer = $('.offcanvas-footer'); 
//         let checkoutContainer = $('#checkout-button-container');

//         // logic: Order type ke mutabiq fee uthao
//         let orderType = localStorage.getItem('orderType') || 'delivery';
//         let deliveryFee = (orderType === 'delivery') ? (parseFloat(localStorage.getItem('selectedDeliveryFee')) || 0) : 0;

//         if(response.cart && Object.keys(response.cart).length > 0) {
//             $.each(response.cart, function(id, item) {
//                 let qty = parseInt(item.quantity);
//                 let price = parseFloat(item.price);
//                 let itemTotal = price * qty;
//                 subtotal += itemTotal;
//                 totalQty += qty;
                
//                 let imgPath = `${imageBase}/${item.image}`;
//                 let addonsHtml = '';
//                 if(item.addons && item.addons.length > 0) {
//                     let addonNames = item.addons.map(a => a.name).join(', ');
//                     addonsHtml = `<div class="text-danger" style="font-size: 11px; margin-top: -2px;">+ ${addonNames}</div>`;
//                 }

//                 html += `
//                 <div class="cart-item-row mb-3 border-bottom pb-3">
//                     <div class="d-flex gap-3 align-items-center">
//                         <img src="${imgPath}" style="width:60px; height:60px; border-radius:12px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/60'">
//                         <div class="flex-grow-1">
//                             <h6 class="mb-0 fw-bold text-dark" style="font-size: 14px;">${item.name}</h6>
//                             ${addonsHtml}
//                             <div class="d-flex justify-content-between align-items-center mt-2">
//                                 <div class="qty-box d-flex align-items-center border rounded-pill px-2">
//                                     <button class="btn btn-sm text-danger fw-bold" onclick="changeQty('${id}', 'minus')">-</button>
//                                     <span class="px-2 small fw-bold">${qty}</span>
//                                     <button class="btn btn-sm text-danger fw-bold" onclick="changeQty('${id}', 'plus')">+</button>
//                                 </div>
//                                 <span class="fw-bold text-dark">Rs. ${itemTotal}</span>
//                             </div>
//                         </div>
//                     </div>
//                 </div>`;
//             });
            
//             let grandTotal = subtotal + deliveryFee;

//             $('#cartItemsList').html(html);
//             $('#cartSubtotal').text('Rs. ' + subtotal);
            
//             // UI logic: Delivery ho to Rs. dikhao, Pickup ho to 0 ya Free
//             if(orderType === 'pickup') {
//                 $('#cartDeliveryCharges').text('Rs. 0 (Pickup)');
//             } else {
//                 $('#cartDeliveryCharges').text('Rs. ' + deliveryFee);
//             }
            
//             $('#cartGrandTotal').text('Rs. ' + grandTotal);
//             $('.cart-count').text(totalQty);
            
//             let checkoutUrl = "{{ route('restaurant.checkout', ['domain' => $restaurant->domain]) }}";
//             checkoutContainer.html(`
//                 <a href="${checkoutUrl}" id="checkoutBtn" class="btn btn-danger w-100 fw-bold py-3 shadow-sm">
//                     Proceed to Checkout (Rs. ${grandTotal})
//                 </a>
//             `);
            
//             footer.show(); 
//         } else {
//             // Empty Cart logic
//             html = `<div class="text-center py-5">...</div>`;
//             $('#cartItemsList').html(html);
//             $('.cart-count').text(0);
//             $('#cartSubtotal, #cartDeliveryCharges, #cartGrandTotal').text('Rs. 0');
//             footer.hide(); 
//         }
//     });
// }

function loadCartItems() {
    $.get("{{ route('cart.get.details') }}", { restaurant_id: currentRestaurantId }, function(response) {
        let html = '';
        let subtotal = 0;
        let totalQty = 0;
        let footer = $('.offcanvas-footer'); 
        let checkoutContainer = $('#checkout-button-container');

        // logic: Order type ke mutabiq fee uthao
        let orderType = localStorage.getItem('orderType') || 'delivery';
        let deliveryFee = (orderType === 'delivery') ? (parseFloat(localStorage.getItem('selectedDeliveryFee')) || 0) : 0;

        if(response.cart && Object.keys(response.cart).length > 0) {
            $.each(response.cart, function(id, item) {
                let qty = parseInt(item.quantity);
                let price = parseFloat(item.price);
                let itemTotal = price * qty;
                subtotal += itemTotal;
                totalQty += qty;
                
                let imgPath = `${imageBase}/${item.image}`;
                let addonsHtml = '';
                if(item.addons && item.addons.length > 0) {
                    let addonNames = item.addons.map(a => a.name).join(', ');
                    addonsHtml = `<div class="text-danger" style="font-size: 11px; margin-top: -2px;">+ ${addonNames}</div>`;
                }

                html += `
                <div class="cart-item-row mb-3 border-bottom pb-3">
    <div class="d-flex gap-3 align-items-center">
        <img src="${imgPath}" style="width:65px; height:65px; border-radius:12px; object-fit:cover; border: 1px solid #f0f0f0;" 
             onerror="this.src='https://via.placeholder.com/65'">
        
        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 15px;">${item.name}</h6>
                    ${item.variant ? `<small class="text-primary d-block fw-medium">${item.variant.name}</small>` : ''}
                    ${item.option ? `<small class="text-muted d-block" style="font-size:11px;">Drink: ${item.option}</small>` : ''}
                </div>
                <button class="btn btn-sm p-0 border-0" onclick="changeQty('${id}', 'remove')">
                    <i class="fa fa-times-circle text-muted opacity-50"></i>
                </button>
            </div>

            <div class="addons-text mt-1">
                ${addonsHtml} 
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2">
                <div class="qty-box d-flex align-items-center bg-light rounded-pill px-1" style="border: 1px solid #eee;">
                    <button class="btn btn-sm border-0 px-2 py-0 text-dark fw-bold" 
                            onclick="changeQty('${id}', 'minus')" style="font-size: 18px;">−</button>
                    
                    <span class="px-2 small fw-bold text-dark" style="min-width: 25px; text-align: center;">${qty}</span>
                    
                    <button class="btn btn-sm border-0 px-2 py-0 text-warning fw-bold" 
                            onclick="changeQty('${id}', 'plus')" style="font-size: 18px;">+</button>
                </div>
                
                <span class="fw-bold text-dark" style="font-size: 14px;">Rs. ${itemTotal}</span>
            </div>
        </div>
    </div>
</div>`;
            });
            
            let grandTotal = subtotal + deliveryFee;

            $('#cartItemsList').html(html);
            $('#cartSubtotal').text('Rs. ' + subtotal);
            
            // UI logic: Delivery ho to Rs. dikhao, Pickup ho to 0 ya Free
            if(orderType === 'pickup') {
                $('#cartDeliveryCharges').text('Rs. 0 (Pickup)');
            } else {
                $('#cartDeliveryCharges').text('Rs. ' + deliveryFee);
            }
            
            $('#cartGrandTotal').text('Rs. ' + grandTotal);
            $('.cart-count').text(totalQty);
            
            let checkoutUrl = "{{ route('restaurant.checkout', ['domain' => $restaurant->domain]) }}";
            checkoutContainer.html(`
                <a href="${checkoutUrl}" id="checkoutBtn" class="btn btn-danger w-100 fw-bold py-3 shadow-sm">
                    Proceed to Checkout (Rs. ${grandTotal})
                </a>
            `);
            
            footer.show(); 
        } else {
            // Empty Cart logic
            html = `<div class="text-center py-5">...</div>`;
            $('#cartItemsList').html(html);
            $('.cart-count').text(0);
            $('#cartSubtotal, #cartDeliveryCharges, #cartGrandTotal').text('Rs. 0');
            footer.hide(); 
        }
    });
}

// function changeQty(id, action) {
//     $.post("{{ route('cart.update') }}", {
//         _token: "{{ csrf_token() }}",
//         id: id,
//         action: action,
//         restaurant_id: currentRestaurantId
//     }, function() {
//         loadCartItems();
//         updateCartCount();
//     });
// }
function changeQty(id, action) {
    // AGAR MODAL SE CALL HUA HAI
    if (id === 'modal') {
        let qtyDisplay = document.getElementById('modalQtyDisplay');
        let currentVal = parseInt(qtyDisplay.innerText);

        if (action === 'plus') {
            currentVal++;
        } else {
            if (currentVal > 1) currentVal--;
        }

        // UI update
        qtyDisplay.innerText = currentVal;
        currentQty = currentVal; // Global variable update
        updateTotalPrice();      // Price recalculate
    } 
    // AGAR SIDEBAR SE CALL HUA HAI (Existing Logic)
    else {
        $.post("{{ route('cart.update') }}", {
            _token: "{{ csrf_token() }}",
            id: id,
            action: action,
            restaurant_id: "{{ $restaurant->id }}"
        }, function() {
            if (typeof loadCartItems === "function") loadCartItems();
            if (typeof updateCartCount === "function") updateCartCount();
        });
    }
}
function clearCart() {
    if(confirm("Pura cart saaf kar dein?")) {
        $.post("{{ route('cart.clear') }}", { 
            _token: "{{ csrf_token() }}",
            restaurant_id: currentRestaurantId 
        }, function() {
            updateCartCount();
            loadCartItems();
        });
    }
}
    $('.main-slider').owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        nav: false,
            dots: false
    });


    let selectedType = 'delivery';

function toggleOrderType(type, element) {
    selectedType = type;
    $('.order-btn').removeClass('active btn-danger text-white').addClass('btn-outline-danger');
    $(element).addClass('active btn-danger text-white').removeClass('btn-outline-danger');

    if (type === 'delivery') {
        $('#delivery-section').show();
        $('#pickup-section').hide();
        $('#selection-title').text('Please select your location');
    } else {
        $('#delivery-section').hide();
        $('#pickup-section').show();
        $('#selection-title').text('Select Pickup Branch');
    }
}


$(document).ready(function() {
    $('.professional-search').on('keyup', function() {
        let searchTerm = $(this).val().toLowerCase(); 
        let totalVisibleItems = 0;

        // --- 1. POPULAR SECTION SEARCH ---
        let popularVisibleCount = 0;
        let popularContainer = $('#popular-section .d-flex.overflow-auto'); // Aapka slider box

        $('#popular-section .popular-card').each(function() {
            let productName = $(this).find('h6').text().toLowerCase();
            let productDesc = $(this).find('p').text().toLowerCase();

            if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
                $(this).show(); // Card dikhao
                popularVisibleCount++;
                totalVisibleItems++;
            } else {
                $(this).hide(); // Card chhupa do
            }
        });

        // Search ke waqt Slider ko "Grid" mein convert karein
        if (searchTerm.length > 0) {
            popularContainer.removeClass('overflow-auto').addClass('flex-wrap'); 
            // Taake cards niche niche aaein aur hide hone par spacing kharab na ho
        } else {
            popularContainer.addClass('overflow-auto').removeClass('flex-wrap');
        }

        // Agar popular mein kuch mila toh section dikhao warna hide
        if (popularVisibleCount > 0) {
            $('#popular-section').show();
        } else {
            $('#popular-section').hide();
        }


        // --- 2. CATEGORIES SEARCH (As it is) ---
        $('.category-block').each(function() {
            let categoryBlock = $(this);
            let categoryName = categoryBlock.find('.vip-section-banner img').attr('alt').toLowerCase();
            let categoryVisibleCount = 0;
            
            if (categoryName.includes(searchTerm)) {
                categoryBlock.find('.col-xl-4, .col-md-6').show(); 
                categoryBlock.show();
                categoryVisibleCount = 1; 
                totalVisibleItems += 10; // Just to avoid no-results
            } 
            else {
                categoryBlock.find('.col-xl-4, .col-md-6').each(function() {
                    let productName = $(this).find('h6').text().toLowerCase();
                    let productDesc = $(this).find('p').text().toLowerCase();

                    if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
                        $(this).show();
                        categoryVisibleCount++;
                        totalVisibleItems++;
                    } else {
                        $(this).hide();
                    }
                });

                if (categoryVisibleCount > 0) {
                    categoryBlock.show();
                } else {
                    categoryBlock.hide();
                }
            }
        });

        // --- 3. NO RESULTS HANDLING ---
        if (totalVisibleItems === 0 && searchTerm !== "") {
            $('#no-results').fadeIn();
        } else {
            $('#no-results').hide();
        }
    });
});




// Location Save and Display Fix
function finishLocationSelection(displayText) {
    $('#currentLocationText').text(displayText);
    $('#cityModal').fadeOut();
    loadCartItems(); // Foran cart update karo taake charges badal jayein
}
window.saveAndClose = function() {
    let btn = $('#confirmLocationBtn');
    
    // 1. Check karein ke user ne actually kya select kiya hua hai (Active button se)
    // Sirf global variable par bharosa na karein
    let currentMode = $('.order-btn.active').hasClass('delivery-btn-check') ? 'delivery' : 'pickup';
    if(!currentMode) currentMode = selectedType; // Fallback

    btn.prop('disabled', true).text('Saving...');

    if (currentMode === 'delivery') {
        let areaId = $('#areas').val();
        let areaName = $("#areas option:selected").data('name');
        let cityName = $("#citySelect option:selected").text();

        // Validation
        if (!areaId || areaId === "") { 
            alert("Please select your area"); 
            btn.prop('disabled', false).text('Confirm');
            return; 
        }

        // AJAX Call for delivery fee
      // URL ko dynamic banane ke liye Laravel ka route helper use karein
// saveAndClose function ke andar ka AJAX call
let url = "{{ route('get.delivery.fee', ':id') }}".replace(':id', areaId);

$.get(url, function(response) {
    if (response.status === 'success') {
        localStorage.clear(); 
        localStorage.setItem('orderType', 'delivery');
        localStorage.setItem('areas', areaId);
        localStorage.setItem('selectedAreaName', areaName);
        localStorage.setItem('selectedCityName', cityName);
        localStorage.setItem('selectedDeliveryFee', response.delivery_fee);
        
        console.log("Delivery Saved:", areaName, "Fee:", response.delivery_fee);
        finishLocationSelection(areaName + ', ' + cityName);
    } else {
        alert("Is area ke liye delivery charges set nahi hain.");
        btn.prop('disabled', false).text('Confirm');
    }
}).fail(function(xhr) {
    console.error("Status:", xhr.status, "Response:", xhr.responseText);
    // alert("Server error! Please check console.");
    btn.prop('disabled', false).text('Confirm');
});
    } else {
        // Pickup Logic
        let branchId = $('#pickupBranch').val();
        let branchName = $("#pickupBranch option:selected").data('name');

        if (!branchId || branchId === "") { 
            alert("Please select a branch"); 
            btn.prop('disabled', false).text('Confirm');
            return; 
        }

        localStorage.clear();
        localStorage.setItem('orderType', 'pickup');
        localStorage.setItem('selectedBranchId', branchId);
        localStorage.setItem('selectedAreaName', branchName); 
        localStorage.setItem('selectedDeliveryFee', 0);
        
        console.log("Pickup Saved:", branchName);
        finishLocationSelection('Pickup: ' + branchName);
    }
}
$(document).ready(function() {
    // City Change Listener
    // Use $(document).on taake agar element baad mein bhi load ho to event fire ho
$(document).on('change', '#citySelect', function() {
    var cityId = $(this).val();
    var areaDropdown = $('#areas');

    console.log("City Selection Changed. ID:", cityId);

    if(cityId) {
        // Loading state
        areaDropdown.empty().append('<option value="">Loading Areas...</option>');

        $.ajax({
            url: "{{ url('get-areas') }}/" + cityId,
            type: "GET",
            dataType: "json",
            success: function(data) {
                console.log("Server Response:", data);
                
                areaDropdown.empty().append('<option value="">Select Area</option>');
                
                if(data && data.length > 0) {
                    $.each(data, function(key, value) {
                       
                        // Value check karein ke name aur id sahi hain
                        areaDropdown.append('<option value="'+ value.id +'" data-name="'+ value.name +'">'+ value.name +' ~eta 45 min</option>');
                    });
                } else {
                    areaDropdown.append('<option value="">No areas found for this city</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Failed:", error);
                alert("Server se connect nahi ho saka. Route check karein.");
            }
        });
    } else {
        areaDropdown.empty().append('<option value="">Select Area</option>');
    }
});
});




function getCurrentLocation() {
    if (!navigator.geolocation) {
        Swal.fire('Error', 'Geolocation is not supported by your browser', 'error');
        return;
    }

    Swal.fire({
        title: 'Detecting Location...',
        text: 'Aapki location check ki ja rahi hai, baraye meherbani screen par "Allow" par click karein.',
        allowOutsideClick: false,
        didOpen: () => { Swal.showLoading(); }
    });

    // Options for more accuracy
    const options = {
        enableHighAccuracy: true,
        timeout: 10000, // 10 seconds mein agar response na mile to error
        maximumAge: 0
    };

    navigator.geolocation.getCurrentPosition(successLocation, (error) => {
        Swal.close();
        console.error("Location Error:", error);
        
        let errorMsg = "Could not detect location.";
        if (error.code === 1) errorMsg = "Please allow location access from browser settings.";
        if (error.code === 3) errorMsg = "Location request timed out. Please try again or select manually.";
        
        Swal.fire('Error', errorMsg, 'error');
    }, options);
}
function successLocation(position) {
    const lat = position.coords.latitude;
    const lng = position.coords.longitude;

    // Force language via URL parameter AND fetch headers
    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&accept-language=en`, {
        headers: {
            'Accept-Language': 'en-US,en;q=0.9'
        }
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
        
        // Address check karein (English name prioritize karein)
        // Kuch cases mein Nominatim 'name' field mein English deta hai
        const addr = data.address;
        const detectedCity = addr.city || addr.town || addr.village || addr.suburb || addr.city_district || "";
        const detectedArea = addr.neighbourhood || addr.suburb || addr.quarter || addr.residential || addr.road || "";

        console.log("English Detection Check:", detectedCity, detectedArea);

        if (detectedCity !== "") {
            selectCityAndLoadAreas(detectedCity, detectedArea);
        } else {
            Swal.fire('Error', 'City detect nahi ho saki, please manually select karein.', 'warning');
        }
    })
    .catch(err => {
        Swal.close();
        console.error("Fetch Error:", err);
        Swal.fire('Error', 'Maps service respond nahi kar rahi.', 'error');
    });
}
function selectCityAndLoadAreas(cityName, detectedArea) {
    let citySelect = $("#citySelect");
    let foundCityId = null;

    // Database wali City list mein match karein
    citySelect.find("option").each(function() {
        if (cityName.toLowerCase().includes($(this).text().toLowerCase()) || 
            $(this).text().toLowerCase().includes(cityName.toLowerCase())) {
            foundCityId = $(this).val();
            citySelect.val(foundCityId).trigger('change'); // Isse aapka existing AJAX call trigger hoga
        }
    });

    if (foundCityId) {
        // 3. Ab Intezar karein ke AJAX areas load kar de (Global AJAX Complete event)
        $(document).ajaxStop(function() {
            matchAreaFromDatabase(detectedArea);
            $(this).off("ajaxStop"); // Sirf ek baar chalane ke liye off kar dein
        });
    } else {
        Swal.fire('Out of Service', `Hum ${cityName} mein delivery nahi karte.`, 'error');
    }
}

function matchAreaFromDatabase(detectedAreaFromMap) {
    if (!detectedAreaFromMap) return;

    let areaSelect = $("#areas");
    let areaFound = false;
    let mapArea = detectedAreaFromMap.toLowerCase().trim();

    console.log("Searching for Map Area:", mapArea, "in Database list...");

    areaSelect.find("option").each(function() {
        let dbArea = $(this).text().toLowerCase().trim();

        // Deep Matching: Agar Map ka area DB ke naam mein ho (e.g. "Defence" in "Defence Phase 1")
        // Ya DB ka naam Map ke area mein ho
        if (mapArea.includes(dbArea) || dbArea.includes(mapArea)) {
            areaSelect.val($(this).val()).trigger('change');
            areaFound = true;
            return false; // Break loop
        }
    });

    if (areaFound) {
        Swal.fire({
            icon: 'success',
            title: 'Location Matched!',
            text: `Detected: ${areaSelect.find("option:selected").text()}`,
            timer: 2000
        });
        $("#confirmLocationBtn").prop('disabled', false);
    } else {
        Swal.fire({
            icon: 'info',
            title: 'Area Match Nahi Hua',
            text: `Humne sheher dhoond liya hai, magar '${detectedAreaFromMap}' hamari list mein nahi mila. Meherbani farmakar manually select karlein.`,
        });
    }
}
    </script>

</body>

</html>