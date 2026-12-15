<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$restaurant->name}} | Premium Dining</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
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
    border-bottom: 1px solid rgba(0,0,0,0.05);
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

.cat-pill.active, .cat-pill:hover {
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
    box-shadow: 0 5px 15px rgba(0,0,0,0.03);
    border: 1px solid rgba(0,0,0,0.02);
}

.product-card-horizontal:hover {
    transform: scale(1.02);
    box-shadow: 0 15px 30px rgba(0,0,0,0.08);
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
.scroll-hide::-webkit-scrollbar { display: none; }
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
    background-color: #28a745; /* Success Green for a second */
}

.btn-add.bg-success {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
}

.offcanvas-footer {
    background-color: #fff;
    box-shadow: 0 -5px 15px rgba(0,0,0,0.05);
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
</style>
<body>

<nav class="navbar navbar-expand-lg sticky-top main-nav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <span class="brand-dot"></span>
            <span class="ms-2 fw-bold">{{$restaurant->name}}</span>
        </a>

        <div class="delivery-badge d-none d-md-flex align-items-center ms-4 me-auto">
            <div class="icon-circle me-2"><i class="fas fa-map-marker-alt"></i></div>
            <div class="text-start">
                <small class="d-block opacity-75">Deliver to</small>
                <span class="fw-semibold">Select Location <i class="fas fa-chevron-down small"></i></span>
            </div>
        </div>

        <div class="nav-actions d-flex align-items-center">
           <div class="cart-wrapper ms-3" data-bs-toggle="offcanvas" data-bs-target="#cartSidebar" style="cursor: pointer;">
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
        <a href="{{ url('/website') }}" class="btn btn-danger btn-lg w-100 rounded-3 fw-bold">Checkout</a>
    </div>
</div>
<section class="hero-section">
    <div class="owl-carousel owl-theme main-slider">
        @foreach($Banner as $item)
        <div class="item hero-slide" style="background-image: linear-gradient(rgba(0,0,0,0.2), rgba(0,0,0,0.6)), url('{{ asset('restaurant/banners/'.$item->image) }}');">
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
                <img src="{{asset('restaurant/categories/'.$item->image)}}" width="20" class="me-2 rounded" alt=""> {{$item->name}}
            </a>
            @endforeach
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="section-header d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0">Signature Deals</h2>
            <div class="title-line"></div>
        </div>
        <a href="#" class="text-danger fw-bold text-decoration-none">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>

    <div class="row g-4">
        @foreach($Product as $item)
        <div class="col-md-6 col-lg-4">
            <div class="product-card-horizontal">
                <div class="img-container">
                    <img src="{{asset('restaurant_images/product/'.$item->image)}}" alt="{{$item->name}}">
                </div>
                <div class="product-info">
                    <h6 class="fw-bold mb-1">{{$item->name}}</h6>
                    <p class="small text-muted mb-3 line-clamp-2">{{$item->description}}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="price-tag">Rs. {{$item->price}}</span>
             <button class="btn-add add-to-cart" 
    data-id="{{$item->id}}" 
    data-name="{{$item->name}}" 
    data-price="{{$item->price}}" 
    data-category="{{$item->category_id}}"
    data-restaurant="{{$restaurant->id}}"
   data-image="{{$item->image}}"> <i class="fas fa-plus"></i>
</button>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<footer class="main-footer">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4">
                <h3 class="fw-bold text-white mb-4">{{$restaurant->name}}<span class="text-danger">.</span></h3>
                <p class="text-white mb-4 pe-lg-5">Premium food experience delivered with love. We ensure the highest quality ingredients for every bite.</p>
                <div class="social-links d-flex gap-3">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-4">
                <h6 class="text-white fw-bold mb-4">Contact Details</h6>
                <ul class="list-unstyled text-white footer-contact">
                    <li class="mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i> {{$restaurant->address}}</li>
                    <li class="mb-3"><i class="fas fa-phone-alt text-danger me-2"></i> {{$restaurant->phone}}</li>
                    <li class="mb-3"><i class="fas fa-clock text-danger me-2"></i> {{ $restaurant->business_hours }}</li>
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
            <p class="small text-white mb-0">© 2025 {{$restaurant->name}}. Crafted by <a href="#" class="text-white">TeamUraan</a></p>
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
// Sidebar khulne par data load karein
$('#cartSidebar').on('show.bs.offcanvas', function () {
    loadCartItems();
});
// Clear Cart Function
function clearCart() {
    if(confirm("Are you sure you want to clear the cart?")) {
        $.post("{{ route('cart.clear') }}", { _token: "{{ csrf_token() }}" }, function(response) {
            $('.cart-count').text(0);
            $('#cartItemsList').html('<p class="text-center py-5">Your cart is empty</p>');
            $('#cartSubtotal').text('Rs. 0');
            $('#cartGrandTotal').text('Rs. 50');
            // Pop-up band karne ke liye (optional)
            // bootstrap.Offcanvas.getInstance(document.getElementById('cartSidebar')).hide();
        });
    }
}

// Update quantity logic in loadCartItems
function loadCartItems() {
    $.get("{{ route('cart.get.details') }}", function(response) {
        let html = '';
        let subtotal = 0;
        let totalQty = 0;
const imageBase = "{{ asset('restaurant_images/product') }}";

        if(response.cart && Object.keys(response.cart).length > 0) {
            $.each(response.cart, function(id, item) {
                let qty = parseInt(item.quantity); // Ensure it's a number
                let price = parseFloat(item.price);
                subtotal += (price * qty);
                totalQty += qty;
html += `
<div class="cart-item-row mb-3 border-bottom pb-2">
    <div class="d-flex gap-2 align-items-center">
        <img src="${imageBase}/${item.image}" style="width:50px; height:50px; border-radius:8px; object-fit:cover;">
        <div class="flex-grow-1">
            <h6 class="mb-0 fw-bold" style="font-size:0.9rem;">${item.name}</h6>
            <div class="d-flex justify-content-between align-items-center mt-1">
                <div class="qty-box d-flex align-items-center border rounded">
                    <button class="btn btn-sm py-0 px-2" onclick="changeQty(${id}, 'minus')">-</button>
                    <span class="fw-bold px-2" style="font-size:0.85rem;">${qty}</span>
                    <button class="btn btn-sm py-0 px-2" onclick="changeQty(${id}, 'plus')">+</button>
                </div>
                <span class="text-danger fw-bold">Rs. ${price * qty}</span>
            </div>
        </div>
    </div>
</div>`;

            });
            $('.cart-count').text(totalQty); // Sync nav count
        } else {
            html = '<div class="text-center py-5"><p class="text-muted">Cart is empty</p></div>';
            $('.cart-count').text(0);
        }

        $('#cartItemsList').html(html);
        $('#cartSubtotal').text('Rs. ' + subtotal);
        $('#cartGrandTotal').text('Rs. ' + (subtotal + 50));
    });
}

// Plus Minus Function
function changeQty(id, action) {
    $.post("{{ route('cart.update') }}", {
        _token: "{{ csrf_token() }}",
        id: id,
        action: action
    }, function() {
        loadCartItems(); // Refresh pop-up
        updateCartCount(); // Refresh Nav Count
    });
}
        $(document).ready(function() {
    // Page load par initial count set karein
    updateCartCount();

    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        let btn = $(this);
        let productId = btn.data('id');

        // Loading state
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
                restaurant_id: btn.data('restaurant')
            },
            success: function(response) {
                if(response.status === 'success') {
                    // Badge update with animation
                    let cartBadge = $('.cart-count');
                    cartBadge.text(response.cartCount).addClass('bump');
                    
                    // Button feedback
                    btn.html('<i class="fas fa-check"></i>').addClass('btn-success').removeClass('btn-danger');
                    
                    setTimeout(() => {
                        btn.prop('disabled', false).html('<i class="fas fa-plus"></i>').removeClass('btn-success').addClass('btn-danger');
                        cartBadge.removeClass('bump');
                    }, 1000);
                }
            }
        });
    });

    function updateCartCount() {
        $.get("{{ route('cart.count') }}", function(data) {
            $('.cart-count').text(data.count);
        });
    }
});
        $(document).ready(function(){
    // Hero Slider Initialization
    $(".main-slider").owlCarousel({
        items: 1,
        loop: true,
        autoplay: true,
        autoplayTimeout: 5000,
        animateOut: 'fadeOut',
        nav: false,
        dots: false,
        smartSpeed: 1000
    });

    // Smooth Scroll for Categories
    $('.cat-pill').on('click', function(e) {
        if (this.hash !== "") {
            e.preventDefault();
            var hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 140
            }, 800);
            
            // Update Active State
            $('.cat-pill').removeClass('active');
            $(this).addClass('active');
        }
    });

    // Navbar Scroll Effect
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('.main-nav').addClass('shadow-sm');
        } else {
            $('.main-nav').removeClass('shadow-sm');
        }
    });
});
    </script>
</body>
</html>