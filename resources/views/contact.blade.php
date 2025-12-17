@extends('layouts.main')

@section('title', 'Contact – Library')

@section('content')

<style>
:root{
    --latte-bg:#f6efe9;
    --latte-card:#fffaf6;
    --brown:#8b5e3c;
    --brown-dark:#6f4e37;
    --accent:#e8d6c5;
    --text-dark:#3b2a20;
    --text-soft:#7a5a46;
}

/* Wrapper */
.contact-wrapper{
    background:var(--latte-card);
    border-radius:28px;
    padding:48px;
    box-shadow:0 20px 50px rgba(0,0,0,.06);
}

/* Grid */
.contact-grid{
    display:grid;
    grid-template-columns:1.2fr .8fr;
    gap:50px;
}

/* LEFT FORM */
.contact-title{
    font-size:2.4rem;
    font-weight:800;
    color:var(--text-dark);
    margin-bottom:30px;
}

.contact-form label{
    font-size:.9rem;
    font-weight:600;
    color:var(--text-soft);
}

.contact-form .form-control{
    border:none;
    border-bottom:1.5px solid #cdb8a6;
    border-radius:0;
    background:transparent;
    padding-left:0;
    padding-right:0;
    color:var(--text-dark);
}

.contact-form .form-control:focus{
    box-shadow:none;
    border-color:var(--brown);
}

.contact-btn{
    margin-top:24px;
    background:#000;
    color:#fff;
    border:none;
    border-radius:999px;
    padding:12px 30px;
    font-weight:600;
}

/* RIGHT INFO */
.contact-info{
    border-left:1px solid #e0d6cc;
    padding-left:36px;
}

.info-block{
    margin-bottom:24px;
}

.info-title{
    font-weight:700;
    color:var(--text-dark);
}

.info-text{
    color:var(--text-soft);
    font-size:.95rem;
}

/* Social */
.socials{
    display:flex;
    gap:14px;
    margin-top:10px;
}

.socials a{
    color:#000;
    font-size:1.1rem;
}

/* IMAGE */
.contact-image{
    margin-top:40px;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 18px 40px rgba(0,0,0,.12);
}

.contact-image img{
    width:100%;
    height:260px;
    object-fit:cover;
}

/* Responsive */
@media(max-width:992px){
    .contact-grid{
        grid-template-columns:1fr;
    }
    .contact-info{
        border-left:none;
        padding-left:0;
        margin-top:30px;
    }
}
</style>

<div class="contact-wrapper">

    <div class="contact-grid">

        {{-- LEFT --}}
        <div>
            <h1 class="contact-title">Contact Us Page</h1>

            <form class="contact-form">
                <div class="mb-4">
                    <label>Full Name</label>
                    <input type="text" class="form-control">
                </div>

                <div class="mb-4">
                    <label>E-mail</label>
                    <input type="email" class="form-control">
                </div>

                <div class="mb-4">
                    <label>Message</label>
                    <textarea rows="4" class="form-control"></textarea>
                </div>

                <button class="contact-btn">
                    Contact Us
                </button>
            </form>
        </div>

        {{-- RIGHT --}}
        <div class="contact-info">
            <div class="info-block">
                <div class="info-title">Contact</div>
                <div class="info-text">support@skillsetlibrary.com</div>
            </div>

            <div class="info-block">
                <div class="info-title">Based in</div>
                <div class="info-text">Online Library Platform</div>
            </div>

            <div class="info-block">
                <div class="info-title">Follow us</div>
                <div class="socials">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
        </div>

    </div>

    {{-- IMAGE --}}
    <div class="contact-image">
        <img src="{{ asset('images/library.jpg') }}" alt="Contact Image">
    </div>

</div>

@endsection
