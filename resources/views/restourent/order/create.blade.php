@extends('layouts.app')

@section('content')
<div class="content-body" style="background: #f0f2f5; font-family: 'Poppins', sans-serif;">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-2">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-3">
                                <div class="input-group border rounded-3 px-2">
                                    <span class="input-group-text bg-transparent border-0"><i
                                            class="fa fa-search text-muted"></i></span>
                                    <input type="text" id="productSearch"
                                        class="form-control bg-transparent border-0 py-2"
                                        placeholder="Search product name...">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select border py-3 fw-600">
                                    <option selected>📂 Categories</option>
                                    <option>🍔 Fast Food</option>
                                    <option>🍹 Drinks</option>
                                </select>
                            </div>
                            {{-- <div class="col-md-3">
                                <button class="btn btn-warning w-100 py-3 rounded-3 fw-bold position-relative"
                                    data-bs-toggle="modal" data-bs-target="#onlineOrdersModal">
                                    <i class="fa fa-globe me-1"></i> Online Orders
                                    <span
                                        class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                        id="online-order-count">
                                        3
                                    </span>
                                </button>
                            </div> --}}
                            <div class="col-md-2">
                                <select class="form-select border py-3 fw-600">
                                    <option selected>📂 Categories</option>
                                    <option>🍔 Fast Food</option>
                                    <option>🍹 Drinks</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="form-select border py-3 text-warning-emphasis fw-bold">
                                    <option selected>🎁 Deals</option>
                                    <option>Happy Hour</option>
                                </select>
                            </div>
                            <div class="col-md-2 text-end">
                                <button class="btn btn-primary rounded-3 w-100 fw-bold py-3"><i
                                        class="fa fa-plus me-1"></i> Custom Item</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-8">
                <div style="height: calc(100vh - 180px); overflow-y: auto; overflow-x: hidden; padding-right: 10px;"
                    id="product-scroll-area">
                    <div class="row g-3" id="product-grid">
                        @for ($i = 1; $i <= 20; $i++) <div class="col-xxl-3 col-xl-4 col-md-4 col-6">
                            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card"
                                onclick="addToCart('Product {{ $i }}', 25.00, '{{asset('restaurant_images/product/1766600573_694c2f7dc8e2b.jpg')}}')"
                                style="transition: 0.2s; cursor: pointer;">

                                <div class="position-relative bg-white text-center p-3" style="height: 150px;">
                                    <img src="{{asset('restaurant_images/product/1766600573_694c2f7dc8e2b.jpg')}}"
                                        class="h-100 w-auto rounded-3" style="object-fit: contain;">
                                    <span
                                        class="position-absolute bottom-0 end-0 m-2 badge bg-success shadow-sm">Available</span>
                                </div>

                                <div class="card-body p-3 text-center bg-white">
                                    <h6 class="fw-bold text-dark mb-1 text-truncate">Classic Burger {{ $i }}</h6>
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <span class="text-primary fw-bolder fs-5">$25.00</span>
                                        <button class="btn btn-light btn-sm rounded-circle shadow-sm"><i
                                                class="fa fa-plus"></i></button>
                                    </div>
                                </div>
                            </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <form action="{{ route('orders.pos.store')}}" class="myform" method="POST">
                @csrf
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-top" style="top: 20px;">
                    <div class="card-header bg-black py-3 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-white">Order Summary</h5>
                        <button class="btn btn-sm btn-outline-light text-danger border-0"
                            onclick="clearCart()"><span>Reset </span></button>
                    </div>
                    <div class="card-body p-0">
                        <div id="cart-items-container" style="height: 350px; overflow-y: auto;" class="p-3">
                            <div id="empty-state" class="text-center mt-5">
                                <i class="fa fa-shopping-basket fa-3x text-light mb-3"></i>
                                <p class="text-muted">No items in cart</p>
                            </div>
                            <table class="table align-middle border-0">
                                <tbody id="cart-body"></tbody>
                            </table>
                        </div>

                        <div class="p-4 bg-white border-top">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Subtotal</span>
                                <span class="fw-bold" id="subtotal-val">$0.00</span>
                            </div>
                            <div class="d-flex justify-content-between mb-4 border-top pt-2">
                                <h4 class="fw-bolder">Total Amount</h4>
                                <h4 class="fw-bolder text-primary" id="total-val">$0.00</h4>
                            </div>
                            <button
                                class="btn btn-success w-100 py-3 rounded-3 fw-bold shadow-sm d-flex justify-content-between align-items-center px-4"
                                style="background: #28a745;">
                                <span>PAY NOW</span>
                                <i class="fa fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="onlineOrdersModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header  text-white rounded-top-4">
                <h5 class="modal-title fw-bold">Incoming Online Orders</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 scroll">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="ps-4">Order ID</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="align-middle border-bottom">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <input type="text" id="online_id_5542"
                                                class="form-control form-control-sm border-0 p-0 fw-bold bg-transparent text-dark"
                                                value="#ORD-5542" readonly style="width: 80px;">
                                            <small class="text-muted d-block" style="font-size: 10px;">Order ID</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" id="online_name_5542"
                                        class="form-control form-control-sm border-0 p-0 fw-bold bg-transparent"
                                        value="Ali Khan" readonly>
                                    <input type="text" id="online_contact_5542"
                                        class="form-control form-control-sm border-0 p-0 text-muted small bg-transparent"
                                        value="03101234567" readonly>
                                </td>
                                <td>
                                    <div class="mb-3 border-bottom pb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="{{asset('restaurant_images/product/1766600573_694c2f7dc8e2b.jpg')}}"
                                                id="online_img_5542_1" class="rounded-2 me-2" width="40" height="40"
                                                style="object-fit: cover;">
                                            <div>
                                                <input type="text" id="online_item_5542_1"
                                                    class="form-control form-control-sm border-0 p-0 fw-bold"
                                                    value="Zinger Burger" readonly>
                                                <input type="number" id="online_price_5542_1" class="d-none"
                                                    value="25.00">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3 border-bottom pb-2">
                                        <div class="d-flex align-items-center">
                                            <img src="{{asset('restaurant_images/product/1766600573_694c2f7dc8e2b.jpg')}}"
                                                id="online_img_5542_2" class="rounded-2 me-2" width="40" height="40"
                                                style="object-fit: cover;">
                                            <div>
                                                <input type="text" id="online_item_5542_2"
                                                    class="form-control form-control-sm border-0 p-0 fw-bold"
                                                    value="Coke" readonly>
                                                <input type="number" id="online_price_5542_2" class="d-none"
                                                    value="5.00">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold text-primary">
                                    $40.00
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-primary btn-sm rounded-pill px-3"
                                        onclick="importMultipleItems('5542', 2)">
                                        Add All to POS
                                    </button>
                                </td>
                            </tr>
                            <style>
                                .form-control:focus {
                                    background-color: #f8f9fa !important;
                                    box-shadow: none !important;
                                    border-bottom: 1px solid #0d6efd !important;
                                    border-radius: 0;
                                }

                                .hover-fill:hover {
                                    background-color: #0d6efd;
                                    color: white;
                                }

                                tr.align-middle:hover {
                                    background-color: #fcfcfc;
                                }
                            </style>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('public/assets/mycode.js') }}"></script>
