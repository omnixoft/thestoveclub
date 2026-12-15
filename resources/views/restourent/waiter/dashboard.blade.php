<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Waiter POS | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --dark-card: #1e293b;
            --bg-body: #f8fafc;
        }
        body { background-color: var(--bg-body); font-family: 'Inter', sans-serif; padding-bottom: 90px; }
        
        /* Dashboard Header */
        .pos-navbar { background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.1); }
        
        /* Table Cards */
        .table-card {
            border: none; border-radius: 24px; transition: 0.3s;
            background: #ffffff; cursor: pointer; box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        }
        .table-card:active { transform: scale(0.95); }
        
        .table-avatar {
            width: 65px; height: 65px; border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 12px; font-weight: 800; font-size: 1.4rem;
        }

        .status-available { background: #ecfdf5; color: #059669; }
        .status-booked { background: #fffbeb; color: #d97706; }
        .status-occupied { background: #fef2f2; color: #dc2626; }

        /* Order Modal Sidebar */
        .cat-sidebar { height: calc(100vh - 150px); overflow-y: auto; background: #fff; border-end: 1px solid #eee; }
        .product-grid { height: calc(100vh - 150px); overflow-y: auto; padding: 15px; background: #f1f5f9; }
        
        .nav-link-pos { text-align: center; color: #64748b; text-decoration: none; font-size: 0.75rem; }
        .nav-link-pos.active { color: var(--primary); }
        .nav-link-pos i { display: block; font-size: 1.3rem; margin-bottom: 4px; }

        .bottom-nav {
            position: fixed; bottom: 0; left: 0; right: 0;
            background: white; display: flex; justify-content: space-around;
            padding: 12px; border-top: 1px solid #e2e8f0; z-index: 1030;
        }
    </style>
</head>
<body>

    <nav class="navbar pos-navbar sticky-top py-2">
        <div class="container-fluid">
            <div class="d-flex align-items-center">
                <div class="bg-primary text-white p-2 rounded-3 me-2">
                    <i class="fas fa-utensils"></i>
                </div>
                <div>
                    <h6 class="text-white mb-0 fw-bold small text-uppercase">Waiter Console</h6>
                    <small class="text-secondary" style="font-size: 10px;">{{ auth()->user()->branch->name ?? 'Main Branch' }}</small>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-power-off"></i></button>
            </form>
        </div>
    </nav>

    <div class="container-fluid mt-3">
        <div class="row g-2 mb-4">
            @foreach(['available' => 'success', 'occupied' => 'danger', 'booked' => 'warning'] as $key => $color)
            <div class="col-4">
                <div class="card border-0 shadow-sm rounded-4 text-center p-2">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 0.6rem;">{{ $key }}</small>
                    <h5 class="mb-0 fw-bold text-{{ $color }}">{{ $stats[$key] }}</h5>
                </div>
            </div>
            @endforeach
        </div>

        <div class="row g-3">
            @foreach($tables as $table)
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card table-card h-100 p-3 text-center" onclick="handleTableAction({{ $table->id }}, '{{ $table->status }}', '{{ $table->table_name }}')">
                    <div class="table-avatar status-{{ $table->status }} shadow-sm">
                        {{ $table->table_name }}
                    </div>
                    <small class="fw-bold text-uppercase text-secondary" style="font-size: 10px; letter-spacing: 1px;">{{ $table->status }}</small>
                    @if($table->customer_name)
                        <div class="mt-1 small fw-bold text-truncate">{{ $table->customer_name }}</div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bottom-nav">
        <a href="#" class="nav-link-pos active"><i class="fas fa-th-large"></i>Tables</a>
      <a href="javascript:void(0)" class="nav-link-pos" onclick="showMyOrders()"><i class="fas fa-list-check"></i>Orders</a>
      <a href="javascript:void(0)" class="nav-link-pos" onclick="showProfile()">
    <i class="fas fa-user-circle"></i>Profile
</a>
    </div>

    <div class="modal fade" id="actionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 rounded-5 overflow-hidden">
                <div class="modal-body p-4 text-center">
                    <h5 class="fw-bold mb-4" id="m_title">Table Detail</h5>
                    <div class="d-grid gap-2" id="m_buttons"></div>
                    <button class="btn btn-link w-100 text-muted mt-3 text-decoration-none" data-bs-dismiss="modal">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-header">
                    <h5 class="fw-bold">Reserve Table</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="bookingForm">
                    @csrf
                    <input type="hidden" name="table_id" id="b_table_id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="small fw-bold mb-1">Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold mb-1">Phone Number</label>
                            <input type="text" name="customer_phone" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Confirm Booking</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="orderModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content border-0">
                <div class="modal-header bg-dark text-white p-3">
                    <h5 class="mb-0">Table: <span id="o_table_name"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="row g-0">
                       <div class="col-3 col-md-2 cat-sidebar bg-white border-end shadow-sm">
    <div class="list-group list-group-flush" id="cat_list">
        <button class="list-group-item list-group-item-action active fw-bold py-3 border-0" onclick="loadProducts('all', this)">
            <i class="fas fa-th-large me-2"></i> ALL ITEMS
        </button>

        @if(isset($categories) && $categories->count() > 0)
            @foreach($categories as $cat)
                <button class="list-group-item list-group-item-action py-3 border-0 fw-semibold text-muted" 
                        onclick="loadProducts({{ $cat->id }}, this)">
                    <i class="fas fa-utensils me-2 opacity-50"></i> {{ strtoupper($cat->name) }}
                </button>
            @endforeach
        @else
            <div class="p-3 text-center small text-danger">No Categories Found!</div>
        @endif
    </div>
</div>

<div class="col-9 col-md-10 product-grid bg-light p-3">
    <div class="input-group mb-3 shadow-sm rounded-pill overflow-hidden bg-white">
        <span class="input-group-text border-0 bg-white"><i class="fas fa-search text-muted"></i></span>
    <input type="text" class="form-control border-0" id="itemSearch" placeholder="Search dish name..." onkeyup="searchDish()">
    </div>

    <div class="row g-3" id="product_container">
        <div class="col-12 text-center mt-5">
            <img src="https://cdn-icons-png.flaticon.com/512/5086/5086134.png" width="100" class="opacity-25 mb-3">
            <h6 class="text-muted">Select a category to view items</h6>
        </div>
    </div>
</div>
                        <div class="col-9 col-md-10 product-grid">
                            <div class="row g-3" id="product_container"></div>
                        </div>
                    </div>
                </div>
        <div class="modal-footer bg-white shadow-lg justify-content-between p-3">
    <h5 class="mb-0 fw-bold text-primary">Total: Rs. <span id="cart_total">0</span></h5>
    <div class="d-flex gap-2">
        <button class="btn btn-danger fw-bold shadow-sm" onclick="completeAndRelease()">
            <i class="fas fa-check-double me-1"></i> PAID & RELEASE
        </button>
        <button class="btn btn-outline-success fw-bold" onclick="printBill()">PRINT BILL</button>
        <button class="btn btn-primary px-4 fw-bold" onclick="placeOrder()">UPDATE ORDER</button>
    </div>
</div>
            </div>
        </div>
    </div>
<div class="modal fade" id="waiterOrdersModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header bg-primary text-white">
                <h5 class="fw-bold mb-0"><i class="fas fa-clipboard-list me-2"></i> My Active Orders</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-light" id="waiter_orders_list">
                </div>
        </div>
    </div>
</div>
<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 rounded-5 overflow-hidden shadow-lg">
            <div class="modal-header bg-dark flex-column py-4 border-0">
                <div class="position-relative mb-3">
                    <img id="p_avatar" src="" class="rounded-circle border border-3 border-primary p-1 bg-white" width="90" height="90">
                    <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle p-2" title="Online"></span>
                </div>
                <h5 class="text-white fw-bold mb-0" id="p_name">...</h5>
                <small class="text-primary fw-bold text-uppercase" style="font-size: 10px; letter-spacing: 1px;">Verified Waiter</small>
            </div>

            <div class="modal-body p-4 bg-white">
                <div class="mb-3">
                    <label class="text-muted small d-block mb-1"><i class="fas fa-envelope me-2"></i>Email Address</label>
                    <p class="fw-bold text-dark mb-0 border-bottom pb-2" id="p_email">...</p>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block mb-1"><i class="fas fa-store me-2"></i>Assigned Branch</label>
                    <p class="fw-bold text-dark mb-0 border-bottom pb-2" id="p_branch">...</p>
                </div>
                <div class="mb-3">
                    <label class="text-muted small d-block mb-1"><i class="fas fa-calendar-check me-2"></i>Member Since</label>
                    <p class="fw-bold text-dark mb-0 border-bottom pb-2" id="p_joined">...</p>
                </div>

                <div class="bg-light rounded-4 p-3 text-center mt-4">
                    <h3 class="fw-bold text-primary mb-0" id="p_orders_count">0</h3>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: 9px;">Today's Orders</small>
                </div>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 rounded-pill fw-bold">
                        <i class="fas fa-power-off me-2"></i> LOGOUT
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>


<style>
    .product-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #eee !important;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    border-color: var(--primary) !important;
}

.product-img-wrapper img {
    transition: transform 0.3s ease;
}

.product-card:hover .product-img-wrapper img {
    transform: scale(1.1);
}
</style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedTableId = null;
        let cart = [];

      function handleTableAction(id, status, name) {
    selectedTableId = id;
    const m = new bootstrap.Modal(document.getElementById('actionModal'));
    const btnArea = document.getElementById('m_buttons');
    document.getElementById('m_title').innerText = "Table " + name;

    let html = '';
    if(status === 'available') {
        html = `
            <button class="btn btn-primary py-3 rounded-4 fw-bold" onclick="openOrderPanel(${id}, '${name}', 'available')">NEW ORDER</button>
            <button class="btn btn-outline-primary py-3 rounded-4 fw-bold" onclick="openBooking(${id}, '${name}')">BOOK TABLE</button>
        `;
    } else if(status === 'booked') {
        html = `
            <button class="btn btn-success py-3 rounded-4 fw-bold text-white" onclick="openOrderPanel(${id}, '${name}', 'booked')">START SERVING</button>
            <button class="btn btn-light py-3 rounded-4 fw-bold text-danger" onclick="releaseTable(${id})">CANCEL BOOKING</button>
        `;
    } else {
        // Occupied Status: এখানে ক্লিক করলে পুরনো ডাটা ফেচ হবে
        html = `<button class="btn btn-danger py-3 rounded-4 fw-bold" onclick="openOrderPanel(${id}, '${name}', 'occupied')">ADD ITEMS / BILL</button>`;
    }
    btnArea.innerHTML = html;
    m.show();
}
function openOrderPanel(id, name, status) {
    let actionModal = bootstrap.Modal.getInstance(document.getElementById('actionModal'));
    if(actionModal) actionModal.hide();

    document.getElementById('o_table_name').innerText = name;
    selectedTableId = id;
    cart = [];
    document.getElementById('cart_total').innerText = '0';

    if(status === 'occupied') {
        // Purana order fetch karna
        fetch(`/waiter/table/${id}/active-order`)
            .then(res => res.json())
            .then(data => {
                if(data.items && data.items.length > 0) {
                    cart = data.items;
                    updateTotal();
                }
            })
            .catch(err => console.error("Error loading active order:", err));
    }

    new bootstrap.Modal(document.getElementById('orderModal')).show();
    loadProducts('all');
}
        function openBooking(id, name) {
            bootstrap.Modal.getInstance(document.getElementById('actionModal')).hide();
            document.getElementById('b_table_id').value = id;
            new bootstrap.Modal(document.getElementById('bookingModal')).show();
        }

        function releaseTable(id) {
            if(!confirm("Make this table available?")) return;
            fetch("{{ route('waiter.tables.release') }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                body: JSON.stringify({ table_id: id })
            }).then(() => location.reload());
        }

       
function loadProducts(catId, btn = null) {
    if(btn) {
        document.querySelectorAll('#cat_list .list-group-item').forEach(i => i.classList.remove('active', 'fw-bold'));
        btn.classList.add('active', 'fw-bold');
    }

    const container = document.getElementById('product_container');
    container.innerHTML = `<div class="col-12 text-center mt-5"><div class="spinner-border text-primary"></div></div>`;

    fetch(`/waiter/products/${catId}`)
        .then(res => res.json())
        .then(data => {
            container.innerHTML = '';
            data.forEach(p => {
                // Sahi path yahan set kiya gaya hai
                let imagePath = p.image 
                    ? `/restaurant_images/product/${p.image}` 
                    : 'https://cdn-icons-png.flaticon.com/512/706/706164.png';
                
                container.innerHTML += `
                    <div class="col-6 col-md-3 col-lg-2 dish-item" data-name="${p.name.toLowerCase()}">
                        <div class="card border-0 shadow-sm rounded-4 h-100 product-card overflow-hidden" 
                             style="cursor:pointer;" onclick="addToCart(${p.id}, '${p.name}', ${p.price})">
                            
                            <div class="product-img-wrapper" style="height: 110px; background: #fff; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <img src="${imagePath}" class="img-fluid" alt="${p.name}" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/706/706164.png'">
                            </div>

                            <div class="card-body p-2 text-center">
                                <h6 class="fw-bold text-dark mb-1 small text-truncate" title="${p.name}">${p.name}</h6>
                                <p class="text-primary fw-bold mb-0 small">Rs. ${p.price}</p>
                            </div>
                        </div>
                    </div>`;
            });
        })
        .catch(err => {
            console.error("Error:", err);
            container.innerHTML = '<div class="alert alert-danger">Error loading products.</div>';
        });
}
function searchDish() {
    // Input field se value uthao aur lowercase karo
    let input = document.getElementById('itemSearch').value.toLowerCase();
    
    // Saare product cards (dish-item) ko select karo
    let items = document.querySelectorAll('.dish-item');
    
    let foundCount = 0;

    items.forEach(item => {
        // Har card ke 'data-name' attribute se match check karo
        let productName = item.getAttribute('data-name');
        
        if (productName.includes(input)) {
            item.style.display = "block"; // Match mile toh dikhao
            foundCount++;
        } else {
            item.style.display = "none";  // Match na mile toh chhupa do
        }
    });

    // Agar koi result na mile toh user ko batane ke liye (Optional)
    const container = document.getElementById('product_container');
    const noResultMsg = document.getElementById('no-result-msg');
    
    if (foundCount === 0) {
        if (!noResultMsg) {
            container.insertAdjacentHTML('beforeend', `<div id="no-result-msg" class="col-12 text-center mt-4 text-muted">No items matching "${input}"</div>`);
        }
    } else {
        if (noResultMsg) noResultMsg.remove();
    }
}
     function addToCart(id, name, price) {
    let item = cart.find(i => i.id === id);
    if(item) {
        item.qty++;
    } else {
        cart.push({id, name, price, qty: 1});
    }
    
    // Visual feedback (Button color change briefly)
    updateTotal();
    
    // Optional: Add a small toast or vibration
    if(navigator.vibrate) navigator.vibrate(50); 
}

        function updateTotal() {
            let total = cart.reduce((s, i) => s + (i.price * i.qty), 0);
            document.getElementById('cart_total').innerText = total;
        }

        document.getElementById('bookingForm').onsubmit = function(e) {
            e.preventDefault();
            fetch("{{ route('waiter.tables.book') }}", {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: new FormData(this)
            }).then(res => res.json()).then(data => {
                if(data.status === 'success') location.reload(); else alert(data.message);
            });
        };

        function placeOrder() {
    if (cart.length === 0) {
        alert("Please add at least one item to the cart.");
        return;
    }

    // Button loading state
    const orderBtn = document.querySelector('button[onclick="placeOrder()"]');
    const originalText = orderBtn.innerText;
    orderBtn.disabled = true;
    orderBtn.innerHTML = `<span class="spinner-border spinner-border-sm"></span> Processing...`;

    const payload = {
        table_id: selectedTableId,
        items: cart,
        _token: '{{ csrf_token() }}'
    };

    fetch("{{ route('waiter.order.place') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            // Success Animation or Alert
            alert(data.message);
            cart = []; // Clear Cart
            location.reload(); // Refresh to update table colors
        } else {
            alert(data.message);
            orderBtn.disabled = false;
            orderBtn.innerText = originalText;
        }
    })
    .catch(err => {
        console.error("Order Error:", err);
        alert("Something went wrong. Check console.");
        orderBtn.disabled = false;
        orderBtn.innerText = originalText;
    });
}

function printBill() {
    if (cart.length === 0) {
        alert("Cart is empty!");
        return;
    }
    
    // Aap yahan ek thermal printer ka view open kar sakte hain ya receipt route call kar sakte hain
    // Filhal hum sirf alert de rahe hain
    window.print(); // Browser print option
}
function showMyOrders() {
    const container = document.getElementById('waiter_orders_list');
    
    // 1. Loading State
    container.innerHTML = `
        <div class="text-center p-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Fetching your orders...</p>
        </div>`;
    
    // Modal open karein
    const ordersModal = new bootstrap.Modal(document.getElementById('waiterOrdersModal'));
    ordersModal.show();

    fetch("{{ route('waiter.my_orders') }}")
        .then(res => res.json())
        .then(orders => {
            if(orders.length === 0) {
                container.innerHTML = `
                    <div class="text-center p-5">
                        <i class="fas fa-receipt fa-3x text-light mb-3"></i>
                        <p class="text-muted">No active orders for you right now.</p>
                    </div>`;
                return;
            }

            let html = '<div class="accordion accordion-flush" id="orderAccordion">';
            
            orders.forEach((order, index) => {
                // 2. Status Configuration based on your Schema
                const statusMap = {
                    'pending':   { class: 'bg-secondary-subtle text-secondary', icon: 'fa-clock', label: 'Pending' },
                    'accepted':  { class: 'bg-primary-subtle text-primary', icon: 'fa-check', label: 'Accepted' },
                    'preparing': { class: 'bg-info-subtle text-info', icon: 'fa-fire', label: 'Preparing' },
                    'ready':     { class: 'bg-warning-subtle text-warning', icon: 'fa-bell', label: 'Ready' },
                    'served':    { class: 'bg-success-subtle text-success', icon: 'fa-utensils', label: 'Served' },
                    'delivered': { class: 'bg-success text-white', icon: 'fa-check-double', label: 'Completed' },
                    'cancelled': { class: 'bg-danger-subtle text-danger', icon: 'fa-times', label: 'Cancelled' }
                };

                const st = statusMap[order.order_status] || { class: 'bg-light', icon: 'fa-info', label: order.order_status };

                // 3. Action Button Logic
             // 3. Action Button Logic (showMyOrders function ke andar)
let actionButton = '';

if (order.order_status === 'ready') {
    actionButton = `
        <div class="mt-3">
            <button class="btn btn-success w-100 py-3 rounded-4 fw-bold shadow-sm" 
                onclick="markAsServedAndPaid(${order.id})">
                <i class="fas fa-utensils me-2"></i> SERVE & COLLECT PAYMENT
            </button>
        </div>`;
} 
else if (['pending', 'accepted', 'preparing'].includes(order.order_status)) {
    // Naya order yahan aayega, Served button nahi dikhega
    actionButton = `
        <div class="alert alert-warning py-2 mt-3 mb-0 small text-center rounded-pill fw-bold border-0">
            <i class="fas fa-spinner fa-spin me-2"></i> KITCHEN PROCESSING...
        </div>`;
} 
else if (order.order_status === 'served') {
    actionButton = `
        <div class="alert alert-success py-2 mt-3 mb-0 small text-center rounded-pill fw-bold border-0">
            <i class="fas fa-check-circle me-1"></i> ORDER COMPLETED
        </div>`;
}

                // 4. Building Accordion Item
                html += `
                <div class="accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed p-3" type="button" data-bs-toggle="collapse" data-bs-target="#orderItem${order.id}">
                            <div class="w-100 me-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark h6 mb-0">Table ${order.table ? order.table.table_name : 'N/A'}</span>
                                    <span class="badge rounded-pill border ${st.class}" style="font-size: 0.65rem;">
                                        <i class="fas ${st.icon} me-1"></i> ${st.label.toUpperCase()}
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center small">
                                    <span class="text-muted">#${order.unique_order_id}</span>
                                    <span class="fw-bold text-primary">Rs. ${parseFloat(order.total_amount).toFixed(0)}</span>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="orderItem${order.id}" class="accordion-collapse collapse" data-bs-parent="#orderAccordion">
                        <div class="accordion-body bg-white border-top">
                            <div class="text-uppercase text-muted mb-2 fw-bold" style="font-size: 0.6rem; letter-spacing: 1px;">Order Details</div>
                            
                            ${order.items.map(item => `
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="small">
                                        <span class="fw-bold text-dark">${item.quantity}x</span> ${item.item_name_snapshot}
                                    </div>
                                    <div class="small text-muted">Rs. ${parseFloat(item.total_price).toFixed(0)}</div>
                                </div>
                            `).join('')}

                            <hr class="my-2 opacity-25">
                            <div class="d-flex justify-content-between mb-1">
                                <small class="text-muted">Payment Status:</small>
                                <small class="fw-bold ${order.payment_status === 'paid' ? 'text-success' : 'text-danger'}">
                                    ${order.payment_status.toUpperCase()}
                                </small>
                            </div>

                            ${actionButton}
                        </div>
                    </div>
                </div>`;
            });

            html += '</div>';
            container.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            container.innerHTML = '<div class="alert alert-danger mx-3">Error loading orders. Please try again.</div>';
        });
}

// Helper Function for Serve & Paid Action
function markAsServedAndPaid(orderId) {
    if(!confirm("Confirm that payment is received and order is served?")) return;

    fetch("{{ route('waiter.order.complete') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ order_id: orderId })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            // Success sound ya animation add kar sakte hain
            showMyOrders(); // UI refresh
        } else {
            alert(data.message);
        }
    });
}

function showProfile() {
    // Show a small loader or just fetch
    fetch("{{ route('waiter.profile.data') }}")
        .then(res => res.json())
        .then(data => {
            document.getElementById('p_name').innerText = data.name;
            document.getElementById('p_email').innerText = data.email;
            document.getElementById('p_branch').innerText = data.branch;
            document.getElementById('p_joined').innerText = data.joined;
            document.getElementById('p_orders_count').innerText = data.orders;
            
            // Avatar generator (UI Avatars)
            document.getElementById('p_avatar').src = `https://ui-avatars.com/api/?name=${data.name}&background=4361ee&color=fff&size=128`;

            // Open Modal
            new bootstrap.Modal(document.getElementById('profileModal')).show();
        })
        .catch(err => alert("Profile load karne mein masla hua!"));
}
// function openOrderPanel(id, name, status) {
//     bootstrap.Modal.getInstance(document.getElementById('actionModal')).hide();
//     document.getElementById('o_table_name').innerText = name;
//     selectedTableId = id;
    
//     cart = []; // Reset cart pehle
//     document.getElementById('cart_total').innerText = '0';

//     // Agar table occupied hai toh purane items load karo
//     if(status === 'occupied') {
//         fetch(`/waiter/table/${id}/active-order`)
//             .then(res => res.json())
//             .then(data => {
//                 if(data.items) {
//                     cart = data.items; // Purane items cart mein bhar do
//                     updateTotal();
//                 }
//             });
//     }

//     new bootstrap.Modal(document.getElementById('orderModal')).show();
//     loadProducts('all');
// }

function releaseTable(id) {
    if(!confirm("Are you sure? This will make the table available for new customers.")) return;

    fetch("{{ route('waiter.tables.release') }}", {
        method: 'POST',
        headers: { 
            'X-CSRF-TOKEN': '{{ csrf_token() }}', 
            'Content-Type': 'application/json' 
        },
        body: JSON.stringify({ table_id: id })
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') {
            location.reload(); // Table ka rang green ho jayega
        } else {
            alert("Error: " + data.message);
        }
    });
}
    </script>
</body>
</html>