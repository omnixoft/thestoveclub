<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rider Dashboard | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: #ffffff; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .order-card { border-radius: 15px; border: none; transition: 0.3s; margin-bottom: 20px; overflow: hidden; }
        .order-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .status-badge { border-radius: 8px; padding: 5px 12px; font-weight: 600; font-size: 0.8rem; }
        .btn-action { border-radius: 10px; padding: 12px; font-weight: bold; }
        .stats-box { background: #fff; border-radius: 15px; padding: 15px; text-align: center; border-bottom: 4px solid #198754; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">
                <i class="fas fa-motorcycle me-2"></i> RIDER PANEL
            </a>
            <div class="d-flex align-items-center">
                <span class="me-3 d-none d-md-inline text-muted">Hi, {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                        <i class="fas fa-sign-out-alt me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row mb-4 g-3">
            <div class="col-6 col-md-4">
                <div class="stats-box shadow-sm">
                    <small class="text-muted d-block">Active Deliveries</small>
                    <h3 class="mb-0 fw-bold">{{ $orders->count() }}</h3>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="stats-box shadow-sm" style="border-color: #0d6efd;">
                    <small class="text-muted d-block">Completed Today</small>
                    <h3 class="mb-0 fw-bold">{{ $completedToday }}</h3>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-3"><i class="fas fa-list me-2"></i>Your Tasks</h5>

        <div class="row">
            @forelse($orders as $order)
                <div class="col-md-6 col-lg-4">
                    <div class="card order-card shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <span class="text-muted small">Order ID</span>
                                    <h5 class="fw-bold mb-0">#{{ $order->id }}</h5>
                                </div>
                                <span class="status-badge bg-primary-subtle text-primary">
                                    {{ strtoupper($order->payment_method ?? 'COD') }}
                                </span>
                            </div>

                            <div class="d-flex mb-3">
                                <i class="fas fa-store text-muted mt-1 me-3"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $order->branch->name ?? 'Main Branch' }}</h6>
                                    <a href="tel:{{ $order->branch->phone }}" class="small text-decoration-none">
                                        <i class="fas fa-phone-alt me-1"></i> {{ $order->branch->phone ?? 'Call Branch' }}
                                    </a>
                                </div>
                            </div>

                            <hr class="my-3 opacity-25">

                            <div class="mb-3">
                                <div class="d-flex align-items-start mb-2">
                                    <i class="fas fa-user-circle text-muted mt-1 me-3"></i>
                                    <div>
                                        <h6 class="mb-0 fw-bold">{{ $order->delivery_name }}</h6>
                                        <p class="mb-0 small text-muted">{{ $order->delivery_phone }}</p>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-map-marker-alt text-danger mt-1 me-3"></i>
                                    <p class="small text-dark mb-0">{{ $order->delivery_address }}</p>
                                </div>
                            </div>

                            <div class="bg-light p-3 rounded-3 mb-4 d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-muted">Collect Cash:</span>
                                <span class="h5 mb-0 fw-bold text-success">RS {{ number_format($order->total_amount, 2) }}</span>
                            </div>

                            <div class="row g-2">
                                <div class="col-12 mb-2">
                                    <a href="http://maps.google.com/?q={{ urlencode($order->delivery_address) }}" target="_blank" class="btn btn-outline-primary btn-action w-100">
                                        <i class="fas fa-directions me-2"></i> Open Map
                                    </a>
                                </div>
                                <div class="col-6">
                                    <button onclick="printProfessionalReceipt({{ json_encode($order->receipt_data) }})" class="btn btn-dark btn-action w-100">
                                        <i class="fas fa-print me-2"></i> Print
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-success btn-action w-100 deliver-btn" data-id="{{ $order->id }}">
                                        <i class="fas fa-check me-2"></i> Done
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open display-1 text-muted opacity-25 mb-3"></i>
                    <h4 class="text-muted">No orders to deliver right now!</h4>
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
 <script>
        // Professional Thermal Receipt Printing Function
        function printProfessionalReceipt(data) {
            let receiptWindow = window.open('', '_blank', 'width=450,height=700');
            
            let itemsHtml = '';
            data.items.forEach(item => {
                itemsHtml += `
                    <tr>
                        <td style="padding: 5px 0;">${item.name}<br><small>Qty: ${item.qty} x ${item.price}</small></td>
                        <td style="text-align:right; vertical-align:top; padding: 5px 0;">RS ${item.price * item.qty}</td>
                    </tr>`;
            });

            receiptWindow.document.write(`
                <html>
                    <head>
                        <style>
                            body { font-family: 'Courier New', Courier, monospace; width: 80mm; padding: 10px; font-size: 12px; }
                            .center { text-align: center; }
                            .divider { border-top: 1px dashed #000; margin: 10px 0; }
                            table { width: 100%; border-collapse: collapse; }
                            .total { font-size: 14px; font-weight: bold; }
                        </style>
                    </head>
                    <body onload="window.print(); window.close();">
                        <div class="center">
                            <h2 style="margin:0;">${data.restaurant_name}</h2>
                            <p style="margin:0;">${data.branch_name}</p>
                            <p style="margin:2px 0;">Branch: ${data.branch_phone}</p>
                            <div class="divider"></div>
                            <p><b>Order ID: #${data.order_id}</b></p>
                            <p>Date: ${data.date}</p>
                        </div>
                        <div class="divider"></div>
                        <div class="info">
                            <p style="margin:2px 0;"><b>Customer:</b> ${data.delivery_name}</p>
                            <p style="margin:2px 0;"><b>Phone:</b> ${data.delivery_phone}</p>
                            <p style="margin:2px 0;"><b>Address:</b> ${data.delivery_address}</p>
                        </div>
                        <div class="divider"></div>
                        <table>
                            <thead><tr style="border-bottom: 1px solid #000;"><th align="left">Item</th><th align="right">Amount</th></tr></thead>
                            <tbody>${itemsHtml}</tbody>
                        </table>
                        <div class="divider"></div>
                        <table class="total">
                            <tr><td>GRAND TOTAL</td><td align="right">RS ${data.total_amount}</td></tr>
                        </table>
                        <div class="divider"></div>
                        <div class="center"><p>*** THANK YOU ***</p></div>
                    </body>
                </html>
            `);
            receiptWindow.document.close();
        }

        // Handle Delivery Status Update
        $(document).on('click', '.deliver-btn', function() {
            let orderId = $(this).data('id');
            let btn = $(this);

            Swal.fire({
                title: 'Confirm Delivery?',
                text: "Have you collected the cash payment?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delivered!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');

                    $.ajax({
                        url: "{{ route('rider.orders.updateStatus') }}",
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            order_id: orderId,
                            status: 'delivered' // Yeh aapke payments table me status: success trigger karega
                        },
                        success: function(res) {
                            if(res.status == 'success') {
                                Swal.fire('Completed!', res.message, 'success').then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Error', res.message, 'error');
                                btn.prop('disabled', false).html('<i class="fas fa-check me-2"></i> Done');
                            }
                        },
                        error: function(err) {
                            Swal.fire('Error', 'Something went wrong while updating payment.', 'error');
                            btn.prop('disabled', false).html('<i class="fas fa-check me-2"></i> Done');
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>