<script>
    $(document).ready(function() {
         $(document).on('submit', '.myform', function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        var url = $(this).attr('action');
        var method = $(this).attr('method');
        $(this).find(':submit').attr('disabled', true);
        myAjax(url, formdata, method); // your existing ajax helper
    });
    });
</script>
<script>
    let cart = [];

    // 1. Yeh function modal se data uthaye ga (Fix: Function name matched with Button)
    function importMultipleItems(orderId, itemCount) {
        // Customer ki details common hain
        const cName = document.getElementById('online_name_' + orderId).value;
        const cPhone = document.getElementById('online_contact_' + orderId).value;
        const cOrderId = document.getElementById('online_id_' + orderId).value;

        const customerInfo = {
            name: cName,
            phone: cPhone,
            orderId: cOrderId
        };

        // Loop chalayenge jitne items hain (e.g., 2 items)
        for (let i = 1; i <= itemCount; i++) {
            const itemName = document.getElementById(`online_item_${orderId}_${i}`).value;
            const itemPrice = document.getElementById(`online_price_${orderId}_${i}`).value;
            // Image check: agar item ki apni image nahi to main order wali image le lo
            let itemImgElem = document.getElementById(`online_img_${orderId}_${i}`);
            const itemImg = itemImgElem ? itemImgElem.src : document.getElementById(`online_img_${orderId}_1`).src;

            // Har item ko cart mein bhejna
            addToCart(itemName, itemPrice, itemImg, customerInfo);
        }

        // Modal band karna
        $('#onlineOrdersModal').modal('hide');
    }

    // 2. Main Add To Cart Function
    function addToCart(name, price, img, customerData = null) {
        // Unique check: Agar online order hai to OrderID ke sath check karein
        const existingItem = cart.find(item => 
            item.name === name && 
            (!customerData || item.orderId === customerData.orderId)
        );
        
        if (existingItem) {
            existingItem.qty++;
        } else {
            cart.push({ 
                name, 
                price: parseFloat(price), 
                qty: 1, 
                img,
                customerName: customerData ? customerData.name : 'Walk-in',
                customerPhone: customerData ? customerData.phone : '',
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

    // 3. Render Cart (With Hidden Inputs for Backend)
    function renderCart() {
        const cartBody = document.getElementById('cart-body');
        const emptyState = document.getElementById('empty-state');
        cartBody.innerHTML = '';
        
        if (cart.length === 0) {
            emptyState.style.display = 'block';
            document.getElementById('subtotal-val').innerText = `$0.00`;
            document.getElementById('total-val').innerText = `$0.00`;
        } else {
            emptyState.style.display = 'none';
            let subtotal = 0;
            
            cart.forEach((item, index) => {
                subtotal += item.price * item.qty;
                
                cartBody.innerHTML += `
                    <tr class="border-bottom-0">
                        <input type="hidden" name="cart[${index}][restaurant_id]" value="${item.name}">
                        <input type="hidden" name="cart[${index}][name]" value="${item.name}">
                        <input type="hidden" name="cart[${index}][price]" value="${item.price}">
                        <input type="hidden" name="cart[${index}][qty]" value="${item.qty}">
                        <input type="hidden" name="cart[${index}][customer_name]" value="${item.customerName}">
                        <input type="hidden" name="cart[${index}][order_id]" value="${item.orderId}">

                        <td width="15%"><img src="${item.img}" class="rounded-2" width="40" height="40" style="object-fit:cover;"></td>
                        <td width="45%">
                            <span class="fw-bold d-block small">${item.name}</span>
                            <small class="text-primary fw-bold">$${item.price.toFixed(2)}</small>
                        </td>
                        <td width="30%">
                            <div class="d-flex align-items-center border rounded-pill bg-white px-1">
                                <button type="button" class="btn btn-sm py-0 border-0" onclick="updateQty(${index}, -1)">-</button>
                                <span class="px-2 small fw-bold">${item.qty}</span>
                                <button type="button" class="btn btn-sm py-0 border-0" onclick="updateQty(${index}, 1)">+</button>
                            </div>
                        </td>
                        <td width="10%" class="text-end fw-bold small">$${(item.price * item.qty).toFixed(2)}</td>
                    </tr>
                `;
            });
            
            document.getElementById('subtotal-val').innerText = `$${subtotal.toFixed(2)}`;
            document.getElementById('total-val').innerText = `$${subtotal.toFixed(2)}`;
        }
    }
</script>
<style>
    .product-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .1) !important;
    }

    .fw-600 {
        font-weight: 600;
    }

    #cart-items-container::-webkit-scrollbar,
    #product-scroll-area::-webkit-scrollbar {
        width: 5px;
    }

    #cart-items-container::-webkit-scrollbar-thumb,
    #product-scroll-area::-webkit-scrollbar-thumb {
        background: #ddd;
        border-radius: 10px;
    }
</style>
@endsection