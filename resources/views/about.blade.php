@extends('layouts.main')

@section('title', 'About – Library')

@section('content')

<style>
:root{
    --latte-bg:#f6efe9;
    --latte-card:#fffaf6;
    --brown:#8b5e3c;
    --brown-dark:#6f4e37;
    --accent:#e8d6c5;
    --text-dark:#5c3b28;
    --text-soft:#7a5a46;
}

.about-wrapper{
    background:#ffffff;
    border-radius:28px;
    padding:48px;
    box-shadow:0 20px 50px rgba(0,0,0,.06);
}

.about-grid{
    display:grid;
    grid-template-columns:1.1fr 1fr;
    gap:50px;
    align-items:center;
}

/* LEFT SIDE */
.about-images{
    position:relative;
}

.about-img{
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 18px 40px rgba(0,0,0,.1);
    background:var(--accent);
}

.about-img img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

.img-big{
    height:260px;
}

.img-small{
    width:180px;
    height:180px;
    position:absolute;
    bottom:-30px;
    right:-20px;
}

/* stats */
.about-stats{
    position:absolute;
    top:-20px;
    left:-20px;
    background:var(--latte-card);
    border-radius:18px;
    padding:14px 18px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    border:1px solid rgba(139,94,60,.15);
}

.about-stats h4{
    margin:0;
    font-weight:800;
    color:var(--brown);
}

.about-stats small{
    color:var(--text-soft);
}

/* RIGHT SIDE */
.about-kicker{
    letter-spacing:.25em;
    font-size:.8rem;
    font-weight:700;
    color:var(--brown);
    margin-bottom:12px;
}

.about-title{
    font-size:2rem;
    font-weight:800;
    color:var(--text-dark);
    margin-bottom:16px;
}

.about-text{
    color:var(--text-soft);
    line-height:1.7;
    margin-bottom:18px;
}

.about-btn{
    background:linear-gradient(135deg,var(--brown),var(--brown-dark));
    color:#fff;
    border:none;
    border-radius:999px;
    padding:12px 28px;
    font-weight:700;
    box-shadow:0 12px 28px rgba(111,78,55,.3);
    text-decoration:none;
    display:inline-block;
}

.about-btn:hover{
    filter:brightness(.95);
    color:#fff;
}

/* responsive */
@media(max-width:992px){
    .about-grid{
        grid-template-columns:1fr;
    }
    .img-small{
        position:static;
        margin-top:20px;
        width:100%;
        height:200px;
    }
}
</style>

<div class="about-wrapper">
    <div class="about-grid">

        {{-- LEFT (IMAGES) --}}
        <div class="about-images">

            <div class="about-stats">
                <h4>50+</h4>
                <small>Books & Readers</small>
            </div>

            <div class="about-img img-big">
                <img src="{{ asset('images/about2.jpg') }}" alt="Library">
            </div>

            <div class="about-img img-small">
                <img src="{{ asset('images/about.jpg') }}" alt="Books">
            </div>

        </div>

        {{-- RIGHT (TEXT) --}}
        <div>
            <div class="about-kicker">A BIT</div>

            <h2 class="about-title">About SkillSet Library</h2>

            <p class="about-text">
                SkillSet Library is a modern digital library platform created to help
                users browse, discover, and organize books with ease.
            </p>

            <p class="about-text">
                The system is designed with a calm Latte-inspired interface and can
                grow into a full e-commerce solution with user accounts, carts,
                orders, and administrative management.
            </p>

            <a href="{{ route('user.books.index') }}" class="about-btn">
                Explore More
            </a>
        </div>

    </div>
</div>

@endsection
