@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Order #{{ $order->id }}</h2>

    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>Total:</strong> ${{ number_format($order->total, 2) }}</p>

    <h4 class="mt-4">Items:</h4>
    <ul class="list-group">
        @foreach($order->items as $item)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $item->book->title }} (x{{ $item->quantity }})</span>
                <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
            </li>
        @endforeach
    </ul>

    <a href="{{ route('books.index') }}" class="btn btn-primary mt-4">Continue Shopping</a>
</div>
@endsection
