<!DOCTYPE html>
<html>
<head>
    <title>Revenue Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2 f2 f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Revenue Report - Branch: {{ auth()->user()->branch_id }}</h2>
        <p>Date Range: {{ request('start_date') ?? 'All' }} to {{ request('end_date') ?? 'All' }}</p>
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
            @php $total = 0; @endphp
            @foreach($orders as $order)
                @php $total += $order->order_status == 'delivered' ? $order->total_amount : 0; @endphp
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->delivery_name ?? 'Guest' }}</td>
                    <td>{{ strtoupper($order->order_status) }}</td>
                    <td>{{ strtoupper($order->payment_method) }}</td>
                    <td>RS {{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->created_at->format('d-M-Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3 style="text-align: right; margin-top: 20px;">Net Delivered Revenue: RS {{ number_format($total, 2) }}</h3>
</body>
</html>