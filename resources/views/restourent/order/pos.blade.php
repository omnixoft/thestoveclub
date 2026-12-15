<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ULTRA POS - Professional Terminal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pos-blue: #4361ee;
            --pos-dark: #0f172a;
            --pos-bg: #f1f5f9;
            --pos-border: #e2e8f0;
            --pos-orange: #f59e0b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--pos-bg);
            height: 100vh;
            overflow: hidden;
        }

        /* Full Screen Grid Layout */
        .pos-container {
            display: grid;
            grid-template-columns: 1fr 420px;
            grid-template-rows: 65px 1fr;
            height: 100vh;
        }

        /* --- Header Section --- */
        .pos-header {
            grid-column: span 2;
            background: var(--pos-dark);
            color: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
            justify-content: space-between;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        /* --- Left Catalog Section --- */
        .catalog-side {
            padding: 20px;
            overflow-y: auto;
            border-right: 1px solid var(--pos-border);
        }

        .filter-toolbar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            position: sticky;
            top: 0;
            background: var(--pos-bg);
            padding: 5px 0 15px 0;
            z-index: 100;
        }

        .pos-input {
            border-radius: 12px !important;
            border: 1px solid var(--pos-border) !important;
            height: 50px;
            font-size: 15px;
            font-weight: 600;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 18px;
        }

        .product-card {
            background: white;
            border-radius: 20px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: 0.25s;
            border: 1px solid transparent;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.02);
        }

        .product-card:hover {
            transform: translateY(-5px);
            border-color: var(--pos-blue);
            box-shadow: 0 12px 20px rgba(67, 97, 238, 0.1);
        }

        .product-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 10px;
        }

        .product-card h6 {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 5px;
            color: #1e293b;
        }

        .product-card .price-tag {
            color: var(--pos-blue);
            font-weight: 800;
            font-size: 15px;
        }

        /* --- Right Cart Side --- */
        .cart-side {
            background: white;
            display: flex;
            flex-direction: column;
            height: 100%;
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.02);
        }

        .cart-header {
            padding: 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-items-area {
            flex-grow: 1;
            overflow-y: auto;
            padding: 15px;
            height: 100px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 15px;
            margin-bottom: 12px;
        }

        .qty-ctrl {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }

        .qty-btn {
            width: 30px;
            height: 30px;
            border: none;
            background: none;
            font-weight: 900;
            color: var(--pos-blue);
        }

        .cart-footer {
            padding: 20px;
            background: white;
            border-top: 1px solid #f1f5f9;
        }

        .total-display {
            background: var(--pos-dark);
            color: white;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-main-pay {
            background: var(--pos-blue);
            color: white;
            border: none;
            width: 100%;
            padding: 18px;
            border-radius: 15px;
            font-weight: 800;
            font-size: 18px;
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
        }

        .btn-hold-alt {
            background: #f1f5f9;
            color: #475569;
            padding: 18px;
            border-radius: 15px;
            font-weight: 700;
            border: 1px solid var(--pos-border);
        }

        /* Scrollbar Custom */
        ::-webkit-scrollbar {
            width: 5px;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
    </style>
    <style>
        /* Custom Radio Buttons for Order Type */
        .btn-check:checked+.btn-outline-primary {
            background-color: var(--pos-blue);
            color: white;
            box-shadow: 0 4px 8px rgba(67, 97, 238, 0.2);
        }

        .order-settings label {
            font-size: 11px;
            letter-spacing: 0.5px;
        }

        .custom-scroll::-webkit-scrollbar {
            height: 3px;
        }

        .form-select-sm {
            height: 35px;
            border-radius: 8px;
            font-size: 13px;
        }

        /* Receipt Print update for Order Type */
        @media print {
            .receipt-info::after {
                content: "TYPE: " attr(data-otype);
                display: block;
                font-size: 12px;
                font-weight: bold;
                text-align: center;
                border: 1px dashed black;
                margin-top: 5px;
            }
        }
    </style>
</head>

<body>

    <div class="pos-container">
        <header class="pos-header">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary p-2 rounded-3"><i class="fa fa-shopping-cart text-white"></i></div>
                <h5 class="m-0 fw-800">TEAMURRAN_POS</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-warning btn-sm rounded-pill px-3 fw-bold" onclick="showHeldOrders()">
                    <i class="fa fa-pause-circle"></i> Held Orders (<span id="held-count">0</span>)
                </button>
                <div class="font-monospace small border-start ps-3 d-none d-md-block" id="real-clock">00:00:00</div>
                <button class="btn btn-outline-light btn-sm" onclick="location.reload()"><i
                        class="fa fa-sync"></i></button>
            </div>
        </header>

        <div class="catalog-side">
            <div class="filter-toolbar">
                <div class="flex-grow-1">
                    <input type="text" id="productSearch" class="form-control pos-input"
                        placeholder="Search menu items... (Shortcut: F2)">
                </div>
                <select class="form-select pos-input" id="category_id" style="width: 200px;">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
                <!--<select class="form-select pos-input" id="subcategory_id" style="width: 200px;" disabled>-->
                <!--    <option value="">Subcategory</option>-->
                <!--</select>-->
            </div>

            <div class="product-grid" id="product-grid">
            </div>
        </div>

        <div class="cart-side">
            <div class="cart-header">
                <h6 class="fw-800 m-0">Current Bill</h6>
                <button class="btn btn-sm text-danger fw-bold" onclick="clearCart()">RESET</button>
            </div>

            <div class="cart-items-area" id="cart-list">
                <div id="empty-state" class="text-center mt-5 opacity-25">
                    <i class="fa fa-file-invoice fa-4x mb-3"></i>
                    <h6>Empty Order</h6>
                </div>
            </div>

            <div class="cart-footer">
                <div class="d-flex justify-content-between mb-2 px-1">
                    <span class="text-muted small fw-bold">Items Count: <span id="item-count">0</span></span>
                    <span class="text-muted small fw-bold" id="subtotal-val">RS 0.00</span>
                </div>

                <div class="total-display">
                    <span class="fw-bold h5 m-0">TOTAL</span>
                    <span class="fw-800 h3 m-0" id="total-val">RS 0.00</span>
                </div>

                <form action="{{ route('orders.pos.store') }}" method="POST" id="pos-submit-form">
                    @csrf
                    <div id="hidden-cart-data"></div>
                    <input type="hidden" name="total_amount" id="final-total-input">
                    <div class="order-settings px-2 mb-3">
                        <div class="row g-2 mb-2">
                            <div class="col-12">
                                <label class="small fw-bold text-muted mb-1"><i class="fa fa-utensils"></i> ORDER
                                    TYPE</label>
                                <div class="d-flex gap-1 overflow-auto pb-1 custom-scroll">

                                    <input type="radio" class="btn-check" name="order_type" id="type_takeaway"
                                        value="takeaway" checked>
                                    <label class="btn btn-outline-primary btn-sm flex-fill fw-bold"
                                        for="type_takeaway">TAKEAWAY</label>

                                    <input type="radio" class="btn-check" name="order_type" id="type_delivery"
                                        value="delivery">
                                    <label class="btn btn-outline-primary btn-sm flex-fill fw-bold"
                                        for="type_delivery">DELIVERY</label>


                                    <input type="radio" class="btn-check" name="order_type" id="type_dinein"
                                        value="dine_in">
                                    <label class="btn btn-outline-primary btn-sm flex-fill fw-bold"
                                        for="type_dinein">DINE-IN</label>
                                    <input type="radio" class="btn-check" name="order_type" id="type_pickup"
                                        value="pickup">
                                    <label class="btn btn-outline-primary btn-sm flex-fill fw-bold"
                                        for="type_pickup">Pickup</label>
                                </div>
                            </div>
                        </div>
                        <div id="customer-info-fields" class="px-2 mb-3">
                        </div>

                        <div class="order-settings px-2 mb-3">
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="small fw-bold text-muted mb-1"><i class="fa fa-wallet"></i>
                                    PAYMENT</label>
                                <select name="payment_method"
                                    class="form-select form-select-sm fw-bold border-primary text-primary">
                                    <option value="cash">CASH </option>
                                    <option value="cod">COD</option>
                                    <option value="online">ONLINE</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-muted mb-1"><i class="fa fa-globe"></i> SOURCE</label>
                                <select name="order_source" class="form-select form-select-sm fw-bold">
                                    <option value="offline">OFFLINE</option>
                                    <option value="website">WEBSITE</option>
                                    <option value="whatsapp">WHATSAPP</option>
                                    <option value="instagram">INSTAGRAM</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-4">
                            <button type="button" class="btn btn-hold-alt w-100" onclick="holdOrder()">
                                <i class="fa fa-hand-paper d-block mb-1"></i> HOLD
                            </button>
                        </div>
                        <div class="col-8">
                            <button type="submit" class="btn btn-main-pay">
                                <div class="d-flex justify-content-between px-2">
                                    <span>PAY NOW</span>
                                    <i class="fa fa-chevron-right"></i>
                                </div>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="thermal-receipt" class="d-none">
        <div class="receipt-wrapper">
            <div class="receipt-header text-center">
                <h2 id="rec-restaurant-name" class="receipt-brand">RESTAURANT NAME</h2>
                <p id="rec-branch-name" class="receipt-branch">Main Branch</p>
                <div class="receipt-info">
                    <p id="rec-address">Street Address, City</p>
                    <p id="rec-phone">Phone: 000-0000000</p>
                </div>
            </div>

            <div class="divider"></div>

            <div class="order-meta">
                <div class="d-flex justify-content-between">
                    <span>Order ID: <strong id="rec-order-id">#0000</strong></span>
                    <span id="rec-date">00/00/00 00:00</span>
                </div>
                <p>Cashier: {{ Auth::user()->name }}</p>
            </div>

            <div class="divider"></div>

            <table class="receipt-table">
                <thead>
                    <tr>
                        <th class="text-start">ITEM</th>
                        <th class="text-center">QTY</th>
                        <th class="text-end">TOTAL</th>
                    </tr>
                </thead>
                <tbody id="rec-items-list">
                </tbody>
            </table>

            <div class="divider"></div>

            <div class="receipt-totals">
                <div class="d-flex justify-content-between">
                    <span>Subtotal:</span>
                    <span id="rec-subtotal">RS 0.00</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Discount:</span>
                    <span id="rec-discount">RS 0.00</span>
                </div>
                <div class="d-flex justify-content-between grand-total">
                    <span>GRAND TOTAL:</span>
                    <span id="rec-final-total">RS 0.00</span>
                </div>
            </div>

            <div class="divider"></div>

            <div class="receipt-footer text-center">
                <p class="thanks">THANK YOU FOR YOUR VISIT!</p>
                <p class="software-tag">Powered by TEAMURRAN_POS</p>
            </div>
        </div>
    </div>

    <style>
        /* Screen View: Hide receipt from web UI */
        #thermal-receipt {
            display: none;
        }

        /* Receipt screen styles */
        .receipt-wrapper { width: 100%; }
        .receipt-brand { font-size: 20px; font-weight: 800; margin-bottom: 2px; text-transform: uppercase; }
        .receipt-branch { font-size: 14px; margin-bottom: 5px; }
        .receipt-info p { font-size: 12px; margin: 0; line-height: 1.2; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; width: 100%; }
        .order-meta { font-size: 12px; margin-bottom: 5px; }
        .order-meta p { margin: 0; }
        .receipt-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .receipt-table th { border-bottom: 1px solid #000; padding-bottom: 4px; text-transform: uppercase; }
        .receipt-table td { padding: 4px 0; vertical-align: top; }
        .receipt-totals { font-size: 14px; line-height: 1.6; }
        .grand-total { font-weight: 800; font-size: 16px; border-top: 1px double #000; margin-top: 4px; padding-top: 4px; }
        .thanks { font-weight: bold; margin-top: 15px; font-size: 14px; }
        .software-tag { font-size: 10px; margin-top: 5px; opacity: 0.8; }
    </style>
    <div class="modal fade" id="heldModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content" style="border-radius: 20px; border: none;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-800">Paused Orders</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="text-muted small">
                                <tr>
                                    <th>TIME</th>
                                    <th>ITEMS</th>
                                    <th>AMOUNT</th>
                                    <th class="text-end">ACTION</th>
                                </tr>
                            </thead>
                            <tbody id="held-list-ui"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).on('change', 'input[name="order_type"]', function() {
    let type = $(this).val();
    let fields = $('#customer-info-fields');
    fields.empty();

    if (type === 'delivery') {
        fields.append(`
            <div class="card p-2 bg-light border-0">
                <input type="text" name="customer_name" class="form-control form-control-sm mb-2" placeholder="Customer Name" required>
                <input type="text" name="customer_phone" class="form-control form-control-sm mb-2" placeholder="Phone Number" required>
                <textarea name="customer_address" class="form-control form-control-sm" placeholder="Full Delivery Address" rows="2" required></textarea>
            </div>
        `);
    } else if (type === 'pickup') {
        fields.append(`
            <div class="card p-2 bg-light border-0">
                <input type="text" name="customer_name" class="form-control form-control-sm mb-2" placeholder="Customer Name" required>
                <input type="text" name="customer_phone" class="form-control form-control-sm" placeholder="Phone Number" required>
            </div>
        `);
    }
});
        let cart = [];

    // --- 1. Back/Close Restriction ---
    window.onbeforeunload = function() {
        if (cart.length > 0) return "Active order in cart! Are you sure?";
    };

    // --- 2. Real-time Clock ---
    setInterval(() => {
        document.getElementById('real-clock').innerText = new Date().toLocaleTimeString();
    }, 1000);

    // --- 3. AJAX Data Loading (Original Logic) ---
    $(document).ready(function() {
        updateHeldBadge();
        fetchProducts();

        $('#category_id').on('change', function() {
            let catId = $(this).val();
            let subSelect = $('#subcategory_id');
            if(catId) {
                $.get("{{ url('/get-subcategories') }}/" + catId, function(data) {
                    let opt = '<option value="">Subcategory</option>';
                    data.forEach(s => opt += `<option value="${s.id}">${s.name}</option>`);
                    subSelect.html(opt).prop('disabled', false);
                });
            } else {
                subSelect.html('<option>Subcategory</option>').prop('disabled', true);
            }
            fetchProducts();
        });

        $('#subcategory_id, #productSearch').on('change keyup', fetchProducts);
    });

    function fetchProducts() {
        $.get("{{ route('orders.pos.getProducts') }}", {
            category_id: $('#category_id').val(),
            subcategory_id: $('#subcategory_id').val(),
            search: $('#productSearch').val()
        }, function(products) {
            let html = '';
            products.forEach(p => {
                let img = p.image ? `{{ asset('public/restaurant_images/product/') }}/${p.image}` : `https://via.placeholder.com/150`;
                html += `
                    <div class="product-card" onclick="addToCart(${p.id}, '${p.name}', ${p.price}, '${img}')">
                        <img src="${img}" onerror="this.src='https://via.placeholder.com/150'">
                        <h6>${p.name}</h6>
                        <div class="price-tag">RS ${p.price}</div>
                    </div>`;
            });
            $('#product-grid').html(html || '<div class="col-12 text-center py-5">No products found</div>');
        });
    }

    // --- 4. Cart Management ---
    function addToCart(id, name, price, img) {
        let item = cart.find(i => i.id === id);
        if (item) item.qty++;
        else cart.push({ id, name, price, qty: 1, img });
        renderCart();
    }

    function renderCart() {
        let list = $('#cart-list');
        let hidden = $('#hidden-cart-data');
        list.empty(); hidden.empty();
        
        if (cart.length === 0) {
            $('#empty-state').show();
            $('#total-val, #subtotal-val').text('RS 0.00');
            $('#item-count').text('0');
            return;
        }

        $('#empty-state').hide();
        let total = 0;
        cart.forEach((item, index) => {
            total += item.price * item.qty;
            list.append(`
                <div class="cart-item shadow-sm">
                    <img src="${item.img}" width="45" height="45" class="rounded">
                    <div class="flex-grow-1">
                        <div class="fw-bold small">${item.name}</div>
                        <div class="small text-primary fw-bold">RS ${item.price}</div>
                    </div>
                    <div class="qty-ctrl">
                        <button type="button" class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                        <span class="px-2 small fw-bold">${item.qty}</span>
                        <button type="button" class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                    </div>
                </div>
            `);
           // renderCart function ke andar jahan hidden inputs generate ho rahe hain:
hidden.append(`
    <input type="hidden" name="cart[${index}][product_id]" value="${item.id}">
    <input type="hidden" name="cart[${index}][qty]" value="${item.qty}">
    <input type="hidden" name="cart[${index}][price]" value="${item.price}">
    <input type="hidden" name="cart[${index}][name]" value="${item.name}"> 
`);
        });

        $('#total-val').text(`RS ${total.toFixed(2)}`);
        $('#subtotal-val').text(`RS ${total.toFixed(2)}`);
        $('#final-total-input').val(total.toFixed(2));
        $('#item-count').text(cart.length);
    }

    function updateQty(idx, delta) {
        cart[idx].qty += delta;
        if (cart[idx].qty < 1) cart.splice(idx, 1);
        renderCart();
    }

    function clearCart() { cart = []; renderCart(); }

    // --- 5. Hold & Restore Logic (Detailed) ---

    // Order ko Hold list mein dalne ke liye
    function holdOrder() {
        if (cart.length === 0) {
            Swal.fire('Empty!', 'Cart mein kuch nahi hai hold karne ke liye.', 'warning');
            return;
        }

        let held = JSON.parse(localStorage.getItem('held_orders')) || [];
        
        // Naya order object create karein
        let newHold = {
            id: Date.now(), // Unique ID for identification
            time: new Date().toLocaleTimeString(),
            items: [...cart],
            total: $('#total-val').text()
        };

        held.push(newHold);
        localStorage.setItem('held_orders', JSON.stringify(held));
        
        clearCart(); // Cart khali karein
        updateHeldBadge(); // Badge update karein
        Swal.fire('Order Held!', 'Ye order "Held Orders" list mein chala gaya hai.', 'success');
    }

    // Header mein number dikhane ke liye
    function updateHeldBadge() {
        let held = JSON.parse(localStorage.getItem('held_orders')) || [];
        $('#held-count').text(held.length);
    }

    // Modal ke andar list dikhane ke liye
    function showHeldOrders() {
        let held = JSON.parse(localStorage.getItem('held_orders')) || [];
        let listUi = $('#held-list-ui');
        listUi.empty();

        if (held.length === 0) {
            listUi.append('<tr><td colspan="4" class="text-center py-3">Koi held order nahi hai.</td></tr>');
        } else {
            held.forEach(o => {
                listUi.append(`
                    <tr>
                        <td><small class="fw-bold">${o.time}</small></td>
                        <td><small>${o.items.length} Items</small></td>
                        <td class="fw-800 text-primary">${o.total}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-primary rounded-pill px-3" onclick="restoreOrder(${o.id})">
                                <i class="fa fa-undo"></i> Restore
                            </button>
                            <button class="btn btn-sm btn-light rounded-circle text-danger ms-2" onclick="deleteHeld(${o.id})">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
        }
        // Bootstrap modal open karein
        let myModal = new bootstrap.Modal(document.getElementById('heldModal'));
        myModal.show();
    }

    // Held order ko wapas cart mein lane ke liye
    function restoreOrder(id) {
        // Check karein agar cart pehle se bhari hui hai
        if (cart.length > 0) {
            Swal.fire({
                title: 'Cart Not Empty!',
                text: "Pehle maujooda order khatam karein ya reset karein.",
                icon: 'warning'
            });
            return;
        }

        let held = JSON.parse(localStorage.getItem('held_orders')) || [];
        let order = held.find(o => o.id === id);

        if (order) {
            cart = [...order.items]; // Items wapas cart mein dalin
            renderCart(); // Cart UI update karein
            
            // Restore karne ke baad list se delete kardein
            deleteHeld(id, false); 
            
            // Modal band karein
            let modalElement = document.getElementById('heldModal');
            let modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (modalInstance) modalInstance.hide();
            
            Swal.fire('Restored!', 'Order wapas cart mein aa gaya.', 'success');
        }
    }

    // Held order list se delete karne ke liye
    function deleteHeld(id, refresh = true) {
        let held = JSON.parse(localStorage.getItem('held_orders')) || [];
        held = held.filter(o => o.id !== id); // Uss ID ko nikal dein
        localStorage.setItem('held_orders', JSON.stringify(held));
        
        updateHeldBadge();
        if (refresh) showHeldOrders(); // Agar modal khula hai to list refresh karein
    }
    // --- 6. Final Submission ---
   // --- 6. Final Submission & Printing Logic ---

  // --- 6. Final Submission & Printing Logic (Optimized) ---
 $('#pos-submit-form').on('submit', function(e) {
    e.preventDefault(); 

    if (cart.length === 0) {
        Swal.fire('Empty Cart', 'Please add some items first!', 'warning');
        return false;
    }

    let form = $(this);
    let submitBtn = form.find('button[type="submit"]');
    
    submitBtn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Processing...');

    // Form data ke saath cart array ko attach karna zaroori hai
    let formData = form.serializeArray();
    cart.forEach((item, index) => {
        formData.push({ name: `cart[${index}][product_id]`, value: item.id });
        formData.push({ name: `cart[${index}][name]`, value: item.name });
        formData.push({ name: `cart[${index}][qty]`, value: item.qty });
        formData.push({ name: `cart[${index}][price]`, value: item.price });
    });

    $.ajax({
        url: form.attr('action'),
        method: 'POST',
        data: formData, // Ab isme cart aur form fields dono hain
        success: function(res) {
            if (res.success) {
                // 1. Receipt fill karein
                fillThermalReceipt(res.order_data);

                // 2. Print via isolated iframe (single page receipt)
                setTimeout(function() {
                    if (typeof printThermalReceipt === 'function') {
                        printThermalReceipt('#thermal-receipt');
                    } else {
                        $('#thermal-receipt').show();
                        window.print();
                        $('#thermal-receipt').hide();
                    }

                    // 4. Print ke baad success message aur cleanup
                    Swal.fire({
                        title: 'Order Placed!',
                        text: 'Receipt generated successfully.',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        // Cart clear karein aur thermal div hide karein
                        if(typeof clearCart === 'function') clearCart();
                        $('#thermal-receipt').hide();
                        location.reload(); 
                    });
                }, 700); 

            } else {
                Swal.fire('Error', res.error || 'Something went wrong', 'error');
                submitBtn.prop('disabled', false).text('Pay & Print');
            }
        },
        error: function(xhr) {
            let msg = "Server Error!";
            if(xhr.responseJSON && xhr.responseJSON.error) msg = xhr.responseJSON.error;
            Swal.fire('Error', msg, 'error');
            submitBtn.prop('disabled', false).text('Pay & Print');
        }
    });
});
function fillThermalReceipt(data) {
    if (!data) return;

    // Header updates
    $('#rec-restaurant-name').text(data.restaurant_name || 'TEAMURAAN_POS');
    $('#rec-branch-name').text(data.branch_name || 'Main Branch');
    $('#rec-address').text(data.address || '');
    $('#rec-phone').text('Phone: ' + (data.phone || 'N/A'));
    $('#rec-order-id').text('#' + data.order_id);
    $('#rec-date').text(data.order_date || '');
// Add this line inside fillThermalReceipt
$('#rec-order-type').text(data.order_type || 'Takeaway');
    // Items list logic
    let itemsHtml = '';
    let items = data.items || [];
    
    items.forEach(item => {
        // Aapke controller se jo fields aa rahi hain:
        let name = item.name || item.item_name_snapshot;
        let qty = item.qty || item.quantity;
        let price = item.price || item.price_snapshot;
        let total = (parseFloat(qty) * parseFloat(price)).toFixed(2);

        itemsHtml += `
            <tr>
                <td class="text-start">${name}</td>
                <td class="text-center">${qty}</td>
                <td class="text-end">RS ${total}</td>
            </tr>`;
    });

    $('#rec-items-list').html(itemsHtml);
    
    // Totals
    $('#rec-subtotal').text('RS ' + data.total_amount);
    $('#rec-final-total').text('RS ' + data.total_amount);
    
    // Delivery Details (Optional: Agar receipt par dikhana ho)
    if(data.delivery_name) {
        $('.receipt-footer').prepend(`
            <div class="text-start small mb-2 border-top pt-2">
                <b>Customer:</b> ${data.delivery_name}<br>
                <b>Phone:</b> ${data.delivery_phone}
                ${data.delivery_address ? '<br><b>Add:</b> ' + data.delivery_address : ''}
            </div>
        `);
    }
}
    </script>

@include('layouts.partials.thermal_print')

</body>

</html>