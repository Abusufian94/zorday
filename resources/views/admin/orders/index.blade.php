@extends('adminlte::page')

@section('title', 'Orders')

@section('content_header')
    <h1>Orders</h1>
@stop

@section('content')
<div class="mb-3 d-flex gap-2 ">
    <select id="filterStatus" class="form-select w-auto mr-2  ml-2">
        <option value="">All Status</option>
        <option value="pending">Pending</option>
        <option value="paid">Paid</option>
        <option value="unpaid">Unpaid</option>
        <option value="failed">Failed</option>
        <option value="cancelled">Cancelled</option>
    </select>

    <select id="filterPayment" class="form-select w-auto mr-2  ml-2">
        <option value="">All Payment Methods</option>
        <option value="cod">COD</option>
        <option value="razorpay">Razorpay</option>
    </select>

    <button id="exportBtn" class="btn btn-success">Export</button>
</div>

<table class="table table-bordered" id="ordersTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Subtotal</th>
            <th>Tax</th>
            <th>Total</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>
    </thead>
</table>
@stop

@section('js')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    let table = $('#ordersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.orders.index') }}",
            data: function(d) {
                d.status = $('#filterStatus').val();
                d.payment_method = $('#filterPayment').val();
            }
        },
        columns: [
            { data: 'id' },
            { data: 'customer', name: 'user.name' },
            { data: 'payment_method' },
            { data: 'status' },
            { data: 'subtotal' },
            { data: 'tax' },
            { data: 'total' },
            { data: 'created_at' },
            { data: 'action', orderable: false, searchable: false },
        ]
    });

    $('#filterStatus, #filterPayment').change(function() {
        table.ajax.reload();
    });

    $('#exportBtn').click(function() {
        const status = $('#filterStatus').val();
        const payment_method = $('#filterPayment').val();
        window.location.href = `{{ route('admin.orders.export') }}?status=${status}&payment_method=${payment_method}`;
    });
});
</script>
@endsection
