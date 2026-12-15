<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.6; margin: 0; padding: 0; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header { background-color: #1a1a1a; color: #ffffff; padding: 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; letter-spacing: 1px; }
        .content { padding: 30px; }
        .order-info { margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid #eee; }
        .order-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .order-table th { text-align: left; font-size: 14px; color: #888; text-transform: uppercase; padding-bottom: 10px; border-bottom: 2px solid #eee; }
        .order-table td { padding: 15px 0; border-bottom: 1px solid #eee; vertical-align: top; }
        .item-name { font-weight: bold; color: #1a1a1a; margin-bottom: 5px; }
        .item-meta { font-size: 12px; color: #666; line-height: 1.4; }
        .addon-tag { display: inline-block; background: #f0f0f0; padding: 2px 6px; border-radius: 4px; margin-top: 4px; font-size: 11px; }
        .totals { margin-top: 20px; text-align: right; }
        .totals p { margin: 5px 0; font-size: 14px; }
        .grand-total { font-size: 18px; font-weight: bold; color: #e63946; margin-top: 10px !important; }
        .footer { background: #f9f9f9; padding: 20px; text-align: center; font-size: 12px; color: #999; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; background: #e3f2fd; color: #1976d2; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>TeamUraan</h1>
            <div style="font-size: 12px; opacity: 0.8;">New Order Notification</div>
        </div>

        <div class="content">
            <div class="order-info">
                <table width="100%">
                    <tr>
                        <td>
                            <span class="badge">{{ strtoupper($order->order_type) }}</span><br>
                            <span style="font-size: 18px; font-weight: bold;">ID: #{{ $order->unique_order_id }}</span>
                        </td>
                        <td align="right" style="font-size: 14px; color: #666;">
                            {{ $order->created_at?->timezone('Asia/Karachi')->format('d M Y, h:i A') }}
                        </td>
                    </tr>
                </table>
            </div>

            <p>Hello <strong>{{ $restaurant->name }}</strong>, you have received a new order from your platform.</p>

            <table class="order-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th align="center">Qty</th>
                        <th align="right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div class="item-name">{{ $item->item_name_snapshot }}</div>
                            <div class="item-meta">
                                @if($item->variant) <strong>Variant:</strong> {{ $item->variant }} <br> @endif
                                
                                {{-- Add-ons Logic --}}
                                @if($item->addons)
                                    <strong>Add-ons:</strong><br>
                                    @php 
                                        $addons = is_array($item->addons) ? $item->addons : json_decode($item->addons, true); 
                                    @endphp
                                    @if($addons)
                                        @foreach($addons as $addon)
                                            <span class="addon-tag">+ {{ $addon['name'] ?? $addon }}</span>
                                        @endforeach
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td align="center">{{ $item->quantity }}</td>
                        <td align="right">{{ number_format($item->total_price, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="totals">
                <p>Subtotal: <strong>{{ number_format($order->subtotal, 2) }} PKR</strong></p>
                <p>Delivery Fee: <strong>{{ number_format($order->delivery_charges, 2) }} PKR</strong></p>
                <p class="grand-total">Total Amount: {{ number_format($order->total_amount, 2) }} PKR</p>
            </div>

            <div style="margin-top: 30px; padding: 20px; background: #fff9f9; border-radius: 8px; border-left: 4px solid #e63946;">
                <h4 style="margin: 0 0 10px 0;">Delivery Details</h4>
                <p style="margin: 0; font-size: 14px;">
                    <strong>Name:</strong> {{ $order->delivery_name }}<br>
                    <strong>Phone:</strong> {{ $order->delivery_phone }}<br>
                    <strong>Address:</strong> {{ $order->full_address }}
                </p>
            </div>
        </div>

        <div class="footer">
            This order was processed via <strong>TeamUraan</strong> POS System.<br>
            &copy; {{ date('Y') }} TeamUraan. All Rights Reserved.
        </div>
    </div>
</body>
</html>