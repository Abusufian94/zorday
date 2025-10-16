@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-3">
        <x-adminlte-small-box title="₹{{ number_format($totalSales, 2) }}" text="Total Sales" theme="success" icon="fas fa-rupee-sign"/>
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="{{ $paidOrders }}" text="Paid Orders" theme="info" icon="fas fa-check-circle"/>
    </div>
    <div class="col-md-3">
        <x-adminlte-small-box title="{{ $unpaidOrders }}" text="Unpaid Orders" theme="warning" icon="fas fa-times-circle"/>
    </div>
</div>

<div class="card mt-3" style="height: 400px;">
    <div class="card-header">Orders Summary</div>
    <div class="card-body">
        <canvas id="ordersChart" height="50"></canvas>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('ordersChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: @json($chartData['labels']),
        datasets: [{
            data: @json($chartData['values']),
            backgroundColor: ['#28a745', '#ffc107']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>
@stop
