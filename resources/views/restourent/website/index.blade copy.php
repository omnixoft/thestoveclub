<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$restaurant->name}} | Premium Dining</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="style.css">
</head>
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
        top: 75px;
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

    <nav class="navbar navbar-expand-lg sticky-top main-nav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <span class=""><img src="{{ asset('restaurant/logos/'.$restaurant->logo) }}" alt="" height="50"
                        width="50">
                    <span class="ms-2 fw-bold">{{$restaurant->name}}</span>
            </a>
            <div class="delivery-badge d-flex align-items-center ms-4 me-auto" id="changeLocationBtn"
                style="cursor: pointer;">
                <div class="icon-circle me-2"><i class="fas fa-map-marker-alt"></i></div>
                <div class="text-start">
                    <small class="d-block opacity-75 fw-bold"
                        style="font-size: 10px; text-transform: uppercase;">Deliver to <i
                            class="fas fa-chevron-down ms-1"></i></small>
                    <span class="fw-semibold" id="currentLocationText" style="font-size: 14px;">Select Location</span>
                </div>
            </div>

            <div class="nav-actions d-flex align-items-center">
                <div class="cart-wrapper ms-3" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar"
                    style="cursor: pointer;">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="cart-count">0</span>
                </div>
            </div>
        </div>
    </nav>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar" aria-labelledby="cartSidebarLabel">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" id="cartSidebarLabel">Your Cart</h5>
            <button type="button" class="btn-sm btn text-danger fw-bold" onclick="clearCart()">Clear cart</button>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div id="cartItemsList">
            </div>

            {{-- <div class="popular-section mt-4">
                <h6 class="fw-bold mb-3">Popular Items</h6>
                <div id="popularItemsSlider">
                </div>
            </div> --}}
        </div>
        <div class="offcanvas-footer p-3 border-top">
            <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Subtotal</span>
                <span class="fw-bold" id="cartSubtotal">Rs. 0</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Delivery Charges</span>
                <span class="fw-bold text-success">Rs. 50</span>
            </div>
            <div class="d-flex justify-content-between mb-4">
                <h5 class="fw-bold">Grand total</h5>
                <h5 class="fw-bold text-danger" id="cartGrandTotal">Rs. 50</h5>
            </div>
            <div class="offcanvas-footer p-3 border-top">
                <div id="checkout-button-container">
                    <button class="btn btn-secondary w-100" disabled>Checkout (0)</button>
                </div>
            </div>
        </div>
    </div>
    <section class="hero-section">
        <div class="owl-carousel owl-theme main-slider">
            @foreach($Banner as $item)
            <div class="item hero-slide"
                style="background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.6)), url('{{ asset('restaurant/banners/'.$item->image) }}');">
                <div class="container h-100 d-flex align-items-center">
                    {{-- <div class="hero-content">
                        <span class="badge bg-danger mb-3 px-3 py-2">Flash Deal</span>
                        <h1 class="display-4 fw-bold text-white mb-4">Taste the Extraordinary</h1>
                        <button class="btn btn-danger btn-lg rounded-pill px-5 shadow-lg">Order Now</button>
                    </div> --}}
                </div>
            </div>
            @endforeach
        </div>
    </section>
    <div class="category-wrapper sticky-top shadow-sm">
        <div class="container">
            <div class="d-flex align-items-center gap-2 overflow-auto scroll-hide py-3">
                @foreach($Category as $item)
                <a href="#cat-{{$item->id}}" class="cat-pill active">
                    <img src="{{asset('restaurant/categories/'.$item->image)}}" width="20" class="me-2 rounded" alt="">
                    {{$item->name}}
                </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="container my-5">
        @foreach($Category as $cat)
        <div class="category-block mb-5" id="cat-{{$cat->id}}">
            <div class="section-header mb-4">
                <h2 class="fw-bold text-dark mb-0">{{$cat->name}}</h2>
                <div class="title-line"></div>
            </div>

            @php
            // Products ko sub-category ke hisaab se group karein
            $groupedBySub = $Product->where('category_id', $cat->id)->groupBy('subcategory_id');
            @endphp

            @foreach($groupedBySub as $subId => $items)
            @php
            // Sub-category name nikalne ka logic
            $subName = $items->first()->subcategory->name ?? 'General';
            @endphp

            <div class="subcategory-section mb-4">
                @if($subName !== 'General')
                <h5 class="subcategory-label mt-4 mb-3">
                    <i class="fas fa-utensils me-2 small"></i>{{ $subName }}
                </h5>
                @endif

                <div class="row g-4">
                    @foreach($items as $item)
                    <div class="col-xl-4 col-md-6">
                        <div class="product-card-premium">
                            <div class="card-img-wrapper">
                                <img src="{{asset('restaurant_images/product/'.$item->image)}}" alt="{{$item->name}}"
                                    onerror="this.src='https://via.placeholder.com/150'">
                            </div>

                            <div class="card-content">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start">
                                        <h6 class="fw-bold mb-1 text-dark">{{$item->name}}</h6>
                                    </div>
                                    <p class="text-muted small line-clamp-2 mb-2">
                                        {{$item->description}}
                                    </p>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <span class="price-tag">Rs. {{$item->price}}</span>
                                    </div>
                                    <button class="btn-add add-to-cart" data-id="{{$item->id}}" onclick="openProductModal({{ $item->toJson() }})"
                                        data-name="{{$item->name}}" data-price="{{$item->price}}"
                                        data-image="{{$item->image}}">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        @endforeach
    </div>
    <style>
        /* Modal Background */
        #cityModal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
        }

        /* Modal Content Box */
        .modal-content-custom {
            background-color: #fff;
            margin: 10% auto;
            padding: 25px;
            width: 90%;
            max-width: 420px;
            border-radius: 15px;
            text-align: center;
            position: relative;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .modal-logo {
            width: 100px;
            margin-bottom: 15px;
        }

        /* Order Type Buttons (Delivery/Pick-up) */
        .order-type-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
        }

        .order-btn {
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 700;
            border: 2px solid #eee;
            background: #fff;
            color: #888;
            cursor: pointer;
            text-transform: uppercase;
            font-size: 14px;
        }

        .order-btn.active {
            background: #EE2A00;
            /* Pizza Max Red */
            color: white;
            border-color: #EE2A00;
        }

        /* Select Inputs */
        .modal-content-custom .form-select {
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        /* Submit Button */
        .btn-select-location {
            background-color: #EE2A00;
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 16px;
            margin-top: 10px;
            text-transform: uppercase;
        }

        .close-modal-btn {
            position: absolute;
            right: 15px;
            top: 15px;
            background: #f1f1f1;
            border: none;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            color: #666;
        }
    </style>
    <div id="cityModal">
        <div class="modal-content-custom">
            <button class="close-modal-btn" onclick="$('#cityModal').fadeOut()">&times;</button>

            <img src="{{ asset('restaurant/logos/'.$restaurant->logo) }}" class="modal-logo" alt="Logo">

            <p class="fw-bold mb-1">Select your order type</p>
            <div class="order-type-container">
                <div class="order-btn active">Delivery</div>
                <div class="order-btn">Pick-up</div>
            </div>

            <h6 class="fw-bold mb-3">Please select your location</h6>

            <select id="citySelect" class="form-select">
                <option value="">Select City</option>
                @foreach($cities as $item)
                <option value="{{$item->id}}">{{$item->name}}</option>
                @endforeach
            </select>

            <select id="areas" class="form-select">
                <option value="">Select Area</option>
            </select>

            <button onclick="saveAndClose()" class="btn-select-location">Select</button>
        </div>
    </div>


    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold" id="modalProductName">Product Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <img id="modalProductImage" src="" class="img-fluid rounded shadow-sm" style="max-height: 200px; width: 100%; object-fit: cover;">
                </div>
                <p id="modalProductDescription" class="text-muted small"></p>
                <h6 class="fw-bold mb-3">Add-ons (Optional)</h6>
                <div id="addonsList">
                    </div>
            </div>
            <div class="modal-footer d-flex justify-content-between border-0">
                <h5 class="mb-0 text-primary">Total: Rs. <span id="modalTotalPrice">0</span></h5>
                <button type="button" class="btn btn-dark px-4" id="confirmAddToCart">Add to Cart</button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentBasePrice = 0;
let selectedProduct = null;

function openProductModal(product) {
    selectedProduct = product;
    currentBasePrice = parseFloat(product.price);
    
    // Modal Details Fill Karein
    document.getElementById('modalProductName').innerText = product.name;
    document.getElementById('modalProductDescription').innerText = product.description;
    document.getElementById('modalProductImage').src = `/restaurant_images/product/${product.image}`;
    document.getElementById('modalTotalPrice').innerText = currentBasePrice.toFixed(2);
    
    // Addons List Empty Karein aur Fill Karein
    const addonsContainer = document.getElementById('addonsList');
    addonsContainer.innerHTML = '';
    
    if (product.addons && product.addons.length > 0) {
        product.addons.forEach(addon => {
            const addonHtml = `
                <div class="form-check d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                    <div>
                        <input class="form-check-input addon-checkbox" type="checkbox" 
                               value="${addon.price}" id="addon-${addon.id}" data-name="${addon.name}">
                        <label class="form-check-label ms-2" for="addon-${addon.id}">
                            ${addon.name}
                        </label>
                    </div>
                    <span class="text-muted small">+ Rs. ${addon.price}</span>
                </div>`;
            addonsContainer.insertAdjacentHTML('beforeend', addonHtml);
        });
    } else {
        addonsContainer.innerHTML = '<p class="text-muted small italic">No addons available</p>';
    }

    // Modal Show Karein
    new bootstrap.Modal(document.getElementById('productModal')).show();

    // Price Update Listener
    document.querySelectorAll('.addon-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', updateTotalPrice);
    });
}

