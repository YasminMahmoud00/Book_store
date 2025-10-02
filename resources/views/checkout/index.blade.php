@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">

    <h2 class="mb-4 fw-bold text-center" style="color: #YOUR_PRIMARY_COLOR;">
        Checkout
    </h2>

    @if($cartItems->isEmpty())
        <div class="text-center py-5">
            <h4>Your cart is empty!</h4>
            <a href="{{ route('books.index') }}" class="btn btn-lg btn-primary mt-3">
                Browse Books
            </a>
        </div>
    @else
    <div class="row">
        <!-- تفاصيل الطلب -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-4">Billing Details</h4>
                    <form action="#" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter your name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3" placeholder="Enter your address" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Method</label>
                            <select class="form-select" name="payment_method" required>
                                <option value="cod">Cash on Delivery</option>
                                <option value="card">Credit / Debit Card</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ملخص الطلب -->
        <div class="col-lg-4">
            <div class="card summary-card shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-4">Order Summary</h4>
                    @foreach($cartItems as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item->book->title }} (x{{ $item->quantity }})</span>
                            <span>${{ number_format($item->book->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="fw-bold">Total:</span>
                        <span class="fw-bold" style="color: #YOUR_PRIMARY_COLOR;">
                            ${{ number_format($total, 2) }}
                        </span>
                    </div>
                    <p class="text-muted small">Shipping calculated at checkout.</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

<style>
.summary-card {
    border: none;
    border-radius: 8px;
    position: sticky;
    top: 20px;
}
</style>
