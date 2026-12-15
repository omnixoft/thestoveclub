@extends('layouts.app')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title">Order Management</h4>

                        <div class="d-flex align-items-center">
                            {{-- Branch Selector for Restaurant Owner --}}
                            @role('Restaurant')
                            <form action="" method="GET" class="me-3" id="branchFilterForm">
                                <select name="branch_id" class="form-control form-control-sm"
                                    onchange="document.getElementById('branchFilterForm').submit()">
                                    <option value="">All Branches</option>
                                    @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ $selectedBranch==$branch->id ? 'selected' : ''
                                        }}>
                                        {{ $branch->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </form>
                            @endrole

                            <div id="bulkOrderBar" class="alert alert-primary py-2 px-3 mb-3 d-none align-items-center flex-wrap gap-2">
                                <span class="fw-bold me-2"><span id="selectedOrderCount">0</span> selected</span>
                                <button type="button" class="btn btn-sm btn-success bulk-status-btn" data-status="accepted">Accept</button>
                                <button type="button" class="btn btn-sm btn-info bulk-status-btn" data-status="preparing">Preparing</button>
                                <button type="button" class="btn btn-sm btn-secondary bulk-status-btn" data-status="ready">Ready</button>
                                <button type="button" class="btn btn-sm btn-primary bulk-status-btn" data-status="delivered">Delivered</button>
                                <button type="button" class="btn btn-sm btn-danger bulk-status-btn" data-status="cancelled">Cancel</button>
                                <button type="button" class="btn btn-sm btn-dark" id="bulkPrintBtn"><i class="fa fa-print"></i> Print Receipts</button>
                                <button type="button" class="btn btn-sm btn-light border" id="clearOrderSelection">Clear</button>
                            </div>
                          
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="custom-tab-1">
                            <ul class="nav nav-tabs mb-4">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#delivery_tab">
                                        <i class="fa fa-truck me-2"></i>Delivery <span class="badge badge-primary">{{
                                            $deliveryOrders->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#dinein_tab">
                                        <i class="fa fa-utensils me-2"></i>Dine-in <span class="badge badge-warning">{{
                                            $dineInOrders->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#takeaway_tab">
                                        <i class="fa fa-shopping-bag me-2"></i>Pickup/Takeaway <span
                                            class="badge badge-info">{{ $takeawayOrders->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#completed_tab">
                                        <i class="fa fa-check-double me-2 text-success"></i>Completed <span
                                            class="badge badge-success">{{ $completedOrders->count() }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#cancelled_tab">
                                        <i class="fa fa-times-circle me-2 text-danger"></i>Cancelled <span
                                            class="badge badge-danger">{{ $cancelledOrders->count() }}</span>
                                    </a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="delivery_tab">
                                    @include('restourent.order.partials.order_table', ['orders' => $deliveryOrders])
                                </div>
                                <div class="tab-pane fade" id="dinein_tab">
                                    @include('restourent.order.partials.order_table', ['orders' => $dineInOrders])
                                </div>
                                <div class="tab-pane fade" id="takeaway_tab">
                                    @include('restourent.order.partials.order_table', ['orders' => $takeawayOrders])
                                </div>
                                <div class="tab-pane fade" id="completed_tab">
                                    {{-- Completed orders ke liye partial use karein --}}
                                    @include('restourent.order.partials.order_table', ['orders' => $completedOrders])
                                </div>
                                <div class="tab-pane fade" id="cancelled_tab">
                                    @include('restourent.order.partials.order_table', ['orders' => $cancelledOrders])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="assignRiderModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">🚚 Assign Rider for Order #<span id="display_order_id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="assignRiderForm">
                @csrf
                <input type="hidden" name="order_id" id="assign_order_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="mb-2">Select Available Rider *</label>
                        <select name="rider_id" id="rider_id" class="form-control" required>
                            <option value="">-- Choose Rider --</option>
                            @foreach($riders as $rider)
                            <option value="{{ $rider->user_id }}">{{ $rider->user?->name ?? 'Rider' }} ({{ $rider->phone }})
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Dispatch Order</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Rider Assign Modal -->
<div class="modal fade" id="riderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5>Assign Rider</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="order_id">

                <div class="mb-3">
                    <label>Rider Name</label>
                    <input type="text" id="rider_name" class="form-control" placeholder="Enter rider name">
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" id="saveRider">Assign & Dispatch</button>
            </div>
        </div>
    </div>
</div>
<div id="thermal-receipt">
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
            <div class="d-flex-between">
                <span>Order ID: <strong id="rec-order-id">#0000</strong></span>
                <span>Type: <strong id="rec-order-type">N/A</strong></span>
            </div>
            <div class="d-flex-between">
                <span>Date & Time: <strong id="rec-date">--</strong></span>
            </div>
        </div>

        <div class="divider"></div>

        <table class="receipt-table">
            <thead>
                <tr>
                    <th style="text-align: left;">ITEM</th>
                    <th style="text-align: center;">QTY</th>
                    <th style="text-align: right;">TOTAL</th>
                </tr>
            </thead>
            <tbody id="rec-items-list">
                </tbody>
        </table>

        <div class="divider"></div>

        <div class="receipt-totals">
            <div class="d-flex-between">
                <span>Subtotal:</span>
                <span id="rec-subtotal">RS 0.00</span>
            </div>
            <div class="d-flex-between">
                <span id="label-delivery-discount">Delivery Fee:</span>
                <span id="rec-delivery-fee">RS 0.00</span>
            </div>
            <div class="d-flex-between grand-total">
                <span>GRAND TOTAL:</span>
                <span id="rec-final-total">RS 0.00</span>
            </div>
        </div>

        <div class="receipt-footer text-center">
            <p class="thanks">THANK YOU FOR YOUR VISIT!</p>
            <p class="software-tag">Powered by TEAMURRAN_POS</p>
        </div>
    </div>
</div>

<style>
    /* Screen View: Default Hidden */
    #thermal-receipt {
        display: none;
    }

    /* Helper Class */
    .d-flex-between {
        display: flex;
        justify-content: space-between;
    }

    /* Receipt screen preview styles */
    .text-center { text-align: center; }
    .receipt-brand { font-size: 18px; font-weight: 800; margin: 0; text-transform: uppercase; }
    .receipt-branch { font-size: 13px; margin: 2px 0; }
    .receipt-info p { font-size: 11px; margin: 0; }
    .divider { border-top: 1px dashed #000; margin: 5px 0; width: 100%; }
    .order-meta { font-size: 11px; margin-bottom: 5px; }
    .receipt-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .receipt-table th { border-bottom: 1px solid #000; padding: 3px 0; }
    .receipt-table td { padding: 4px 0; vertical-align: top; border-bottom: 1px dotted #eee; }
    .receipt-totals { font-size: 13px; margin-top: 5px; }
    .grand-total { font-weight: 800; font-size: 15px; border-top: 1px double #000; margin-top: 3px; padding-top: 3px; }
    .thanks { font-weight: bold; margin-top: 10px; font-size: 13px; }
    .software-tag { font-size: 9px; margin-top: 5px; opacity: 0.7; }
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">
{{-- Main file ke end mein sirf aik baar --}}
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">📦 Order Details #<span id="detail_order_id"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="order_detail_content"></div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-danger light" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>

$(document).ready(function() {
    // Is selector ko ensure karein ke ye 'body' ya 'document' par delegated ho
    $(document).on('click', '.view-order-details', function(e) {
        e.preventDefault(); // Default behavior rokein
        e.stopPropagation(); // Row click se conflict na ho
        
        let orderId = $(this).data('id'); 
        
        // Modal logic
        $('#detail_order_id').text(orderId);
        $('#orderDetailModal').modal('show');
        $('#order_detail_content').html('<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>');

        $.ajax({
            url: "{{ url('orders') }}/" + orderId + "/details", 
            method: 'GET',
            success: function(res) {
                if(res.success) {
                    renderOrderDetails(res.order_data); 
                }
            },
            error: function() {
                $('#order_detail_content').html('<div class="alert alert-danger">Error loading data.</div>');
            }
        });
    });
});

function renderOrderDetails(order) {
    if (!order) return;

    let itemsHtml = '';
    // Controller se order.items array aa raha hai
    (order.items || []).forEach(item => {
        let name = item.item_name_snapshot || 'Unknown Item';
        
        // Cleaning logic for variants and addons (same as print function)
        let variantText = item.variant ? item.variant.replace(/[\[\]"]/g, '').replace('-', '').trim() : '';
        let addonsText = item.addons ? item.addons.replace(/[\[\]"]/g, '').trim() : '';
        
        let price = parseFloat(item.price_snapshot) || 0;
        let qty = parseInt(item.quantity) || 0;
        let total = price * qty;

        itemsHtml += `
            <tr class="align-middle">
                <td>
                    <div class="fw-bold text-dark">${name}</div>
                    ${variantText && variantText !== '-' ? `<small class="text-danger d-block">Variant: ${variantText}</small>` : ''}
                    ${addonsText ? `<small class="text-info d-block">+ Addons: ${addonsText}</small>` : ''}
                </td>
                <td class="text-center">${qty}</td>
                <td>RS ${price.toLocaleString()}</td>
                <td class="text-end fw-bold">RS ${total.toLocaleString()}</td>
            </tr>`;
    });

    // Area aur City info build karein
    let areaInfo = order.area_name ? `${order.area_name} ${order.city_name ? '('+order.city_name+')' : ''}` : 'N/A';

    let html = `
        <div class="row mb-4">
            <div class="col-md-6 border-end">
                <h6 class="text-primary small text-uppercase fw-bold mb-2">Customer Details</h6>
                <div class=" p-3 rounded">
                    <p class="mb-1 text-dark fw-bold"><i class="fa fa-user me-2 text-muted"></i>${order.delivery_name || 'Walk-in Customer'}</p>
                    <p class="mb-1 small"><i class="fa fa-phone me-2 text-muted"></i>${order.delivery_phone || 'N/A'}</p>
                    <p class="mb-0 small text-muted"><i class="fa fa-home me-2 text-muted"></i>${order.delivery_address || ''}</p>
                </div>
            </div>
            <div class="col-md-6 text-md-end">
                <h6 class="text-primary small text-uppercase fw-bold mb-2">Order Info</h6>
                <div class="p-2">
                    <span class="badge badge-lg light badge-primary mb-2">${order.order_type.toUpperCase()}</span>
                    <p class="mb-1 small"><strong>Order ID:</strong> #${order.order_id}</p>
                    <p class="mb-1 small text-dark"><strong><i class="fa fa-clock me-1"></i>Order Date & Time:</strong> ${order.order_date || 'N/A'}</p>
                    <p class="mb-1 small text-muted"><strong>Restaurant:</strong> ${order.restaurant_name}</p>
                    <p class="mb-0 small text-muted"><strong>Branch:</strong> ${order.branch_name}</p>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-striped">
                <thead class="bg-primary-light">
                    <tr>
                        <th class="text-dark">Item Description</th>
                        <th class="text-center text-dark">Qty</th>
                        <th class="text-dark">Unit Price</th>
                        <th class="text-end text-dark">Total</th>
                    </tr>
                </thead>
                <tbody>${itemsHtml}</tbody>
                <tfoot class="border-top-2">
                    <tr>
                        <th colspan="3" class="text-end border-0 py-1">Subtotal:</th>
                        <td class="text-end border-0 py-1 text-dark">RS ${parseFloat(order.subtotal).toLocaleString()}</td>
                    </tr>
                    <tr>
                        <th colspan="3" class="text-end border-0 py-1 text-success">Delivery Fee:</th>
                        <td class="text-end border-0 py-1 text-success">RS ${parseFloat(order.delivery_fee || 0).toLocaleString()}</td>
                    </tr>
                    <tr class="table-primary border-top">
                        <th colspan="3" class="text-end border-0 py-2 text-primary uppercase"><strong>Grand Total:</strong></th>
                        <td class="text-end border-0 py-2 text-primary"><strong>RS ${parseFloat(order.total_amount).toLocaleString()}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>`;

    $('#order_detail_content').html(html);
}

$(document).on('click', '.print-receipt', function() {
    let orderId = $(this).data('id');
    let btn = $(this);
    let originalHtml = btn.html();
    
    btn.html('<i class="fa fa-spinner fa-spin"></i>').attr('disabled', true);

    $.ajax({
        url: "{{ url('orders') }}/" + orderId + "/print-data", 
        method: 'GET',
        success: function(res) {
            if(res.success) {
                fillThermalReceipt(res.order_data);
            } else {
                toastr.error(res.error || 'Data nahi mil saka');
            }
        },
        error: function() {
            toastr.error('Server error: Data fetch nahi ho saka');
        },
        complete: function() {
            btn.html(originalHtml).attr('disabled', false);
        }
    });
});

function fillThermalReceipt(data) {
    if (!data) return;

    try {
        // 1. Header Info
        $('#rec-restaurant-name').text(data.restaurant_name || 'THE STOVE CLUB');
        $('#rec-branch-name').text(data.branch_name || 'Main Branch');
        $('#rec-address').text(data.address || '');
        $('#rec-phone').text('Phone: ' + (data.phone || 'N/A'));
        
        // 2. Order Meta
        $('#rec-order-id').text('#' + data.order_id);
        $('#rec-order-type').text(data.order_type ? data.order_type.toUpperCase() : 'DELIVERY');
        $('#rec-date').text(data.order_date || '');

        // 3. Items Table
        let itemsHtml = '';
        (data.items || []).forEach(item => {
            let name = item.item_name_snapshot || 'Item';
            let qty = item.quantity || 1;
            let price = parseFloat(item.price_snapshot) || 0;
            let total = (qty * price).toFixed(2);

            let variantText = item.variant ? item.variant.replace(/[\[\]"]/g, '').replace('-', '').trim() : '';
            let addonsText = item.addons ? item.addons.replace(/[\[\]"]/g, '').trim() : '';

            itemsHtml += `
                <tr>
                    <td>
                        <span style="font-weight: bold;">${name}</span>
                        ${variantText && variantText !== '-' ? `<br><small>• ${variantText}</small>` : ''}
                        ${addonsText ? `<br><small>+ ${addonsText}</small>` : ''}
                    </td>
                    <td style="text-align: center;">${qty}</td>
                    <td style="text-align: right;">${total}</td>
                </tr>`;
        });
        $('#rec-items-list').html(itemsHtml);

        // 4. Calculations Section
        $('#rec-subtotal').text('RS ' + (parseFloat(data.subtotal) || 0).toFixed(2));
        
        let deliveryFee = parseFloat(data.delivery_fee) || 0;
        $('#rec-delivery-fee').text('RS ' + deliveryFee.toFixed(2));
        
        // Agar delivery fee 0 hai aur discount aa raha hai toh label change kar sakte hain
        if (deliveryFee === 0 && data.discount) {
            $('#label-delivery-discount').text('Discount:');
            $('#rec-delivery-fee').text('RS ' + parseFloat(data.discount).toFixed(2));
        }

        $('#rec-final-total').text('RS ' + (parseFloat(data.total_amount) || 0).toFixed(2));

        // 5. Customer Details (Dynamic Injection)
        $('.thermal-customer-box').remove(); // Clear old one
        let areaInfo = data.area_name ? `${data.area_name} ${data.city_name ? '('+data.city_name+')' : ''}` : '';
        
        if (data.delivery_name || data.delivery_address) {
            let customerHtml = `
                <div class="thermal-customer-box" style="text-align: left; font-size: 11px; margin-top: 8px; border-top: 1px dashed #000; padding-top: 5px;">
                   <div><b>Customer Details</b> </div>
                    <div><b>Name:</b> ${data.delivery_name || 'Walk-in'}</div>
                    ${data.delivery_phone ? `<div><b>Phone : </b> ${data.delivery_phone}</div>` : ''}
                    ${areaInfo ? `<div><b>Area : </b> ${areaInfo}</div>` : ''}
                    ${data.delivery_address ? `<div><b>Address:</b> ${data.delivery_address}</div>` : ''}
                </div>`;
            $('.receipt-footer').before(customerHtml);
        }

        // 6. Trigger Printing (isolated iframe = single page only)
        setTimeout(function() {
            if (typeof printThermalReceipt === 'function') {
                printThermalReceipt('#thermal-receipt');
            } else {
                window.print();
            }
        }, 300);

    } catch (err) {
        console.error("Print Error:", err);
        toastr.error("Printing mein masla aaya hai.");
    }
}
$(document).on('click', '.status-update', function() {
    var orderId = $(this).data('id');
    var newStatus = $(this).data('status');
    var $row = $(this).closest('tr'); 

    $.ajax({
      // AJAX URL ko aise likhein:
url: "{{ url('/orders/update-status') }}/" + orderId,
        method: 'POST',
        data: { 
            _token: '{{ csrf_token() }}', 
            status: newStatus 
        },
        success: function(res) {
            if(res.success) {
                toastr.success(res.success);

                // IMPORTANT: Agar order complete ya cancel ho gaya, toh reload lazmi hai 
                // taake wo "Completed" ya "Cancelled" tab mein move ho jaye
                if (newStatus === 'cancelled' || newStatus === 'delivered' || newStatus === 'served') {
                    $row.fadeOut(500, function() { 
                        location.reload(); 
                    });
                } else {
                    // Normal Status Update (Accepted, Preparing, Ready)
                    // Badge update karein
                    $row.find('.order-status-badge')
                        .attr('class', 'badge order-status-badge ' + res.new_class)
                        .text(res.new_status);
                    
                    // Action buttons update karein
                    $('.action-container-' + orderId).html(res.html);
                    
                    // Payment status update karein agar controller se aa raha hai
                    var paymentBadge = $('.payment-status-badge-' + orderId);
                    if (res.payment_status === 'paid') {
                        paymentBadge.attr('class', 'badge badge-success').text('Paid');
                    }
                }
            }
        },
        error: function(err) {
            console.log(err);
            toastr.error('Status update failed!');
        }
    });
});
$(document).ready(function(){

    // Submit Order Form with AJAX
    $(document).on('submit','.orderForm',function(e){
        e.preventDefault();
        var formData = new FormData(this);
        var url = $(this).attr('action');
        var method = $(this).attr('method') || 'POST';
        $(this).find(':submit').attr('disabled',true);

        $.ajax({
            url:url,
            method:method,
            data:formData,
            processData:false,
            contentType:false,
            success:function(res){
                if(res.success){
                    location.reload();
                }
            }
        });
    });

    // Edit Button Click
    $(document).on('click','.edit-btn',function(){
        var tr = $(this).closest('tr');
        var id = tr.find('.order-id').text().trim();

        // AJAX call to get order data
        $.get('/orders/'+id+'/edit', function(res){
            $('#edit_id').val(res.id);
            $('select[name="restaurant_id"]').val(res.restaurant_id);
            $('select[name="customer_id"]').val(res.customer_id);
            $('select[name="order_type"]').val(res.order_type);
            $('select[name="payment_method"]').val(res.payment_method);
            $('textarea[name="note"]').val(res.note);
            $('#orderModal .modal-title').text('Edit Order');
            $('#orderModal').modal('show');
        });
    });

    // Create Button Click
    $('[data-bs-target="#orderModal"]').on('click',function(){
        $('#edit_id').val('');
        $('.orderForm')[0].reset();
        $('#orderModal .modal-title').text('Create Order');
    });

});

// modal open
// ================= CSRF SETUP =================
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    }
});

$(document).on('click', '.open-rider-modal', function () {

    let orderId = $(this).data('id');
    let riderName = $(this).data('rider'); // 🔥 ye naya hai

    $('#order_id').val(orderId);

    // agar rider already hai to fill karega, warna empty
    $('#rider_name').val(riderName ?? '');

    $('#riderModal').modal('show');
});

// ================= SAVE RIDER =================
$(document).on('click', '#saveRider', function () {

    let btn = $(this);
    let order_id = $('#order_id').val();
    let rider_name = $('#rider_name').val();

    // validation
    if (!rider_name) {
        alert('Rider name required ❗');
        return;
    }

    // disable button
    btn.prop('disabled', true).text('Assigning...');

    $.ajax({
        url: "{{ url('/assign-rider') }}",
        type: "POST",
        data: {
            order_id: order_id,
            rider_name: rider_name
        },

        success: function (res) {

            btn.prop('disabled', false).text('Assign & Dispatch');
            $('#riderModal').modal('hide');

            // 🔥 OPTION 1: PAGE RELOAD
            location.reload();

            // 🔥 OPTION 2 (ADVANCED): UI UPDATE WITHOUT RELOAD
            /*
            $('#row-' + order_id + ' .status-badge')
                .removeClass()
                .addClass('badge bg-warning')
                .text('Dispatched');

            $('#row-' + order_id + ' .rider-name')
                .text(rider_name);
            */
        },

        error: function (xhr) {

            btn.prop('disabled', false).text('Assign & Dispatch');

            if (xhr.status === 419) {
                alert('CSRF expired ❌ Refresh page');
            }
            else if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                let msg = '';
                $.each(errors, function (k, v) {
                    msg += v[0] + "\n";
                });
                alert(msg);
            }
            else {
                alert('Something went wrong ❌');
            }
        }
    });

});

// ================= BULK ORDER SELECTION =================
function getSelectedOrderIds() {
    return $('.order-row-check:checked').map(function () {
        return $(this).val();
    }).get();
}

function updateBulkOrderBar() {
    const ids = getSelectedOrderIds();
    $('#selectedOrderCount').text(ids.length);
    if (ids.length > 0) {
        $('#bulkOrderBar').removeClass('d-none').addClass('d-flex');
    } else {
        $('#bulkOrderBar').removeClass('d-flex').addClass('d-none');
    }
}

$(document).on('change', '.order-row-check', updateBulkOrderBar);

$(document).on('change', '.select-all-orders', function () {
    const table = $(this).closest('table');
    table.find('.order-row-check').prop('checked', $(this).is(':checked'));
    updateBulkOrderBar();
});

$('#clearOrderSelection').on('click', function () {
    $('.order-row-check, .select-all-orders').prop('checked', false);
    updateBulkOrderBar();
});

$(document).on('click', '.bulk-status-btn', function () {
    const ids = getSelectedOrderIds();
    const status = $(this).data('status');
    if (!ids.length) return;

    if (!confirm('Update ' + ids.length + ' order(s) to ' + status + '?')) return;

    $.post("{{ route('orders.bulkUpdateStatus') }}", {
        order_ids: ids,
        status: status
    }, function (res) {
        if (res.success) {
            toastr.success(res.message);
            location.reload();
        }
    }).fail(function () {
        toastr.error('Bulk update failed');
    });
});

$('#bulkPrintBtn').on('click', function () {
    const ids = getSelectedOrderIds();
    if (!ids.length) return;

    const btn = $(this);
    btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Printing...');

    let index = 0;
    function printNext() {
        if (index >= ids.length) {
            btn.prop('disabled', false).html('<i class="fa fa-print"></i> Print Receipts');
            toastr.success('All receipts sent to printer');
            return;
        }

        $.get("{{ url('orders') }}/" + ids[index] + "/print-data", function (res) {
            if (res.success) {
                fillThermalReceipt(res.order_data);
                if (typeof printThermalReceipt === 'function') {
                    printThermalReceipt('#thermal-receipt');
                } else {
                    window.print();
                }
            }
            index++;
            setTimeout(printNext, 2000);
        }).fail(function () {
            index++;
            setTimeout(printNext, 500);
        });
    }

    printNext();
});

</script>
@endsection