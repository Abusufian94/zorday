@extends('layouts.app')

@section('title', $item->name)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ asset($item->image) }}" class="img-fluid rounded shadow-sm" alt="{{ $item->name }}">
        </div>

        <div class="col-md-6">
            <h2>{{ $item->name }}</h2>
            <p class="text-muted">{{ $item->description }}</p>
            <h4 class="text-primary mb-3">₹{{ number_format($item->price, 2) }}</h4>

            <!-- Toast Container -->
            <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
                <div id="toastContainer"></div>
            </div>

            <!-- Step 1: Checkout Button -->
            <button type="button" class="btn btn-primary mb-3" id="checkoutBtn">Checkout</button>

            <!-- Step 2: Show price/tax/total & Payment Form (hidden initially) -->
            <div id="paymentSection" style="display: none;">
                <ul class="list-group mb-3">
                    <li class="list-group-item">Subtotal: ₹<span id="subtotal"></span></li>
                    <li class="list-group-item">Tax: ₹<span id="tax"></span></li>
                    <li class="list-group-item fw-bold">Total: ₹<span id="total"></span></li>
                </ul>

                <form id="payForm">
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select class="form-select" id="payment_method">
                            <option value="cod">Cash on Delivery</option>
                            <option value="razorpay">Pay Online (Razorpay)</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-success" id="payBtn">Proceed to Pay</button>
                    <button type="button" class="btn btn-secondary" id="cancelBtn">Cancel</button>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function showToast(message, type = 'success') {
    const toastId = 'toast-' + Date.now();
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>`;
    const container = document.getElementById('toastContainer');
    container.insertAdjacentHTML('beforeend', toastHTML);
    const toastEl = document.getElementById(toastId);
    new bootstrap.Toast(toastEl, { delay: 3000 }).show();
}

let currentOrder = null;

document.getElementById('checkoutBtn').addEventListener('click', async () => {
    const token = localStorage.getItem('API_TOKEN');
    if (!token) {
        showToast("Please login first.", 'danger');
        return;
    }

    try {
        const itemId = {{ $item->id }};
        const res = await fetch("{{ url('/api/v1/checkout') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "Authorization": "Bearer " + token
            },
            body: JSON.stringify({ items: [{ id: itemId, quantity: 1 }] })
        });

        const data = await res.json();

        if (!res.ok) {
            showToast(data.message || "Checkout failed", 'danger');
            return;
        }

        // Store order data
        currentOrder = data.data;

        // Show price/tax/total
        document.getElementById('subtotal').innerText = currentOrder.subtotal.toFixed(2);
        document.getElementById('tax').innerText = currentOrder.tax.toFixed(2);
        document.getElementById('total').innerText = currentOrder.total.toFixed(2);

        // Show payment section
        document.getElementById('paymentSection').style.display = 'block';
        document.getElementById('checkoutBtn').style.display = 'none';

    } catch (error) {
        console.error(error);
        showToast("Something went wrong. Try again.", 'danger');
    }
});

// Cancel button
document.getElementById('cancelBtn').addEventListener('click', () => {
    document.getElementById('paymentSection').style.display = 'none';
    document.getElementById('checkoutBtn').style.display = 'block';
});

// Proceed to Pay
document.getElementById('payBtn').addEventListener('click', async () => {
    if (!currentOrder) {
        showToast("Order not found.", 'danger');
        return;
    }

    const paymentMethod = document.getElementById('payment_method').value;
    const token = localStorage.getItem('API_TOKEN');

    try {
        const res = await fetch("{{ url('/api/v1/payment') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "Authorization": "Bearer " + token
            },
            body: JSON.stringify({
                order_id: currentOrder.id,
                payment_method: paymentMethod
            })
        });

        const data = await res.json();

        if (paymentMethod === "cod") {
            showToast("Order placed with Cash on Delivery!", 'success');
            setTimeout(() => window.location.href = "/", 1500);
            return;
        }

        if (paymentMethod === "razorpay" && data.data) {
            const options = {
                key: data.data.key,
                amount: data.data.amount * 100,
                currency: "INR",
                name: "Assessment Store",
                description: "Order Payment",
                order_id: data.data.razorpay_order_id,
                handler: function (response) {
                    showToast("Payment successful! Razorpay Payment ID: " + response.razorpay_payment_id, 'success');
                    setTimeout(() => window.location.href = "/", 1500);
                },
                prefill: {
                    name: localStorage.getItem('USER_NAME') || 'Guest',
                    email: localStorage.getItem('USER_EMAIL') || 'guest@example.com'
                }
            };
            new Razorpay(options).open();
        }

    } catch (error) {
        console.error(error);
        showToast("Payment failed. Try again.", 'danger');
    }
});
</script>
@endsection
