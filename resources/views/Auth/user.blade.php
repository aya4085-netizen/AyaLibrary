<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
:root{
    --latte-bg: #f6efe9;
    --latte-card: rgba(255,250,246,.55);
    --brown-main: #8b5e3c;
    --brown-dark: #73492f;
    --accent: #e8d6c5;
    --text-dark: #5c3b28;
    --text-soft: #7a5a46;
}

body{
    background:
        linear-gradient(135deg, rgba(232,214,197,.55), rgba(246,239,233,.85)),
        url("/images/library.jpg") center/cover no-repeat;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
    font-family: 'Poppins', sans-serif;
}

/* Glass Card */
.auth-box{
    width: 900px;
    max-width: 95%;
    background: var(--latte-card);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border-radius: 28px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
    border: 1px solid rgba(139,94,60,.18);
}

.auth-left{
    flex: 1;
    padding: 60px 50px;
}

.auth-left h2{
    font-weight: 700;
    text-align: center;
    color: var(--text-dark);
    margin-bottom: 30px;
}

.auth-left label{
    color: var(--text-soft);
    font-weight: 500;
}

.auth-left .form-control{
    border: none;
    border-bottom: 2px solid var(--brown-main);
    border-radius: 0;
    background: transparent;
    color: var(--text-dark);
}

.auth-left .form-control:focus{
    box-shadow: none;
    border-color: var(--brown-dark);
}

.auth-left .input-group-text{
    background: transparent;
    border: 0;
    color: var(--brown-main);
}

/* Latte Button */
.btn-latte{
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, var(--brown-main), var(--brown-dark));
    border-radius: 24px;
    border: none;
    font-weight: 600;
    color: #fff;
    margin-top: 20px;
}
.btn-latte:hover{
    filter: brightness(.95);
    transform: translateY(-1px);
}

/* Right Image */
.auth-right{
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(139,94,60,.25), rgba(232,214,197,.45));
}
.auth-right img{
    width: 85%;
    border-radius: 26px;
}

a{
    color: var(--brown-main);
    font-weight: 600;
    text-decoration: none;
}
a:hover{
    color: var(--brown-dark);
}
</style>
</head>

<body>

<div class="auth-box">
    <div class="auth-left">
        <h2>Login</h2>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('user.login.submit') }}" method="POST">
            @csrf

            <label>Email</label>
            <div class="input-group mb-3">
                <input name="email" type="email" class="form-control" required>
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            </div>

            <label>Password</label>
            <div class="input-group mb-3">
                <input name="password" type="password" class="form-control" required>
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
            </div>

            <button class="btn btn-latte">Login</button>

            <p class="text-center mt-3">
                Don’t have account?
                <a href="{{ route('user.register') }}">Create one</a>
            </p>
        </form>
    </div>

    <div class="auth-right">
        <img src="/images/library.jpg" alt="Login Illustration">
    </div>
</div>

</body>
</html>
