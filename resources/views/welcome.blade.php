<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'SI KORBAN BANJIR SUMUT') }}</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
    <title>Sistem Inventory Masjid</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0f766e 0%, #115e59 50%, #134e4a 100%);
            background-attachment: fixed;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Animated background particles */
        body::before {
            content: '';
            position: fixed;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 20%, rgba(255, 255, 255, 0.06) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            z-index: 0;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(120deg); }
            66% { transform: translate(-20px, 20px) rotate(240deg); }
        }
        
        .container {
            position: relative;
            z-index: 1;
            width: 90%;
            max-width: 1200px;
            padding: 2rem;
        }
        
        /* Glassmorphism card */
        .card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 3rem;
            box-shadow: 
                0 8px 32px 0 rgba(15, 118, 110, 0.3),
                inset 0 0 0 1px rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.15);
            animation: fadeInUp 0.8s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
            animation: glow 3s ease-in-out infinite;
        }

        @keyframes glow {
            0%, 100% { 
                box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
                transform: scale(1);
            }
            50% { 
                box-shadow: 0 6px 25px rgba(251, 191, 36, 0.5);
                transform: scale(1.05);
            }
        }
        
        .nav {
            display: flex;
            gap: 1rem;
        }
        
        /* Buttons */
        .btn {
            padding: 0.75rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(15, 118, 110, 0.4);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(15, 118, 110, 0.6);
            background: linear-gradient(135deg, #115e59 0%, #134e4a 100%);
        }
        
        .btn-outline {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }
        
        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }
        
        /* Main content */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        
        .content-left h1 {
            font-size: 3.2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
        }
        
        .gradient-text {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .content-left p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.15rem;
            line-height: 1.8;
            margin-bottom: 2rem;
        }
        
        .features {
            display: grid;
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .feature-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 15px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .feature-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
            border-color: rgba(251, 191, 36, 0.3);
        }
        
        .feature-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            flex-shrink: 0;
            box-shadow: 0 4px 15px rgba(15, 118, 110, 0.3);
        }
        
        .feature-text h3 {
            color: white;
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
            font-weight: 600;
        }
        
        .feature-text p {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
            margin: 0;
        }
        
        /* Right side illustration */
        .content-right {
            position: relative;
        }
        
        .illustration {
            position: relative;
            width: 100%;
            height: 500px;
        }
        
        .floating-card {
            position: absolute;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 8px 32px 0 rgba(15, 118, 110, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.15);
            animation: floatCard 6s ease-in-out infinite;
        }
        
        @keyframes floatCard {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .floating-card:nth-child(1) {
            top: 0%;
            left: 0%;
            animation-delay: 0s;
        }
        
        .floating-card:nth-child(2) {
            top: 30%;
            right: 5%;
            left: 35%;
            animation-delay: 1s;
        }
        
        .floating-card:nth-child(3) {
            bottom: 0%;
            left: 5%;
            animation-delay: 2s;
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
        }
        
        .floating-card h4 {
            color: white;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        
        .floating-card p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            margin: 0;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            color: #fbbf24;
            margin-top: 0.5rem;
        }
        
        /* CTA Section */
        .cta-section {
            margin-top: 3rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* Islamic decoration */
        .islamic-decoration {
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            opacity: 0.1;
            pointer-events: none;
        }
        
        /* Responsive */
        @media (max-width: 968px) {
            .main-content {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
            
            .content-left h1 {
                font-size: 2.5rem;
            }
            
            .illustration {
                height: 400px;
            }
        }
        
        @media (max-width: 640px) {
            .card {
                padding: 2rem 1.5rem;
            }
            
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .content-left h1 {
                font-size: 2rem;
            }
            
            .content-left p {
                font-size: 1rem;
            }
            
            .nav {
                width: 100%;
            }
            
            .btn {
                flex: 1;
                text-align: center;
            }
            
            .illustration {
                height: 350px;
            }
            
            .floating-card {
                padding: 1.25rem;
            }

            .logo {
                font-size: 1.4rem;
            }

            .logo-icon {
                width: 40px;
                height: 40px;
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <!-- Header -->
            <div class="header">
                <div class="logo">
                    <div class="logo-icon">🕌</div>
                    <span>SISTEM INVENTORY MASJID</span>
                    </div>
                    
                    @if (Route::has('login'))
                        <nav class="nav">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline">
                                    Masuk
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-primary">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
            
            <!-- Main Content -->
            <div class="main-content">
                <div class="content-left">
                    <h1>
                        Kelola <span class="gradient-text">Inventaris Masjid</span> dengan Lebih Efisien
                    </h1>
                    <p>
                        Platform modern untuk mencatat dan mengelola barang masuk, barang keluar, serta inventaris masjid secara digital dan terintegrasi.
                    </p>
                    
                    <div class="features">
                        <div class="feature-item">
                            <div class="feature-icon">📦</div>
                            <div class="feature-text">
                                <h3>Pencatatan Barang</h3>
                                <p>Catat semua barang inventaris dengan detail lengkap</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">📥</div>
                            <div class="feature-text">
                                <h3>Barang Masuk & Keluar</h3>
                                <p>Monitor keluar masuk barang secara real-time</p>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">📊</div>
                            <div class="feature-text">
                                <h3>Laporan Otomatis</h3>
                                <p>Generate laporan inventaris dengan sekali klik</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="cta-section">
                        <a href="#" class="btn btn-primary">
                            Mulai Sekarang →
                        </a>
                        <a href="#" class="btn btn-outline">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                
                <div class="content-right">
                    <div class="illustration">
                        <div class="floating-card">
                            <div class="card-icon">📦</div>
                            <h4>Total Barang</h4>
                            <p>Inventaris terdaftar</p>
                            <div class="stat-number">250+</div>
                        </div>
                        
                        <div class="floating-card">
                            <div class="card-icon">📥</div>
                            <h4>Barang Masuk</h4>
                            <p>Bulan ini</p>
                            <div class="stat-number">42</div>
                        </div>

                        <div class="floating-card">
                            <div class="card-icon">📤</div>
                            <h4>Barang Keluar</h4>
                            <p>Bulan ini</p>
                            <div class="stat-number">28</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
        @endif
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>