function updateTotalPrice() {
    let extraPrice = 0;
    document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
        extraPrice += parseFloat(cb.value);
    });
    document.getElementById('modalTotalPrice').innerText = (currentBasePrice + extraPrice).toFixed(2);
}

// Add to Cart Final Button Logic
document.getElementById('confirmAddToCart').addEventListener('click', function() {
    let selectedAddons = [];
    document.querySelectorAll('.addon-checkbox:checked').forEach(cb => {
        selectedAddons.push({
            name: cb.getAttribute('data-name'),
            price: cb.value
        });
    });

    const finalData = {
        id: selectedProduct.id,
        name: selectedProduct.name,
        base_price: currentBasePrice,
        total_price: document.getElementById('modalTotalPrice').innerText,
        addons: selectedAddons
    };

    console.log("Adding to cart:", finalData);
    // Yahan aap apna existing Add to Cart logic call kar sakte hain
    alert('Product added with addons!');
    bootstrap.Modal.getInstance(document.getElementById('productModal')).hide();
});
</script>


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

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        $(document).ready(function() {
    // 1. Check if location exists in storage
    function initLocation() {
        let area = localStorage.getItem('selectedAreaName');
        let city = localStorage.getItem('selectedCityName');
        
        if (area && city) {
            $('#currentLocationText').text(area + ', ' + city);
        } else {
            $('#cityModal').show(); // First time user
        }
    }
    initLocation();

    // 2. Open modal on click
    $('#changeLocationBtn').on('click', function() {
        $('#cityModal').fadeIn();
    });

    // 3. Load Areas based on City
    $('#citySelect').on('change', function() {
        var cityId = $(this).val();
        if(cityId) {
            $.ajax({
                url: '/get-areas/' + cityId,
                type: "GET",
                success: function(data) {
                    $('#areas').empty().append('<option value="">Select Area</option>');
                    $.each(data, function(key, value) {
                        $('#areas').append('<option value="'+ value.id +'" data-name="'+ value.name +'">'+ value.name +' ~eta 45 min</option>');
                    });
                }
            });
        }
    });

    // 4. Save and Update Header
    window.saveAndClose = function() {
        let cityId = $('#citySelect').val();
        let cityName = $("#citySelect option:selected").text();
        let areaId = $('#areas').val();
        let areaName = $("#areas option:selected").data('name');

        if(areaId) {
            // Get delivery fee in background (Save to storage but keep hidden from badge if needed)
            $.ajax({
                url: '/get-delivery-fee/' + areaId,
                type: "GET",
                success: function(response) {
                    localStorage.setItem('userHasSelectedLocation', 'true');
                    localStorage.setItem('selectedAreaId', areaId);
                    localStorage.setItem('selectedAreaName', areaName);
                    localStorage.setItem('selectedCityName', cityName);
                    localStorage.setItem('selectedDeliveryFee', response.delivery_fee);

                    // Update Navbar Text (Like Image 2)
                    $('#currentLocationText').text(areaName + ', ' + cityName);
                    
                    $('#cityModal').fadeOut();
                }
            });
        } else {
            alert("Please select your area");
        }
    }
});
    </script>
    <script>
        // Global Configuration
