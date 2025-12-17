@extends('layouts.main')

@section('title', 'Books')

@section('content')

<style>
:root{
    --latte-bg: #f6efe9;
    --latte-card: #fffaf6;
    --brown-main: #8b5e3c;
    --brown-dark: #73492f;
    --accent: #e8d6c5;
    --text-dark: #5c3b28;
    --text-soft: #7a5a46;
}

/* Wrapper */
.books-wrap{
    max-width: 1200px;
    margin: 0 auto;
}

/* Hero (مثل home) */
.page-hero{
    background: var(--latte-bg);
    border-radius: 28px;
    padding: 34px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.06);
    margin-bottom: 22px;
}
.page-hero .badge{
    background: var(--accent);
    color: var(--brown-main);
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 500;
}
.page-hero h3{
    color: var(--text-dark);
    font-weight: 700;
    margin: 12px 0 6px;
}
.page-hero p{
    color: var(--text-soft);
    margin: 0;
}

/* Search Bar */
.books-search{
    position: sticky;
    top: 90px;
    z-index: 5;
    background: rgba(255,250,246,.75);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(139,94,60,.18);
    border-radius: 18px;
    padding: 12px;
    margin-bottom: 22px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.05);
}
.books-search .input-group-text{
    background: transparent !important;
    border: 0 !important;
    color: var(--brown-main);
}
.books-search .form-control{
    border: 0 !important;
    background: transparent !important;
    color: var(--text-dark);
}
.books-search .form-control:focus{
    box-shadow: none !important;
}
.books-search .bi-search{
    color: var(--brown-main);
}

/* Latte Button */
.btn-latte{
    background: var(--brown-main);
    border: none;
    color: #fff;
    font-weight: 600;
    padding: 10px 22px;
    border-radius: 18px;
    transition: .2s ease;
}
.btn-latte:hover{
    background: var(--brown-dark);
    color: #fff;
    transform: translateY(-1px);
}
.btn-latte:focus{
    box-shadow: 0 0 0 4px rgba(139,94,60,.20);
}

/* Book Card */
.book-card{
    background: var(--latte-card);
    border-radius: 24px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: .2s ease;
    height: 100%;
    border: 1px solid rgba(139,94,60,.12);
}
.book-card:hover{
    transform: translateY(-6px);
    box-shadow: 0 16px 38px rgba(0,0,0,0.08);
}
.book-thumb{
    width: 100%;
    height: 220px;
    object-fit: cover;
    display: block;
    background: var(--accent);
}
.book-meta{
    min-height: 92px;
}
.book-title{
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 6px;
    color: var(--text-dark);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.book-small{
    font-size: .85rem;
    color: var(--text-soft);
    margin: 0;
}

/* Price pill (Latte) */
.price-pill{
    font-weight: 700;
    font-size: .9rem;
    padding: 6px 10px;
    border-radius: 999px;
    background: rgba(232,214,197,.55);
    color: var(--brown-main);
    border: 1px solid rgba(139,94,60,.18);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

/* Add to cart */
.btn-cart{
    background: linear-gradient(135deg, var(--brown-main), var(--brown-dark));
    border: none;
    color: #fff;
    font-weight: 600;
    border-radius: 18px;
    padding: 10px 14px;
}
.btn-cart:hover{
    color:#fff;
    filter: brightness(.95);
    transform: translateY(-1px);
}

/* Pagination container */
.pagination-wrap{
    margin-top: 22px;
}
</style>

<div class="books-wrap">

    {{-- HERO مثل home --}}
    <div class="page-hero">
      
        <h3 class="mb-1">Explore Our Collection</h3>
        <p>Search, discover, and add your favorite books to cart.</p>
    </div>

    {{-- SEARCH --}}
    <div class="books-search">
        <form action="{{ route('user.books.search') }}" method="GET" class="m-0">
            <div class="input-group align-items-center">
                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Search by title..."
                    value="{{ request('title') }}"
                >

                <button class="btn btn-latte">
                    Search
                </button>
            </div>
        </form>
    </div>

    {{-- LIST --}}
    <div class="row g-4">
        @forelse ($books as $book)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="book-card h-100">

                    @php
                        $img = !empty($book->Picture) ? asset($book->Picture) : asset('images/books/default.jpg');
                    @endphp

                    <img
                        src="{{ $img }}"
                        class="book-thumb"
                        alt="{{ $book->titel }}"
                        onerror="this.onerror=null; this.src='{{ asset('images/books/default.jpg') }}';"
                    >

                    <div class="p-3 d-flex flex-column h-100">
                        <div class="book-meta">
                            <div class="book-title">{{ $book->titel }}</div>

                            @if(!empty($book->author))
                                <p class="book-small"><strong>Author:</strong> {{ $book->author }}</p>
                            @endif

                            @if(isset($book->type))
                                <p class="book-small"><strong>Category:</strong> {{ $book->type->name }}</p>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="price-pill">
                                <i class="bi bi-tag"></i>
                                {{ number_format($book->price ?? 0, 2) }}
                            </span>

                            <small style="color: var(--text-soft);">
                                Stock: {{ $book->quantity ?? 0 }}
                            </small>
                        </div>

                        <div class="mt-3">
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $book->id }}">

                                <button class="btn btn-cart w-100">
                                    <i class="bi bi-cart-plus me-1"></i>
                                    Add to Cart
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center m-0">
                    No books found.
                </div>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="pagination-wrap">
        {{ $books->links('vendor.pagination.custom') }}
    </div>

</div>

@endsection
