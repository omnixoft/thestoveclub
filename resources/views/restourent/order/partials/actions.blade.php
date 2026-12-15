@php
    $status = $order->order_status;
    $type = $order->order_type;
    $isCompleted = in_array($status, ['delivered', 'cancelled', 'served']);
@endphp

@if(!$isCompleted)
    {{-- 1. STANDARD ROLES (Step-by-Step) --}}
    @hasanyrole('branch-cashier|branch-kitchen')
        @if($status == 'pending' && auth()->user()->hasRole('branch-cashier'))
            <a class="dropdown-item text-primary status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="accepted">✅ Accept Order</a>
        @endif

        @if($status == 'accepted' && auth()->user()->hasRole('branch-kitchen'))
            <a class="dropdown-item text-info status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="preparing">👨‍🍳 Start Preparing</a>
        @endif

        @if($status == 'preparing' && auth()->user()->hasRole('branch-kitchen'))
            <a class="dropdown-item text-secondary status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="ready">🔔 Mark as Ready</a>
        @endif
    @endhasanyrole

    {{-- 2. BRANCH SUPER ACCESS (Sare Buttons Ek Sath) --}}
    @hasrole('branch|Restaurant')
        <h6 class="dropdown-header text-dark fw-bold">Admin Controls</h6>
        
        {{-- Quick Status Jumps --}}
        @if($status == 'pending')
            <a class="dropdown-item text-primary status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="accepted">✅ Accept Now</a>
        @endif

        @if(in_array($status, ['pending', 'accepted']))
            <a class="dropdown-item text-info status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="preparing">👨‍🍳 Start Preparing</a>
        @endif

        @if(in_array($status, ['pending', 'accepted', 'preparing']))
            <a class="dropdown-item text-secondary status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="ready">🔔 Mark as Ready</a>
        @endif

        {{-- Dispatch/Deliver Logic --}}
        @if($status != 'dispatched')
        
            @if($type == 'delivery')
                {{-- Delivery orders ko direct deliver mark karne ka option ya dispatch --}}
                <a class="dropdown-item text-warning open-rider-modal" href="javascript:void(0);" data-id="{{ $order->id }}">🚚 Dispatch (Assign Rider)</a>
                <a class="dropdown-item text-success status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="delivered">🏁 Direct Mark Delivered</a>
            @else
                {{-- Pickup/Takeaway orders --}}
                <a class="dropdown-item text-success status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="delivered">🏁 Handover & Complete</a>
            @endif
        @else
   <a class="dropdown-item text-warning open-rider-modal" href="javascript:void(0);"    data-id="{{ $order->id }}"
   data-rider="{{ $order->rider_name }}">🚚 Edit Dispatch (Assign Rider)</a>
            {{-- Agar rider nikal chuka hai (dispatched), to sirf delivered mark karne ka option --}}
            <a class="dropdown-item text-success status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="delivered">✅ Confirm Delivery</a>
        @endif

        <div class="dropdown-divider"></div>
           @endrole
               @hasrole('Restaurant')
 <a class="dropdown-item text-danger status-update" href="javascript:void(0);" data-id="{{ $order->id }}" data-status="cancelled">❌ Cancel Order</a>
   @endrole

@else
    {{-- Order Complete Status View --}}
    <div class="text-center p-2">
        @if($status == 'delivered')
            <span class="badge bg-light-success text-success w-100 py-2"><i class="fas fa-check-circle"></i> Order Delivered</span>
        @elseif($status == 'cancelled')
            <span class="badge bg-light-danger text-danger w-100 py-2"><i class="fas fa-times-circle"></i> Order Cancelled</span>
        @endif
    </div>
@endif



