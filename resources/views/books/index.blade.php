
@extends('layouts.app')

@section('title', 'All Books')

@section('content')
<div class="container py-5">

    <!-- عرض كل الكتب -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>All Books</h1>
        @auth
        <a href="{{ route('cart.index') }}" class="btn btn-primary position-relative">
            <i class="bi bi-cart3"></i> Cart
            @if(auth()->user()->carts()->count() > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ auth()->user()->carts()->count() }}
            </span>
            @endif
        </a>
        @endauth
    </div>

    <div class="row">
        @foreach($books as $bookItem)
        <div class="col-md-3 mb-4">
            <div class="card book-card h-100">
                <img src="{{ asset('image/' . $bookItem->cover_image) }}"
                     class="card-img-top book-cover"
                     alt="{{ $bookItem->title }}">
                <div class="card-body">
                    <h5 class="card-title">{{ Str::limit($bookItem->title, 30) }}</h5>
                    <p class="card-text text-muted">{{ $bookItem->author }}</p>
                    <p class="card-text text-primary fw-bold">
                        ${{ number_format($bookItem->price, 2) }}
                    </p>
                </div>
                <div class="card-footer bg-white">
                    <div class="d-grid gap-2">
                        <a href="{{ route('books.show', $bookItem->id) }}" class="btn btn-outline-primary">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

<style>
.book-card img {
    height: 250px;
    object-fit: cover;
}
</style>
@endsection
