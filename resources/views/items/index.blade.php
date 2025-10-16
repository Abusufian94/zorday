@extends('layouts.app')

@section('title', 'Items')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Available Items</h2>

    <div class="row">
    @forelse ($items as $item)
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm h-100">
                    <!-- Item Image -->
                    <img src="{{ asset($item->image) }}" class="card-img-top" alt="{{ $item->name }}" style="height: 200px; object-fit: cover;">

                    <div class="card-body d-flex flex-column">
                        <!-- Item Name -->
                        <h5 class="card-title">{{ $item->name }}</h5>

                        <!-- Description -->
                        <p class="card-text text-muted small flex-grow-1">{{ $item->description }}</p>

                        <!-- Price -->
                        <h6 class="text-primary mb-3">₹{{ number_format($item->price, 2) }}</h6>

                        <!-- Payment Buttons -->
                        <div class="d-grid gap-2">
                            <a href="{{ route('items.show', $item->id) }}" class="btn btn-success btn-sm w-100">
                                    Buy Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <h5 class="text-muted py-5">No items available.</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection
