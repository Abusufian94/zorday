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

            <!-- Step 2: Payment Section -->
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
const token = localStorage.getItem('API_TOKEN');

// Checkout button
document.getElementById('checkoutBtn').addEventListener('click', async () => {
    if (!token) { showToast("Please login first.", 'danger'); return; }

    try {
        const itemId = {{ $item->id }};
        const res = await fetch("{{ url('/api/v1/checkout') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json", "Authorization": "Bearer " + token },
            body: JSON.stringify({ items: [{ id: itemId, quantity: 1 }] })
        });

        const data = await res.json();
        if (!res.ok) { showToast(data.message || "Checkout failed", 'danger'); return; }

        currentOrder = data.data;
        document.getElementById('subtotal').innerText = currentOrder.subtotal.toFixed(2);
        document.getElementById('tax').innerText = currentOrder.tax.toFixed(2);
        document.getElementById('total').innerText = currentOrder.total.toFixed(2);
        document.getElementById('paymentSection').style.display = 'block';
        document.getElementById('checkoutBtn').style.display = 'none';
    } catch (error) {
        console.error(error);
        showToast("Something went wrong. Try again.", 'danger');
    }
});

// Cancel button (frontend) -> status 'cancelled'
document.getElementById('cancelBtn').addEventListener('click', async () => {
    if (!currentOrder) { showToast("No order to cancel.", 'danger'); return; }

    try {
        const cancelRes = await fetch("{{ url('/api/v1/payment/cancel') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json", "Authorization": "Bearer " + token },
            body: JSON.stringify({ order_id: currentOrder.id, status: 'cancelled' })
        });
        const result = await cancelRes.json();
        showToast(result.message || "Order cancelled.", 'danger');
        document.getElementById('paymentSection').style.display = 'none';
        document.getElementById('checkoutBtn').style.display = 'block';
    } catch (err) {
        console.error(err);
        showToast("Error cancelling order.", 'danger');
    }
});

// Proceed to Pay
document.getElementById('payBtn').addEventListener('click', async () => {
    if (!currentOrder) { showToast("Order not found.", 'danger'); return; }

    const paymentMethod = document.getElementById('payment_method').value;

    try {
        const res = await fetch("{{ url('/api/v1/payment') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json", "Authorization": "Bearer " + token },
            body: JSON.stringify({ order_id: currentOrder.id, payment_method: paymentMethod })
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
                handler: async function(response) {
                    try {
                        const callbackRes = await fetch("{{ url('/api/v1/payment/callback') }}", {
                            method: "POST",
                            headers: { "Content-Type": "application/json", "Accept": "application/json", "Authorization": "Bearer " + token },
                            body: JSON.stringify({
                                order_id: currentOrder.id,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature
                            })
                        });
                        const result = await callbackRes.json();
                        if (callbackRes.ok) {
                            showToast("Payment successful! Order updated.", 'success');
                            setTimeout(() => window.location.href = "/", 1500);
                        } else {
                            showToast(result.message || "Payment verification failed.", 'danger');
                        }
                    } catch (err) {
                        console.error(err);
                        showToast("Error updating payment. Contact support.", 'danger');
                    }
                },
                prefill: { name: localStorage.getItem('USER_NAME') || 'Guest', email: localStorage.getItem('USER_EMAIL') || 'guest@example.com' },
                theme: { color: "#0d6efd" },
                modal: {
                    ondismiss: async function() {
                        try {
                            const cancelRes = await fetch("{{ url('/api/v1/payment/cancel') }}", {
                                method: "POST",
                                headers: { "Content-Type": "application/json", "Accept": "application/json", "Authorization": "Bearer " + token },
                                body: JSON.stringify({ order_id: currentOrder.id, status: 'failed' })
                            });
                            const result = await cancelRes.json();
                            showToast(result.message || "Payment cancelled. Order failed.", 'danger');
                            document.getElementById('paymentSection').style.display = 'none';
                            document.getElementById('checkoutBtn').style.display = 'block';
                        } catch (err) {
                            console.error(err);
                            showToast("Error cancelling order.", 'danger');
                        }
                    }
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
