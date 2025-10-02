@extends('layouts.app')

@section('title', 'Order Confirmation')

@section('content')
<div class="text-center py-5">
    <div class="mb-4">
        <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" fill="#28a745" viewBox="0 0 16 16">
            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
        </svg>
    </div>
    
    <h1 class="display-4 text-success mb-3">Thank You For Your Order!</h1>
    <p class="lead mb-5">Your order has been placed successfully. We'll send you a confirmation email shortly.</p>
    
    <div class="card mx-auto mb-5" style="max-width: 500px;">
        <div class="card-header bg-light">
            <h5 class="mb-0">Order #{{ $order->id }}</h5>
        </div>
        <div class="card-body text-start">
            <p><strong>Order Date:</strong> {{ $order->created_at->format('F j, Y \a\t g:i A') }}</p>
            <p><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</p>
            <p><strong>Status:</strong> <span class="badge bg-success">{{ ucfirst($order->status) }}</span></p>
        </div>
    </div>
    
    <a href="{{ route('books.index') }}" class="btn btn-primary px-4">
        <i class="bi bi-book"></i> Continue Shopping
    </a>
</div>
@endsection