const currentRestaurantId = "{{ $restaurant->id }}";
const imageBase = "{{ asset('restaurant_images/product') }}";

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

function updateCartCount() {
    $.get("{{ route('cart.count') }}", { restaurant_id: currentRestaurantId }, function(data) {
        $('.cart-count').text(data.count || 0);
    });
}

function loadCartItems() {
    $.get("{{ route('cart.get.details') }}", { restaurant_id: currentRestaurantId }, function(response) {
        let html = '';
        let subtotal = 0;
        let totalQty = 0;
        let footer = $('.offcanvas-footer'); 
        let checkoutContainer = $('#checkout-button-container');

        if(response.cart && Object.keys(response.cart).length > 0) {
            $.each(response.cart, function(id, item) {
                let qty = parseInt(item.quantity);
                let price = parseFloat(item.price);
                let itemTotal = price * qty;
                subtotal += itemTotal;
                totalQty += qty;
                
                let imgPath = `${imageBase}/${item.image}`;

                html += `
                <div class="cart-item-row mb-3 border-bottom pb-3">
                    <div class="d-flex gap-3 align-items-center">
                        <img src="${imgPath}" style="width:60px; height:60px; border-radius:12px; object-fit:cover;" onerror="this.src='https://via.placeholder.com/60'">
                        <div class="flex-grow-1">
                            <h6 class="mb-1 fw-bold text-dark">${item.name}</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="qty-box d-flex align-items-center border rounded-pill px-2">
                                    <button class="btn btn-sm text-danger fw-bold" onclick="changeQty(${item.id}, 'minus')">-</button>
                                    <span class="px-2 small fw-bold">${qty}</span>
                                    <button class="btn btn-sm text-danger fw-bold" onclick="changeQty(${item.id}, 'plus')">+</button>
                                </div>
                                <span class="fw-bold text-dark">Rs. ${itemTotal}</span>
                            </div>
                        </div>
                    </div>
                </div>`;
            });
            
            $('#cartItemsList').html(html);
            $('#cartSubtotal').text('Rs. ' + subtotal);
            $('#cartGrandTotal').text('Rs. ' + (subtotal + 50));
            $('.cart-count').text(totalQty);
            
            // FIXED: Added id="checkoutBtn" inside the dynamic anchor tag
            let checkoutUrl = "{{ route('restaurant.checkout', ['domain' => $restaurant->domain]) }}";
            checkoutContainer.html(`
                <a href="${checkoutUrl}" id="checkoutBtn" class="btn btn-danger w-100 fw-bold py-2 shadow-sm">
                    Proceed to Checkout (Rs. ${subtotal + 50})
                </a>
            `);
            
            footer.show(); 
        } else {
            html = `
            <div class="text-center py-5">
                <div class="mb-3 text-muted" style="font-size: 3rem; opacity: 0.3;">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h6 class="fw-bold text-dark">Your cart is empty</h6>
                <p class="small text-muted">Add some delicious items to get started.</p>
                <button class="btn btn-danger btn-sm rounded-pill px-4 mt-2" data-bs-dismiss="offcanvas">Browse Menu</button>
            </div>`;
            
            $('#cartItemsList').html(html);
            $('.cart-count').text(0);
            checkoutContainer.html('<button class="btn btn-secondary w-100" disabled>Checkout (0)</button>');
            footer.hide(); 
        }
    });
}

function changeQty(id, action) {
    $.post("{{ route('cart.update') }}", {
        _token: "{{ csrf_token() }}",
        id: id,
        action: action,
        restaurant_id: currentRestaurantId
    }, function() {
        loadCartItems();
        updateCartCount();
    });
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
    </script>
</body>

</html>