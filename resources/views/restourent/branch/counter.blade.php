@extends('layouts.app')

@section('content')
<style>
    :root {
        --pos-primary: #4361ee;
        --pos-secondary: #3f37c9;
        --pos-success: #4cc9f0;
        --pos-bg: #f8fafc;
        --pos-card-bg: #ffffff;
        --text-main: #2b3674;
        --text-muted: #a3aed0;
    }

    .content-body { 
        background-color: var(--pos-bg) !important; 
        font-family: 'Inter', sans-serif; 
        color: var(--text-main);
    }

    /* Modern Scrollbar */
    ::-webkit-scrollbar { width: 6px; height: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #9ca3af; }

    /* Top Navigation / Filters */
    .filter-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 20px;
    }

    .custom-search {
        background: #f4f7fe !important;
        border: 1px solid #e0e5f2 !important;
        border-radius: 15px !important;
        padding: 12px 20px;
        font-size: 0.95rem;
    }

    /* Product Grid Styling */
    .product-grid-scroll {
        height: calc(100vh - 230px);
        overflow-y: auto;
        padding-right: 8px;
    }

    .product-card {
        border: none;
        border-radius: 24px;
        background: var(--pos-card-bg);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
    }

    .product-img-container {
        padding: 15px;
        background: #f4f7fe;
        border-radius: 20px;
        margin: 10px;
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-img-container img {
        max-height: 100%;
        transition: 0.4s;
        filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));
    }

    .product-card:hover .product-img-container img {
        transform: scale(1.1) rotate(5deg);
    }

    .price-badge {
        background: var(--pos-primary);
        color: white;
        padding: 6px 14px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    /* Order Sidebar (Cart) */
    .order-sidebar {
        background: white;
        border-radius: 30px;
        height: calc(100vh - 60px);
        display: flex;
        flex-direction: column;
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        border: 1px solid #f1f4f9;
    }

    .cart-item {
        display: flex;
        align-items: center;
        padding: 15px;
        margin-bottom: 12px;
        border-radius: 18px;
        background: #f8fafc;
        transition: 0.2s;
    }

    .cart-item:hover { background: #f1f4f9; }

    .qty-control {
        background: white;
        border-radius: 12px;
        padding: 4px;
        border: 1px solid #e0e5f2;
        display: flex;
        align-items: center;
    }

    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: none;
        background: #f4f7fe;
        color: var(--pos-primary);
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.2s;
    }

    .qty-btn:hover { background: var(--pos-primary); color: white; }

    /* Summary Section */
    .summary-box {
        background: #f4f7fe;
        border-radius: 24px;
        padding: 24px;
        margin: 15px;
    }

    .pay-button {
        background: var(--pos-primary);
        border: none;
        border-radius: 18px;
        padding: 18px;
        font-weight: 700;
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
    }

    .pay-button:hover {
        background: var(--pos-secondary);
        transform: translateY(-2px);
        box-shadow: 0 15px 25px rgba(67, 97, 238, 0.3);
    }
</style>

<div class="content-body px-3 py-3">
    <div class="container-fluid">
        <div class="card filter-card border-0 mb-4 shadow-sm">
            <div class="card-body p-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" id="productSearch" class="form-control custom-search" placeholder="Search for menu items...">
                    </div>
                    <div class="col-md-2">
                        <select class="form-select custom-search">
                            <option>All Categories</option>
                            <option>Fast Food</option>
                            <option>Beverages</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-warning w-100 rounded-4 fw-bold py-2 position-relative" data-bs-toggle="modal" data-bs-target="#onlineOrdersModal">
                            <i class="fa fa-cloud-download-alt me-2"></i> Online Orders
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger shadow">3</span>
                        </button>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-primary w-100 rounded-4 fw-bold py-2 border-2">
                            <i class="fa fa-plus-circle me-1"></i> Add Custom
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-8 col-lg-7">
                <div class="product-grid-scroll" id="product-scroll-area">
                    <div class="row g-3" id="product-grid">
                        @for ($i = 1; $i <= 12; $i++)
                        <div class="col-xxl-3 col-xl-4 col-sm-6">
                            <div class="card product-card h-100 shadow-sm" onclick="addToCart('Zinger Burger {{ $i }}', 450.00, '{{asset('restaurant_images/product/burger.jpg')}}')">
                                <div class="product-img-container">
                                    <img src="{{asset('restaurant_images/product/1766600573_694c2f7dc8e2b.jpg')}}" class="img-fluid">
                                    <span class="position-absolute top-0 start-0 m-3 badge bg-white text-success rounded-pill shadow-sm py-2 px-3 fw-bold" style="font-size: 10px;">Available</span>
                                </div>
                                <div class="card-body pt-1">
                                    <h6 class="fw-800 text-dark mb-2">Double Beef Zinger</h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-primary fw-bold fs-5">RS 450</span>
                                        <div class="btn btn-light btn-sm rounded-3"><i class="fa fa-plus"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-5">
                <form action="{{ route('orders.pos.store')}}" class="myform" method="POST">
                    @csrf
                    <div class="order-sidebar shadow-sm">
                        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="fw-900 mb-0">Order Details</h5>
                                <small class="text-muted"><i class="fa fa-user-circle me-1"></i> Cashier: Ali | Table #12</small>
                            </div>
                            <button type="button" class="btn btn-light rounded-circle text-danger shadow-sm" onclick="clearCart()">
                                <i class="fa fa-trash-alt"></i>
                            </button>
                        </div>
                        
                        <div id="cart-items-container" style="flex-grow: 1; overflow-y: auto;" class="p-3">
                            <div id="empty-state" class="text-center mt-5 py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/11329/11329060.png" width="80" class="opacity-25 mb-3">
                                <p class="text-muted fw-600">No items in cart yet</p>
                            </div>
                            <div id="cart-body-new">
                                </div>
                        </div>

                        <div class="summary-box">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted fw-600">Subtotal</span>
                                <span class="fw-bold text-dark" id="subtotal-val">RS 0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 border-top pt-3">
                                <h5 class="fw-900 mb-0">Total Amount</h5>
                                <h5 class="fw-900 text-primary mb-0" id="total-val">RS 0.00</h5>
                            </div>
                            <button type="submit" class="btn pay-button w-100 text-white d-flex justify-content-between align-items-center px-4">
                                <span class="fs-6">COMPLETE TRANSACTION</span>
                                <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let cart = [];

    function addToCart(name, price, img, customerData = null) {
        const existingItem = cart.find(item => item.name === name && (!customerData || item.orderId === customerData.orderId));
        if (existingItem) {
            existingItem.qty++;
        } else {
            cart.push({ 
                name, price: parseFloat(price), qty: 1, img,
                customerName: customerData ? customerData.name : 'Walk-in',
                orderId: customerData ? customerData.orderId : ''
            });
        }
        renderCart();
    }

    function updateQty(index, change) {
        cart[index].qty += change;
        if (cart[index].qty < 1) cart.splice(index, 1);
        renderCart();
    }

    function clearCart() {
        cart = [];
        renderCart();
    }

    function renderCart() {
        const cartBody = document.getElementById('cart-body-new');
        const emptyState = document.getElementById('empty-state');
        cartBody.innerHTML = '';
        
        if (cart.length === 0) {
            emptyState.style.display = 'block';
            document.getElementById('subtotal-val').innerText = `RS 0.00`;
            document.getElementById('total-val').innerText = `RS 0.00`;
        } else {
            emptyState.style.display = 'none';
            let subtotal = 0;
            
            cart.forEach((item, index) => {
                subtotal += item.price * item.qty;
                cartBody.innerHTML += `
                    <div class="cart-item shadow-sm">
                        <img src="${item.img}" class="rounded-3 me-3" width="55" height="55" style="object-fit:cover;">
                        <div class="flex-grow-1">
                            <h6 class="mb-0 fw-bold text-dark" style="font-size: 14px;">${item.name}</h6>
                            <span class="text-primary fw-bold" style="font-size: 13px;">RS ${item.price}</span>
                        </div>
                        <div class="qty-control">
                            <button type="button" class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                            <span class="px-3 fw-bold small">${item.qty}</span>
                            <button type="button" class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                        </div>
                        <input type="hidden" name="cart[${index}][name]" value="${item.name}">
                        <input type="hidden" name="cart[${index}][price]" value="${item.price}">
                        <input type="hidden" name="cart[${index}][qty]" value="${item.qty}">
                    </div>
                `;
            });
            document.getElementById('subtotal-val').innerText = `RS ${subtotal.toFixed(2)}`;
            document.getElementById('total-val').innerText = `RS ${subtotal.toFixed(2)}`;
        }
    }
</script>
@endsection