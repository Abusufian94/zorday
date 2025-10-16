<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order #{{ $order->id }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        h2 { margin-bottom: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .total { text-align: right; }
    </style>
</head>
<body>
    <h2>#Invoice</h2>
    <p><strong>Customer:</strong> {{ $order->user->name ?? 'Guest' }}</p>
    <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>Created At:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>

    <hr>
    <h3>Items</h3>
    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Qty</th>
                <th>Price (₹)</th>
                <th>Total (₹)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->pivot->quantity }}</td>
                <td>{{ number_format($item->pivot->price, 2) }}</td>
                <td>{{ number_format($item->pivot->total, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>
    <p class="total"><strong>Subtotal:</strong> ₹{{ number_format($order->subtotal, 2) }}</p>
    <p class="total"><strong>Tax:</strong> ₹{{ number_format($order->tax, 2) }}</p>
    <p class="total"><strong>Total:</strong> ₹{{ number_format($order->total, 2) }}</p>
</body>
</html>
