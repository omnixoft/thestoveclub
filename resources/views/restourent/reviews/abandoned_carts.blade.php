@extends('layouts.app')

@section('content')
<style>
    .cart-item-badge { background: #fff5f5; border: 1px solid #feb2b2; color: #c53030; padding: 4px 10px; border-radius: 50px; display: inline-block; margin: 3px; font-size: 11px; font-weight: 600; }
    .cart-data-box { background: #f9fafb; border: 1px dashed #cbd5e0; padding: 10px; border-radius: 8px; max-height: 150px; overflow-y: auto; }
    .status-indicator { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
    .bg-abandoned { background: #f56565; }
    .table thead th { background: #f8fafc; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; color: #4a5568; }
    .user-info { line-height: 1.2; }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header border-0 bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="card-title fw-bold text-primary">
                            <i class="fa fa-shopping-basket me-2"></i>Abandoned Carts
                        </h4>
                        <span class="badge bg-light text-dark p-2">{{ isset($abandonedCarts) ? count($abandonedCarts) : 0 }}  Pending Carts</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table class="table table-responsive-md table-hover text-center align-middle">
                                <thead>
                                    <tr>
                                        <th class="text-start">Customer / Session</th>
                                        <th class="text-start">Cart Items</th>
                                        <th>Total Value</th>
                                        <th>Last Activity</th>
                                        {{-- <th>Action</th> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($abandonedCarts as $cart)
                                    <tr>
                                        <td class="text-start">
                                            <div class="user-info">
                                                @if($cart->user)
                                                    <div class="fw-bold text-dark">{{ $cart->user->name }}</div>
                                                    <div class="small text-muted"><i class="fa fa-envelope me-1"></i>{{ $cart->user->email }}</div>
                                                @else
                                                    <div class="fw-bold text-secondary">Guest User</div>
                                                    <div class="small text-muted text-truncate" style="max-width: 120px;">
                                                        <i class="fa fa-fingerprint me-1"></i>ID: {{ substr($cart->session_id, 0, 8) }}...
                                                    </div>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-start" style="width: 400px;">
                                            <div class="cart-data-box">
                                                @php
                                                    $items = is_array($cart->cart_data) ? $cart->cart_data : json_decode($cart->cart_data, true);
                                                    $totalPrice = 0;
                                                @endphp
                                                @if($items)
                                                    @foreach($items as $item)
                                                        @php $totalPrice += ($item['price'] * $item['quantity']); @endphp
                                                        <div class="cart-item-badge shadow-sm">
                                                            <span>{{ $item['quantity'] }}x</span> {{ $item['name'] }} 
                                                            <small class="text-muted ms-1">({{ number_format($item['price'], 2) }})</small>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <span class="text-muted small">Cart empty or corrupted</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-danger fs-15">Rs. {{ number_format($totalPrice, 2) }}</div>
                                        </td>
                                        <td>
                                            <div class="small fw-bold">{{ $cart->updated_at->format('d M, Y') }}</div>
                                            <div class="text-muted small">{{ $cart->updated_at->diffForHumans() }}</div>
                                        </td>
                                        {{-- <td>
                                            <div class="d-flex justify-content-center">
                                                <button class="btn btn-outline-primary btn-sm me-2 shadow-sm" title="Send Reminder Email">
                                                    <i class="fa fa-paper-plane"></i>
                                                </button>
                                                
                                              
                                                <a href="javascript:void(0)"
                                                   class="btn btn-danger btn-sm shadow-sm"
                                                   data-url="{{ url('admin/abandoned-carts/delete', $cart->id) }}"
                                                   data-msg="Are you sure? This entry will be removed."
                                                   onclick="logoutAndDeleteFunction(this)">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
                                        </td> --}}
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="py-5 text-muted">
                                            <i class="fa fa-info-circle mb-2 fa-2x"></i>
                                            <p>No abandoned carts found at the moment.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection