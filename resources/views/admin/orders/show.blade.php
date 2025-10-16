@extends('adminlte::page')

@section('title', 'Order Details')

@section('content_header')
    <h1>Order #{{ $order->id }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <p><strong>Customer:</strong> {{ $order->user->name ?? 'Guest' }}</p>
        <p><strong>Payment:</strong> {{ ucfirst($order->payment_method) }} ({{ ucfirst($order->status) }})</p>
        <p><strong>Price:</strong> {{ $order->subtotal}}</p>
        <p><strong>Tax:</strong> {{ $order->tax}}</p>
        <p><strong>Total:</strong> ₹{{ number_format($order->total, 2) }}</p>
        <p><strong>Status:</strong> {{ $order->status}}</p>
        @if($order->payment_method == 'razorpay')
        <p><strong>Razorpay Order id:</strong> {{ $order->razorpay_order_id}}</p>
        @endif
        <p><strong>Created At:</strong> {{ $order->created_at->format('d M Y, h:i A') }}</p>



        <hr>
        <h5>Items</h5>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->name }} × {{ $item->pivot->quantity }} — ₹{{ number_format($item->pivot->price, 2) }}</li>
            @endforeach
        </ul>
    </div>
</div>
@stop
