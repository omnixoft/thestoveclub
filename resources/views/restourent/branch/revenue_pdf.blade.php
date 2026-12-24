<!DOCTYPE html>
<html>
<head>
    <title>Revenue Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Revenue Report</h2>
        <p>{{ $branch }}, {{ $area }}<br>{{ date('d M Y', strtotime($dates[0])) }} to {{ date('d M Y', strtotime($dates[1])) }} (each day runs from 6 AM to 6 AM)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->unique_order_id ?? '#'.$order->id }}</td>
                    <td>{{ $order->delivery_name ?? 'Guest' }}</td>
                    <td>{{ strtoupper($order->order_status) }}</td>
                    <td>{{ \App\Models\Order::METHOD_LABELS[$order->payment_method] }}, {{ $order->payment_status }}</td>
                    <td>RS {{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->formattedOrderDate() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="text-align: right; margin-top: 20px;">
        @foreach($stats['by_method'] as $method => $amount)
            {{ $method }}: Rs. {{ number_format($amount, 2) }}<br>
        @endforeach
        Not paid yet: Rs. {{ number_format($stats['unpaid_amount'], 2) }}
        <h3>Total sales (delivered and served): Rs. {{ number_format($stats['total_revenue'], 2) }}</h3>
    </div>
</body>
</html>