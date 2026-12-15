<div class="table-responsive">
    <table class="table table-hover table-responsive-md text-center ordersTable">
        <thead>
            <tr>
                <th style="width:40px;">
                    <input type="checkbox" class="form-check-input select-all-orders" title="Select all">
                </th>
                <th><strong>Order ID</strong></th>
                <th><strong>Date & Time</strong></th>
                @if(auth()->user()->hasRole('restaurant'))
                <th><strong>Branch</strong></th>
                @endif
                <th><strong>Customer</strong></th>
                <th><strong>Items</strong></th>
                <th><strong>Source</strong></th>
                <th><strong>Total</strong></th>
                <th><strong>Payment</strong></th>
                <th><strong>Status</strong></th>
                <th><strong>Action</strong></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr class="clickable-row order-data-row" data-order-id="{{ $order->id }}">
                <td onclick="event.stopPropagation();">
                    <input type="checkbox" class="form-check-input order-row-check" value="{{ $order->id }}">
                </td>
                <td class="order-id"><strong>{{ $order->id }}</strong></td>
                <td class="small text-muted text-nowrap">{{ $order->formattedOrderDate() }}</td>

                @if(auth()->user()->hasRole('restaurant'))
                <td><span class="badge badge-outline-dark">{{ $order->branch?->name ?? 'N/A' }}</span></td>
                @endif

                <td>
                    <div class="text-start">
                        <span class="d-block fw-bold text-dark">{{ $order->delivery_name ?? 'Walk-in Customer' }}</span>
                        <small class="text-muted">{{ $order->delivery_phone ?? 'N/A' }}</small>
                    </div>
                </td>
                <td class="text-start">
                    <div style="min-width: 200px;">
                        @foreach($order->items as $item)
                        <div class="mb-3 border-bottom-dashed pb-2">
                            <div class="d-flex align-items-center">
                                <span class="badge badge-xs badge-primary me-2">{{ $item->quantity }}x</span>
                                <strong class="text-dark" style="font-size: 14px;">{{ $item->item_name_snapshot
                                    }}</strong>
                            </div>

                            @if(!empty($item->variant) && $item->variant !== '[]' && $item->variant !== 'null')
                            <div class="ps-4 mt-1">
                                <span class="badge badge-xs light badge-danger" style="font-size: 10px;">
                                    <i class="fa fa-tag me-1"></i>
                                    {{ trim($item->variant, '[]"') }}
                                    @if(!empty($item->option) && $item->option !== '[]')
                                    - {{ trim($item->option, '[]"') }}
                                    @endif
                                </span>
                            </div>
                            @endif

                            @if(!empty($item->addons) && $item->addons !== '[]' && $item->addons !== 'null')
                            <div class="ps-4 mt-1">
                                <small class="text-info fw-bold" style="font-size: 11px;">
                                    <i class="fa fa-plus-circle me-1"></i>
                                    {{ str_replace(['[', ']', '"'], '', $item->addons) }}
                                </small>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </td>
                <td>
                    <span class="badge light {{ $order->order_type == 'delivery' ? 'badge-info' : 'badge-warning' }}">
                        {{ ucfirst($order->order_type) }}
                    </span>
                </td>
                <td><strong>RS {{ number_format($order->total_amount, 2) }}</strong></td>
                <td>
                    <span
                        class="badge payment-status-badge-{{ $order->id }} {{ $order->payment_status == 'paid' ? 'badge-success' : 'badge-danger' }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>
                <td>

                    @php
                    $statusClasses = [
                    'pending' => 'badge-light', 'accepted' => 'badge-primary',
                    'preparing' => 'badge-info', 'ready' => 'badge-secondary',
                    'dispatched'=> 'badge-warning', 'delivered' => 'badge-success', 'cancelled' => 'badge-danger'
                    ];
                    $class = $statusClasses[$order->order_status] ?? 'badge-dark';
                    @endphp
                    <span class="badge order-status-badge {{ $class }}">{{ ucfirst($order->order_status) }}</span>
                </td>
               <td style="vertical-align: middle;">
    <div class="d-flex justify-content-center align-items-center">
        <div class="dropdown">
            <button type="button" class="btn btn-primary light sharp" data-bs-toggle="dropdown">
                <i class="fa fa-ellipsis-v"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                @include('restourent.order.partials.actions', ['order' => $order])
            </div>
        </div>

        <a class="ms-3 text-dark print-receipt" href="javascript:void(0);" data-id="{{ $order->id }}" title="Print">
            <i class="fa fa-print" style="font-size: 18px;"></i>
        </a>

        <a class="ms-3 text-info view-order-details" href="javascript:void(0);" data-id="{{ $order->id }}" title="View Details">
            <i class="fa fa-eye" style="font-size: 18px;"></i>
            <span class="ms-1 small fw-bold">Details</span>
        </a>
    </div>
</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>




<style>
    tr.clickable-row {
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    tr.clickable-row:hover {
        background-color: rgba(var(--primary-rgb), 0.08) !important;
        box-shadow: inset 0 0 10px rgba(0, 0, 0, 0.02);
    }

    .border-bottom-dashed {
        border-bottom: 1px dashed #ebedef;
    }

    .badge-outline-dark {
        border: 1px solid #333;
        color: #333;
        background: transparent;
    }
</style>