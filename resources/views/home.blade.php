@extends('layouts.main')

@section('title', 'Home – Library')

@section('content')

<style>
:root{
    --latte-bg: #f6efe9;
    --latte-card: #fffaf6;
    --brown-main: #8b5e3c;
    --brown-soft: #c8a27c;
    --accent: #e8d6c5;
    --text-dark: #5c3b28;
    --text-soft: #7a5a46;
}

/* ===== Hero ===== */
.hero-card {
    background: var(--latte-bg);
    border-radius: 28px;
    padding: 40px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.06);
    margin-bottom: 40px;
}

.hero-card .badge {
    background: var(--accent);
    color: var(--brown-main);
    padding: 8px 16px;
    border-radius: 20px;
    font-weight: 500;
}

.hero-title {
    font-size: 32px;
    font-weight: 600;
    color: var(--text-dark);
    margin-top: 10px;
}

.hero-text {
    color: var(--text-soft);
    margin: 14px 0 24px;
    line-height: 1.6;
}

.btn-latte {
    background: var(--brown-main);
    color: #fff;
    border-radius: 22px;
    padding: 10px 26px;
    border: none;
}

.btn-latte:hover {
    background: #73492f;
    color: #fff;
}

/* ===== Hero Image ===== */
.image-placeholder {
    height: 220px;
    background: var(--accent);
    border-radius: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--brown-main);
    font-weight: 500;
}

/* ===== Section Title ===== */
.section-title {
    color: var(--text-dark);
    font-weight: 600;
    margin-bottom: 25px;
}

/* ===== Book Card ===== */
.book-card {
    background: var(--latte-card);
    border-radius: 24px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.05);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.book-card:hover {
    transform: translateY(-6px);
}

.book-image {
    height: 160px;
    background: #f0e1d2;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--brown-main);
    font-weight: 500;
}

.book-card .card-body {
    padding: 18px;
}

.book-title {
    color: var(--text-dark);
    font-weight: 600;
    margin-bottom: 6px;
}

.book-desc {
    font-size: 14px;
    color: var(--text-soft);
    margin-bottom: 14px;
}

.book-price {
    color: var(--brown-main);
    font-weight: bold;
}

/* ===== Buttons ===== */
.btn-outline-latte {
    border: 1px solid var(--brown-main);
    color: var(--brown-main);
    border-radius: 18px;
}

.btn-outline-latte:hover {
    background: var(--brown-main);
    color: #fff;
}
</style>

{{-- ===== Hero Section ===== --}}
<div class="hero-card">
    <div class="row align-items-center">
        <div class="col-md-6">
            
            <h2 class="hero-title">Join Our Book Library</h2>
            <p class="hero-text">
                Discover inspiring books, improve your mindset, and enjoy a calm reading experience.
            </p>
            <button class="btn btn-latte" > <a href="{{ route('user.books.index') }}" class="btn btn-latte">
    Explore Books
</a>
</button>
        </div>

        <div class="col-md-6 text-end">
            {{-- ضعي الصورة لاحقًا --}}
            <div class="image-placeholder">
            
                <img src="{{ asset('images/home.jpg') }}"
     class="img-fluid"
     style="border-radius:20px; max-height:250px;">

            </div>
        </div>
    </div>
</div>

{{-- ===== Popular Books ===== --}}
<h5 class="section-title">Popular Books</h5>

<div class="row g-4">
@foreach ([
    ['title'=>'Design Basics',     'img'=>'book1.jpg'],
    ['title'=>'Productivity',      'img'=>'book2.jpg'],
    ['title'=>'Self Growth',       'img'=>'book3.jpg'],
    ['title'=>'Daily Mindset',     'img'=>'book4.jpg'],
    ['title'=>'Creative Thinking','img'=>'book5.jpg'],
    ['title'=>'Focus Power',       'img'=>'book6.jpg'],
    ['title'=>'Positive Habits',   'img'=>'book7.jpg'],
    ['title'=>'Time Management',   'img'=>'book8.jpg'],
    ['title'=>'Leadership Skills','img'=>'book9.jpg'],
    ['title'=>'Mental Wellness',   'img'=>'book10.jpg'],
] as $book)
    <div class="col-md-3">
        <div class="book-card">
            <div class="book-image">
                <img src="{{ asset('images/'.$book['img']) }}"
                     class="w-100"
                     style="height:160px; object-fit:cover;">
            </div>

            <div class="card-body">
                <h6 class="book-title">{{ $book['title'] }}</h6>
                <p class="book-desc">Short calm description about the book.</p>
            </div>
        </div>
    </div>
@endforeach
</div>



@endsection
