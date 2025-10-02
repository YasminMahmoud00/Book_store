@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <!-- الصور الكبيرة / المعاينة -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <img src="{{ asset('image/' . $book->cover_image) }}"
                     alt="{{ $book->title }}"
                     class="img-fluid rounded"
                     style="object-fit: contain; max-height: 500px; width: 100%;">
            </div>
        </div>

        <!-- تفاصيل المنتج -->
        <div class="col-md-7">
            <h1 class="fw-bold mb-2">{{ $book->title }}</h1>
            <p class="text-muted mb-4">by <span class="fw-semibold">{{ $book->author }}</span></p>

            <div class="mb-3">
                <span class="badge bg-primary me-2">{{ $book->name }}</span>
                <span class="badge bg-success">Available</span>
            </div>

            <p class="mb-4" style="line-height:1.6;">{{ $book->description }}</p>

            <div class="d-flex align-items-center mb-4">
                <h2 class="text-danger fw-bold mb-0">${{ number_format($book->price, 2) }}</h2>
                @if(isset($book->discount) && $book->discount > 0)
                    <del class="text-muted ms-3">${{ number_format($book->original_price, 2) }}</del>
                    <span class="badge bg-danger ms-2">-{{ $book->discount }}%</span>
                @endif
            </div>

            <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div class="d-flex align-items-center mb-4" style="max-width: 220px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity()">−</button>
                    <input type="number" name="quantity" id="quantity"
                           class="form-control text-center mx-2"
                           value="1" min="1" style="width: 60px;">
                    <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity()">+</button>
                </div>

                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                </button>
            </form>

            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Shop
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function increaseQuantity() {
        const qty = document.getElementById('quantity');
        qty.value = parseInt(qty.value) + 1;
    }
    function decreaseQuantity() {
        const qty = document.getElementById('quantity');
        if (parseInt(qty.value) > 1) {
            qty.value = parseInt(qty.value) - 1;
        }
    }
</script>
@endsection

<style>

.card img {
    transition: transform 0.3s ease;
}
.card img:hover {
    transform: scale(1.02);
}
</style>
