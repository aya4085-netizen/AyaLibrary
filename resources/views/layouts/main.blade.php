<!-- resources/views/layout/main.blade.php -->
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --purple-50: #fff5f5ff;
            --purple-100: #ffe8e8ff;
            --purple-200: #ffd5d5ff;
            --purple-300: #feb4b4ff;
            --purple-400: #fc8484ff;
            --purple-500: #5d2020ff;
            --purple-600: #801c1cff;
            --purple-700: #6d1212ff;
            --purple-800: #6d1515ff;
            --purple-900: #470f0fff;

            --amethyst: #f65c5cff;
            --lavender: #fa8b8bff;
            --orchid: #ef4646ff;
            --violet: #a92424ff;
            --mauve: #d32626ff;

            --neutral-50: #FAFAFB;
            --neutral-100: #F5F6F8;
            --neutral-200: #EBEDF0;
            --neutral-300: #E0E4EA;
            --neutral-400: #C9CED8;
            --neutral-500: #A1A8B9;
            --neutral-600: #7A8499;
            --neutral-700: #5A6478;
            --neutral-800: #3A4257;
            --neutral-900: #1A2236;

            --dark-primary: #8f2e2eff;
            --dark-surface: #0F0B1D;
            --dark-card: #1A1530;
            --dark-border: #482627ff;
            --dark-accent: #f65c5cff;

            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-dark: rgba(26, 21, 48, 0.85);
            --glass-border: rgba(168, 85, 247, 0.15);
            --glass-shadow: 0 8px 32px rgba(168, 85, 247, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #fff5f5ff 0%, #ffe8e8ff 100%);
            color: var(--neutral-900);
            line-height: 1.6;
            min-height: 100vh;
            overflow-x: hidden;
        }

       body.dark-theme{
    /* Dark Latte */
    background: linear-gradient(135deg, #2a1e17 0%, #1b1410 100%);
    color: #f6efe9;
}

/* نصوص عامة في الوضع الداكن */
body.dark-theme .hero-title,
body.dark-theme .hero-subtitle,
body.dark-theme .nav-purple,
body.dark-theme .hero-kicker{
    color: #c44e4ed7 !important;
}


        /* NAVBAR */
        .purple-nav {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--glass-border);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--glass-shadow);
        }

       .dark-theme .purple-nav{
    background: rgba(27,20,16,.75);
    border-bottom: 1px solid rgba(232,214,197,.18);
}


        .brand-logo-purple {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.75rem;
            background: linear-gradient(135deg, var(--purple-600) 0%, var(--orchid) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0;
            letter-spacing: -0.5px;
        }

        .brand-logo-purple i {
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--purple-600) 0%, var(--orchid) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-purple {
            color: var(--neutral-700);
            font-weight: 500;
            font-size: 0.95rem;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            position: relative;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0.75rem;
            margin: 0 0.25rem;
        }

        .nav-purple:hover {
            color: var(--purple-700);
            background: rgba(247, 85, 85, 0.1);
            transform: translateY(-1px);
        }

        .dark-theme .nav-purple { color: #d9298aff; }

        .dark-theme .nav-purple:hover {
            color: var(--dark-primary);
            background: rgba(247, 85, 85, 0.15);
        }

        .nav-purple.active {
            background: linear-gradient(135deg, var(--purple-600) 0%, var(--purple-700) 100%);
            color: white;
            box-shadow: 0 4px 20px rgba(247, 85, 85, 0.25);
        }

        .profile-purple {
            background: linear-gradient(135deg, var(--purple-500) 0%, var(--purple-600) 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(247, 85, 85, 0.3);
        }

        .profile-purple:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(247, 85, 85, 0.4);
            background: linear-gradient(135deg, var(--purple-600) 0%, var(--purple-700) 100%);
        }

        .profile-purple i { font-size: 1.25rem; }

        .theme-toggle-purple {
            background: linear-gradient(135deg, var(--purple-400) 0%, var(--amethyst) 100%);
            border: none;
            width: 56px;
            height: 56px;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(246, 92, 92, 0.3);
        }

        .theme-toggle-purple:hover {
            transform: translateY(-2px) rotate(15deg);
            box-shadow: 0 8px 25px rgba(246, 92, 92, 0.4);
        }

        /* HERO SECTION */
        .hero-section {
            background: radial-gradient(circle at top right, #ffe0e0ff 0, transparent 45%),
                        radial-gradient(circle at top left, #ffe7e7ff 0, transparent 40%),
                        linear-gradient(135deg, #ffffff 0%, #ffededff 50%, #fff3f3ff 100%);
            padding: 3rem 2rem 2rem;
        }

        .hero-inner {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            gap: 3rem;
        }

        .hero-text { flex: 1; }

        .hero-kicker {
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            color: var(--purple-500);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .hero-title {
            font-size: 2.4rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
            color: var(--neutral-900);
        }

        .hero-title span { color: var(--purple-600); }

        .hero-subtitle {
            font-size: 0.98rem;
            color: var(--neutral-700);
            max-width: 420px;
            margin-bottom: 1.5rem;
        }

        .hero-badge-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .hero-badge {
            font-size: 0.8rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            background: rgba(247, 85, 85, 0.08);
            color: var(--purple-700);
            font-weight: 500;
        }

        .hero-image { flex: 1; display: flex; justify-content: center; }

        .hero-image-inner {
            position: relative;
            max-width: 420px;
            width: 100%;
        }

        .hero-image-inner::before {
            content: '';
            position: absolute;
            inset: 10%;
            background: radial-gradient(circle at top, rgba(247, 85, 85, 0.22), transparent 60%);
            filter: blur(8px);
            z-index: 0;
        }

        .hero-image-inner img {
            position: relative;
            z-index: 1;
            width: 100%;
            height: auto;
            display: block;
            border-radius: 1.5rem;
            box-shadow: 0 24px 50px rgba(135, 28, 28, 0.25);
        }

        .hero-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 999px;
            padding: 0.7rem 1.4rem;
            background: linear-gradient(135deg, var(--purple-500), var(--purple-700));
            color: #fff;
            font-size: 0.9rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(247, 85, 85, 0.35);
        }

        .hero-cta i { font-size: 1rem; }

        /* MAIN CONTENT WRAPPER */
        .purple-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem 2rem 3rem;
        }

        @media (max-width: 992px) {
            .hero-inner { flex-direction: column-reverse; text-align: center; }
            .hero-subtitle { margin-left: auto; margin-right: auto; }
        }

        @media (max-width: 768px) {
            .purple-container { padding: 1.5rem 1rem 2.5rem; }
            .nav-purple { padding: 0.5rem 1rem; margin: 0.25rem; }
        }
        /* ===== BROWN THEME PAGINATION ===== */
.pagination-wrap{
    display: flex;
    justify-content: center;
    margin: 24px 0;
}

/* container */
.pagination{
    display: inline-flex;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 16px;
    background: #f7f3ef; /* خلفية قهوية فاتحة */
    border: 1px solid #e0d6cc;
    box-shadow: 0 8px 18px rgba(92, 64, 51, 0.12);
}

/* items */
.pagination .page-item{
    margin: 0;
}

/* links */
.pagination .page-link{
    min-width: 36px;
    height: 36px;
    padding: 0 10px;
    border-radius: 10px;
    border: 1px solid #d8cbbf;
    background: #ffffff;
    color: #5c4033; /* بني غامق */
    font-weight: 600;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .2s ease;
}

/* hover */
.pagination .page-link:hover{
    background: #ede4db;
    border-color: #c9b8a8;
    transform: translateY(-1px);
}

/* active page */
.pagination .page-item.active .page-link{
    background: linear-gradient(135deg, #8b5e3c, #6f4e37);
    color: #fff;
    border-color: transparent;
    box-shadow: 0 6px 14px rgba(111, 78, 55, 0.35);
}

/* disabled */
.pagination .page-item.disabled .page-link{
    opacity: .45;
    pointer-events: none;
    background: #f1ebe6;
}

/* arrows (Previous / Next) */
.pagination .page-link[rel="prev"],
.pagination .page-link[rel="next"]{
    font-size: 1.1rem;
    font-weight: 700;
    padding: 0 12px;
}

/* mobile */
@media (max-width: 576px){
    .pagination{
        gap: 6px;
        padding: 6px 10px;
        border-radius: 14px;
    }

    .pagination .page-link{
        min-width: 32px;
        height: 32px;
        font-size: 0.85rem;
        border-radius: 8px;
    }
    
}
/* ===== FOOTER ===== */
.site-footer{
    margin-top:60px;
    background: rgba(255,255,255,.65);
    backdrop-filter: blur(12px);
    border-top: 1px solid rgba(139,94,60,.15);
    padding: 28px 16px;
}

.dark-theme .site-footer{
    background: rgba(27,20,16,.75);
    border-top: 1px solid rgba(232,214,197,.18);
}

.footer-inner{
    max-width:1400px;
    margin:0 auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:20px;
    flex-wrap:wrap;
}

.footer-brand{
    font-weight:700;
    font-size:1rem;
    color:#8b5e3c;
}

.dark-theme .footer-brand{
    color:#e8d6c5;
}

.footer-copy{
    font-size:.9rem;
    color:#7a5a46;
}

.dark-theme .footer-copy{
    color:#cbb7a3;
}

.footer-social{
    display:flex;
    gap:14px;
}

.footer-social a{
    color:#6f4e37;
    font-size:1.1rem;
    transition:.2s ease;
}

.footer-social a:hover{
    color:#8b5e3c;
    transform:translateY(-2px);
}

.dark-theme .footer-social a{
    color:#e8d6c5;
}


    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg purple-nav">
    <div class="container-fluid px-4">
        <a class="navbar-brand brand-logo-purple" href="/">
            <i class="bi bi-book-half"></i>
            <span>Library</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list text-purple"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                {{-- Browse Books --}}
                <li class="nav-item">
                    <a class="nav-purple {{ request()->is('user/books') ? 'active' : '' }}"
                       href="{{ route('user.books.index') }}">
                        <i class="bi bi-book me-2"></i>
                        Browse Books
                    </a>
                </li>

                {{-- ✅ Cart --}}
                <li class="nav-item">
                    <a class="nav-purple {{ request()->is('cart') ? 'active' : '' }}"
                       href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3 me-2"></i>
                        Cart
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-purple {{ request()->is('about') ? 'active' : '' }}" href="/about">
                        <i class="bi bi-info-circle me-2"></i>
                        About
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-purple {{ request()->is('contact') ? 'active' : '' }}" href="/contact">
                        <i class="bi bi-envelope me-2"></i>
                        Contact
                    </a>
                </li>
            </ul>

            <div class="dropdown">
                <button class="btn profile-purple dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    <span>Account</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end p-2 border-0 shadow-lg"
                    style="background: white; border: 1px solid var(--purple-200);">

                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-3 px-4 rounded"
                           href="{{ route('user.login') }}">
                            <i class="bi bi-box-arrow-in-right purple-accent"></i>
                            <span class="purple-accent">Sign In</span>
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2 py-3 px-4 rounded"
                           href="{{ route('user.register') }}">
                            <i class="bi bi-person-plus purple-accent"></i>
                            <span class="purple-accent">Create Account</span>
                        </a>
                    </li>

                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item d-flex align-items-center gap-2 py-3 px-4 rounded"
                                    style="width:100%; border:none; background:none;">
                                <i class="bi bi-box-arrow-left purple-accent"></i>
                                <span class="purple-accent">Logout</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <button class="theme-toggle-purple" id="theme-toggle">
                <i class="bi bi-moon-stars"></i>
            </button>
        </div>
    </div>
</nav>

{{-- HERO (نظهره مثلاً في صفحة الكتب فقط) --}}
@if(request()->is('user/books'))
<section class="hero-section">
    <div class="hero-inner">
        <div class="hero-text">
            <div class="hero-kicker">Online Library</div>
            <h1 class="hero-title">
                Start learning <span>anytime</span><br>
                with Our  library
            </h1>
            <p class="hero-subtitle">
                Browse textbooks, stories, and references in one place.
                Search, discover, and keep track of the books you love.
            </p>

            <div class="hero-badge-row">
                <span class="hero-badge">✓ School Collections</span>
                <span class="hero-badge">✓ Easy Search</span>
                <span class="hero-badge">✓ Student Friendly</span>
            </div>

            <button class="hero-cta" type="button">
                <i class="bi bi-search"></i>
                Browse books now
            </button>
        </div>

        <div class="hero-image">
            <div class="hero-image-inner">
                <img src="{{ asset('images/library.jpg') }}" alt="Library Illustration" class="img-fluid">
            </div>
        </div>
    </div>
</section>
@endif

<div class="purple-container">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const themeToggle = document.getElementById('theme-toggle');
    const themeIcon = themeToggle.querySelector('i');

    themeToggle.addEventListener('click', function() {
        document.body.classList.toggle('dark-theme');

        if (document.body.classList.contains('dark-theme')) {
            themeIcon.className = 'bi bi-sun';
            themeToggle.style.background = 'linear-gradient(135deg, var(--orchid) 0%, var(--mauve) 100%)';
        } else {
            themeIcon.className = 'bi bi-moon-stars';
            themeToggle.style.background = 'linear-gradient(135deg, var(--purple-400) 0%, var(--amethyst) 100%)';
        }
    });
</script>
<footer class="site-footer">
    <div class="footer-inner">

        <div class="footer-brand">
            <i class="bi bi-book-half me-1"></i>
            SkillSet Library
        </div>

        <div class="footer-copy">
            © {{ date('Y') }} Aya Elshikhi. All rights reserved.
        </div>

        <div class="footer-social">
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-twitter-x"></i></a>
        </div>

    </div>
</footer>

</body>
</html>
