@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="container mt-5" style="max-width: 400px;">
    <h3 class="text-center mb-4">Login</h3>

    <!-- Toast Container -->
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
        <div id="toastContainer"></div>
    </div>

    <form id="loginForm">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" id="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" id="password" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" id="remember" class="form-check-input">
            <label class="form-check-label" for="remember">Remember Me</label>
        </div>
        <button class="btn btn-primary w-100" type="button" id="loginBtn">Login</button>
        <p class="mt-3 text-center">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </form>
</div>

<script>
function showToast(message, type = 'success') {
    const toastId = 'toast-' + Date.now();
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    const container = document.getElementById('toastContainer');
    container.insertAdjacentHTML('beforeend', toastHTML);

    const toastEl = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
    toast.show();
}

document.getElementById('loginBtn').addEventListener('click', async () => {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const remember = document.getElementById('remember').checked;

    try {
        const res = await fetch("{{ url('/api/v1/login') }}", {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ email, password, remember })
        });

        const data = await res.json();

        if (res.ok) {
            // Save token in localStorage
            localStorage.setItem('API_TOKEN', data.data.token);
            localStorage.setItem('USER_NAME', data.data.user.name);
            showToast('Login successful!', 'success');

            // Redirect to home/items after a short delay
            setTimeout(() => window.location.href = '/', 1500);
        } else {
            const message = data.message || JSON.stringify(data.errors);
            showToast(message, 'danger');
        }
    } catch (error) {
        console.error(error);
        showToast('Something went wrong. Try again.', 'danger');
    }
});
</script>
@endsection
