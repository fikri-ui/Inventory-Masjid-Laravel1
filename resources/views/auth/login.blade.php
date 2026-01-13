<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Sistem Inventory Masjid') }}</title>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1f4037, #99f2c8);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at 20% 30%, rgba(255,255,255,.15), transparent 40%),
                radial-gradient(circle at 80% 70%, rgba(255,255,255,.12), transparent 40%);
            animation: float 18s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes float {
            0%,100% { transform: translate(0,0); }
            50% { transform: translate(-30px, 20px); }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 900px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(18px);
            border-radius: 28px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.25);
            overflow: hidden;
        }

        /* LEFT */
        .login-left {
            background: linear-gradient(135deg, rgba(31,64,55,.85), rgba(153,242,200,.85));
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
        }

        .logo-big {
            width: 110px;
            height: 110px;
            background: linear-gradient(135deg, #f7b733, #fc4a1a);
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 30px rgba(0,0,0,.3);
        }

        .login-left h2 {
            font-size: 1.9rem;
            font-weight: 700;
            margin-bottom: .75rem;
        }

        .login-left p {
            font-size: .95rem;
            opacity: .9;
            max-width: 300px;
        }

        .mini-features {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .mini {
            background: rgba(255,255,255,.2);
            border-radius: 14px;
            padding: .75rem 1rem;
            font-size: .8rem;
        }

        /* RIGHT */
        .login-right {
            background: rgba(255,255,255,.95);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 2rem;
        }

        .back-link {
            font-size: .9rem;
            color: #1f4037;
            text-decoration: none;
            display: inline-block;
            margin-bottom: .75rem;
        }

        .login-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #1f4037;
        }

        .login-header p {
            color: #718096;
            font-size: .95rem;
        }

        .form-group { margin-bottom: 1.4rem; }

        .form-label {
            display: block;
            font-size: .9rem;
            font-weight: 600;
            margin-bottom: .4rem;
            color: #2d3748;
        }

        .form-input {
            width: 100%;
            padding: .9rem 1rem;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            font-size: .95rem;
            transition: .3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #1f4037;
            box-shadow: 0 0 0 3px rgba(31,64,55,.15);
        }

        .is-invalid { border-color: #e53e3e; }

        .invalid-feedback {
            font-size: .8rem;
            color: #e53e3e;
            margin-top: .3rem;
            display: block;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }

        .btn-login {
            width: 100%;
            padding: 1rem;
            border-radius: 14px;
            border: none;
            font-weight: 600;
            font-size: 1rem;
            color: #fff;
            background: linear-gradient(135deg, #f7b733, #fc4a1a);
            cursor: pointer;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,.25);
        }

        .forgot, .register {
            text-align: center;
            font-size: .85rem;
            margin-top: 1rem;
        }

        .forgot a, .register a {
            color: #1f4037;
            font-weight: 600;
            text-decoration: none;
        }

        .register {
            border-top: 1px solid #e2e8f0;
            padding-top: 1rem;
            margin-top: 1.5rem;
            color: #718096;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 420px;
            }
            .login-left { display: none; }
            .login-right { padding: 2rem; }
        }
    </style>
</head>

<body>
<div class="login-container">

    <!-- LEFT -->
    <div class="login-left">
        <div class="logo-big">🕌</div>
        <h2>Inventory Masjid</h2>
        <p>Kelola barang, barang masuk, dan barang keluar dengan rapi dan transparan</p>

        <div class="mini-features">
            <div class="mini">📦 Rapi</div>
            <div class="mini">🔒 Aman</div>
            <div class="mini">📊 Tercatat</div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="login-right">
        <div class="login-header">
            <a href="{{ url('/') }}" class="back-link">← Kembali ke Beranda</a>
            <h1>Masuk</h1>
            <p>Gunakan akun Anda untuk mengakses sistem</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       class="form-input @error('email') is-invalid @enderror">
                @error('email')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       required
                       class="form-input @error('password') is-invalid @enderror">
                @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-check">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label>Ingat Saya</label>
            </div>

            <button type="submit" class="btn-login">Masuk</button>

            @if (Route::has('password.request'))
            <div class="forgot">
                <a href="{{ route('password.request') }}">Lupa Password?</a>
            </div>
            @endif

            @if (Route::has('register'))
            <div class="register">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar</a>
            </div>
            @endif
        </form>
    </div>
</div>
</body>
</html>
