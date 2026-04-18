<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>VaxCare - Secure & Smart Vaccination Management</title>
        
        <!-- Google Fonts: Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
        
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <style>
            :root {
                --primary: #4F46E5;
                --secondary: #06B6D4;
                --dark: #0F172A;
                --light: #F8FAFC;
            }

            body {
                font-family: 'Inter', sans-serif;
                background-color: var(--dark);
                color: var(--light);
                margin: 0;
                padding: 0;
                overflow-x: hidden;
            }

            /* Animated Gradient Background */
            .hero-section {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                background: linear-gradient(-45deg, #0F172A, #1E1B4B, #312E81, #083344);
                background-size: 400% 400%;
                animation: gradientBG 15s ease infinite;
                position: relative;
                z-index: 1;
            }

            @keyframes gradientBG {
                0% { background-position: 0% 50%; }
                50% { background-position: 100% 50%; }
                100% { background-position: 0% 50%; }
            }

            /* Glassmorphism Navigation */
            .navbar-glass {
                background: rgba(15, 23, 42, 0.4);
                backdrop-filter: blur(12px);
                -webkit-backdrop-filter: blur(12px);
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                transition: all 0.3s ease;
            }
            .navbar-brand {
                font-weight: 800;
                letter-spacing: -0.5px;
                background: linear-gradient(to right, #38BDF8, #818CF8);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                font-size: 1.5rem;
            }
            
            /* Enhanced Buttons */
            .btn-glass {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                color: white;
                border-radius: 50px;
                padding: 0.6rem 1.5rem;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            .btn-glass:hover {
                background: rgba(255, 255, 255, 0.2);
                transform: translateY(-2px);
                color: white;
            }
            .btn-gradient {
                background: linear-gradient(135deg, var(--primary), var(--secondary));
                border: none;
                color: white;
                border-radius: 50px;
                padding: 0.8rem 2rem;
                font-weight: 600;
                box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4);
                transition: all 0.3s ease;
            }
            .btn-gradient:hover {
                transform: translateY(-3px) scale(1.02);
                box-shadow: 0 20px 25px -5px rgba(79, 70, 229, 0.5);
                color: white;
            }

            /* Floating Orbs */
            .orb {
                position: absolute;
                border-radius: 50%;
                filter: blur(80px);
                z-index: -1;
                animation: float 10s infinite ease-in-out alternate;
            }
            .orb-1 {
                top: 20%;
                left: 10%;
                width: 300px;
                height: 300px;
                background: rgba(79, 70, 229, 0.4);
                animation-delay: 0s;
            }
            .orb-2 {
                bottom: 10%;
                right: 10%;
                width: 400px;
                height: 400px;
                background: rgba(6, 182, 212, 0.3);
                animation-delay: -5s;
            }

            @keyframes float {
                0% { transform: translateY(0) scale(1); }
                100% { transform: translateY(-50px) scale(1.1); }
            }

            /* Content Styling */
            .hero-content {
                flex-grow: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                text-align: center;
            }
            .display-title {
                font-size: 4.5rem;
                font-weight: 800;
                line-height: 1.1;
                margin-bottom: 1.5rem;
                letter-spacing: -2px;
                animation: fadeInUp 1s ease 0.2s both;
            }
            .subtitle {
                font-size: 1.25rem;
                color: #94A3B8;
                font-weight: 300;
                max-width: 600px;
                margin: 0 auto 2.5rem auto;
                animation: fadeInUp 1s ease 0.4s both;
            }
            .cta-group {
                animation: fadeInUp 1s ease 0.6s both;
                display: flex;
                gap: 15px;
                justify-content: center;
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

            /* Feature Cards */
            .glass-card {
                background: rgba(255, 255, 255, 0.05);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border: 1px solid rgba(255, 255, 255, 0.1);
                border-radius: 20px;
                padding: 2rem;
                transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                height: 100%;
            }
            .glass-card:hover {
                transform: translateY(-10px);
                background: rgba(255, 255, 255, 0.08);
                border-color: rgba(255, 255, 255, 0.3);
            }
            .icon-wrapper {
                width: 60px;
                height: 60px;
                border-radius: 15px;
                background: linear-gradient(135deg, rgba(79, 70, 229, 0.2), rgba(6, 182, 212, 0.2));
                display: flex;
                align-items: center;
                justify-content: center;
                margin-bottom: 1.5rem;
                border: 1px solid rgba(255, 255, 255, 0.1);
            }
            .icon-wrapper svg {
                width: 28px;
                height: 28px;
                stroke: #38BDF8;
            }

            @media (max-width: 768px) {
                .display-title { font-size: 3rem; letter-spacing: -1px; }
                .hero-section { padding-bottom: 3rem; }
            }
        </style>
    </head>
    <body>
        <div class="hero-section">
            <!-- Decorative Orbs -->
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>

            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-dark navbar-glass fixed-top">
                <div class="container">
                    <a class="navbar-brand" href="/">VaxCare</a>
                    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <!-- Optional Navigation links -->
                        </ul>
                        <div class="d-flex align-items-center gap-3">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn-gradient text-decoration-none">Go to Dashboard</a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-glass text-decoration-none">Sign In</a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="btn-gradient text-decoration-none">Register Child</a>
                                    @endif
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container hero-content mt-5 pt-5">
                <div class="row w-100 justify-content-center">
                    <div class="col-lg-8">
                        <h1 class="display-title">
                            Protect the Future.<br>
                            <span style="color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,0.8);">One Vaccine at a Time.</span>
                        </h1>
                        <p class="subtitle">
                            An intelligent, beautifully designed system separating Admin controls and Parent tracking. Never miss a dose. AI-calculated schedules and direct hospital booking capabilities.
                        </p>
                        
                        <div class="cta-group mb-5">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn btn-gradient btn-lg">Access Dashboard</a>
                                @else
                                    <a href="{{ route('register') }}" class="btn btn-gradient btn-lg">Get Started Free</a>
                                    <a href="{{ route('login') }}" class="btn btn-glass btn-lg">Admin Login</a>
                                @endauth
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="container pb-5">
                <div class="row g-4 justify-content-center" style="animation: fadeInUp 1s ease 0.8s both;">
                    <!-- Feature 1 -->
                    <div class="col-md-4">
                        <div class="glass-card">
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="mb-3 fw-bold">Smart Reminders</h4>
                            <p class="text-secondary mb-0" style="color: #94A3B8!important;">Intelligent scheduling tells parents exactly when the next dose is due based on chronological milestones.</p>
                        </div>
                    </div>
                    <!-- Feature 2 -->
                    <div class="col-md-4">
                        <div class="glass-card">
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <h4 class="mb-3 fw-bold">Direct Hospital Booking</h4>
                            <p class="text-secondary mb-0" style="color: #94A3B8!important;">Parents can browse authorized hospitals and request a vaccination appointment without waiting loops.</p>
                        </div>
                    </div>
                    <!-- Feature 3 -->
                    <div class="col-md-4">
                        <div class="glass-card">
                            <div class="icon-wrapper">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <h4 class="mb-3 fw-bold">Admin Analytics</h4>
                            <p class="text-secondary mb-0" style="color: #94A3B8!important;">Total centralized control covering dynamic approval workflows, comprehensive overviews, and data tracking.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
