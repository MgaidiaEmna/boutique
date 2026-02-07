<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - NovaWear Fashion</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Styles -->
    <style>
        :root {
            --primary: #FF6B8B;        /* Rose vif */
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;      /* Mauve moderne */
            --accent: #4ECDC4;         /* Turquoise */
            --gold: #FFD166;           /* Jaune doux */
            --dark: #2A2A2A;
            --light: #FFFFFF;
            --beige: #FFF8F0;
            --gray-200: #F0F0F0;
            --gray-600: #666666;
            --danger: #FF4757;
            --success: #4ECDC4;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.16);
            --radius: 12px;
            --radius-lg: 20px;
        }

        /* Dark mode variables */
        @media (prefers-color-scheme: dark) {
            :root {
                --primary: #FF8FA3;
                --primary-light: #33262A;
                --secondary: #B8A9B9;
                --accent: #6FE0D9;
                --gold: #FFDF80;
                --dark: #F5F5F7;
                --light: #121212;
                --beige: #1A1A1A;
                --gray-200: #2D2D2D;
                --gray-600: #A0A0A0;
                --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.25);
                --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.35);
                --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.45);
            }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
            transition: background 0.5s ease, color 0.5s ease;
        }

        /* Dark mode body background */
        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%);
            }
        }

        /* Abstract colorful shapes */
        .color-shapes {
            position: fixed;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
            filter: blur(40px);
            transition: all 0.5s ease;
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: var(--primary);
            top: -100px;
            right: -100px;
            animation: float 25s infinite linear;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: var(--accent);
            bottom: -50px;
            left: -50px;
            animation: float 30s infinite linear reverse;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            background: var(--gold);
            top: 50%;
            left: 10%;
            animation: float 20s infinite linear;
        }

        /* Dark mode shapes */
        @media (prefers-color-scheme: dark) {
            .shape {
                opacity: 0.2;
                filter: blur(50px);
            }
        }

        /* Geometric pattern overlay */
        .geometric-pattern {
            position: fixed;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(45deg, var(--primary-light) 25%, transparent 25%),
                linear-gradient(-45deg, var(--primary-light) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, var(--primary-light) 75%),
                linear-gradient(-45deg, transparent 75%, var(--primary-light) 75%);
            background-size: 60px 60px;
            background-position: 0 0, 0 30px, 30px -30px, -30px 0px;
            opacity: 0.05;
            z-index: -1;
        }

        /* Main container with fashion design */
        .container {
            max-width: 1100px;
            width: 100%;
            min-height: 700px;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 2px solid transparent;
            background-clip: padding-box;
            display: flex;
            position: relative;
            z-index: 10;
            transition: background 0.5s ease, box-shadow 0.5s ease;
        }

        .container::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(45deg, var(--primary), var(--accent), var(--gold));
            border-radius: var(--radius-lg);
            z-index: -1;
            opacity: 0.2;
            animation: borderGlow 8s infinite linear;
        }

        /* Dark mode container */
        @media (prefers-color-scheme: dark) {
            .container {
                background: rgba(18, 18, 18, 0.92);
                box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
            }
        }

        /* Left Panel - Fashion Hero */
        .fashion-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            position: relative;
            overflow: hidden;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .fashion-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 60px;
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 48px;
            font-weight: 700;
            color: white;
            margin-bottom: 15px;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .brand-tagline {
            font-size: 16px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            font-weight: 500;
        }

        .fashion-quote {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 30px;
            margin-top: 40px;
            max-width: 400px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
        }

        .fashion-quote::before {
            content: '"';
            position: absolute;
            top: 15px;
            left: 20px;
            font-size: 50px;
            color: rgba(255, 255, 255, 0.3);
            font-family: Georgia, serif;
            line-height: 1;
        }

        .quote-text {
            font-size: 16px;
            color: white;
            line-height: 1.7;
            font-style: italic;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .fashion-icons {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .fashion-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: iconFloat 3s infinite ease-in-out;
        }

        .fashion-icon:nth-child(2) { animation-delay: 0.5s; }
        .fashion-icon:nth-child(3) { animation-delay: 1s; }

        /* Right Panel - Login Form */
        .form-panel {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .form-header {
            margin-bottom: 50px;
            position: relative;
        }

        .form-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 0;
            width: 80px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .form-title {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            letter-spacing: -0.5px;
        }

        .form-subtitle {
            font-size: 16px;
            color: var(--gray-600);
            font-weight: 300;
        }

        /* Session Status */
        .session-status {
            background: linear-gradient(135deg, var(--success), var(--accent));
            color: white;
            padding: 16px;
            border-radius: var(--radius);
            margin-bottom: 30px;
            font-size: 14px;
            font-weight: 500;
            display: none;
            animation: slideIn 0.3s ease;
            text-align: center;
        }

        .session-status.show {
            display: block;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Form Styles */
        .form {
            width: 100%;
        }

        .form-group {
            margin-bottom: 28px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 500;
            color: var(--dark);
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .form-input {
            width: 100%;
            padding: 18px;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            font-size: 16px;
            transition: all 0.3s ease;
            background: var(--light);
            color: var(--dark);
            font-family: 'Montserrat', sans-serif;
        }

        @media (prefers-color-scheme: dark) {
            .form-input {
                background: #2D2D2D;
                border-color: #3A3A3A;
            }
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.1);
            background: white;
        }

        @media (prefers-color-scheme: dark) {
            .form-input:focus {
                background: #3A3A3A;
            }
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-600);
            cursor: pointer;
            font-size: 14px;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .error-message {
            display: block;
            margin-top: 8px;
            font-size: 13px;
            color: var(--danger);
            font-weight: 500;
        }

        /* Remember Me & Forgot Password */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .remember-container {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .checkbox {
            width: 22px;
            height: 22px;
            border: 2px solid var(--gray-200);
            border-radius: 6px;
            position: relative;
            flex-shrink: 0;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .checkbox input {
            opacity: 0;
            position: absolute;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .checkbox-checkmark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 12px;
            display: none;
        }

        .checkbox input:checked ~ .checkbox-checkmark {
            display: block;
        }

        .checkbox input:checked {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-color: var(--primary);
        }

        .remember-text {
            font-size: 14px;
            color: var(--gray-600);
            cursor: pointer;
        }

        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 20px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 30px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .submit-btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .submit-btn:hover {
            transform: translateY(-5px) scale(1.05);
            box-shadow: 0 15px 35px rgba(255, 107, 139, 0.3);
        }

        .btn-icon {
            font-size: 18px;
        }

        /* Register Link */
        .register-link {
            text-align: center;
            color: var(--gray-600);
            font-size: 15px;
            margin-bottom: 40px;
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        /* Social Login */
        .social-divider {
            display: flex;
            align-items: center;
            margin: 35px 0;
            color: var(--gray-600);
            font-size: 14px;
        }

        .social-divider::before,
        .social-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background-color: var(--gray-200);
        }

        .social-divider span {
            padding: 0 15px;
        }

        .social-buttons {
            display: flex;
            gap: 16px;
        }

        .social-btn {
            flex: 1;
            padding: 16px;
            border: 2px solid var(--gray-200);
            border-radius: var(--radius);
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-weight: 500;
            color: var(--dark);
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .social-btn:hover {
            border-color: var(--primary);
            background: white;
            transform: translateY(-3px);
        }

        @media (prefers-color-scheme: dark) {
            .social-btn {
                background: #2D2D2D;
                color: #E2E8F0;
            }
            
            .social-btn:hover {
                background: #3A3A3A;
            }
        }

        .social-icon {
            width: 18px;
            height: 18px;
        }

        /* Demo Accounts */
        .demo-accounts {
            margin-top: 40px;
            padding: 25px;
            background: linear-gradient(135deg, rgba(255, 107, 139, 0.05), rgba(78, 205, 196, 0.05));
            border-radius: var(--radius);
            border: 1px solid var(--gray-200);
        }

        @media (prefers-color-scheme: dark) {
            .demo-accounts {
                background: linear-gradient(135deg, rgba(255, 107, 139, 0.1), rgba(78, 205, 196, 0.1));
                border-color: #3A3A3A;
            }
        }

        .demo-title {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .demo-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .demo-account {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            background: var(--light);
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .demo-account:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateX(5px);
        }

        @media (prefers-color-scheme: dark) {
            .demo-account {
                background: #2D2D2D;
                border-color: #3A3A3A;
            }
            
            .demo-account:hover {
                background: #3A3A3A;
            }
        }

        .demo-email {
            font-size: 14px;
            font-weight: 500;
        }

        .demo-password {
            font-size: 12px;
            color: var(--gray-600);
            background: var(--gray-200);
            padding: 4px 10px;
            border-radius: 15px;
            margin-top: 4px;
        }

        .demo-use-btn {
            font-size: 12px;
            color: var(--primary);
            font-weight: 600;
            padding: 6px 12px;
            background: rgba(255, 107, 139, 0.1);
            border-radius: 15px;
        }

        /* Animations */
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(30px, 30px) rotate(90deg); }
            50% { transform: translate(0, 60px) rotate(180deg); }
            75% { transform: translate(-30px, 30px) rotate(270deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        @keyframes borderGlow {
            0%, 100% { opacity: 0.2; }
            50% { opacity: 0.4; }
        }

        @keyframes iconFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Form validation states */
        .form-input.success {
            border-color: var(--success);
        }

        .form-input.error {
            border-color: var(--danger);
        }

        /* Loading state for button */
        .submit-btn.loading {
            opacity: 0.8;
            cursor: not-allowed;
        }

        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
                height: auto;
                max-width: 550px;
            }
            
            .fashion-panel {
                padding: 40px 30px;
                min-height: 300px;
            }
            
            .form-panel {
                padding: 40px 30px;
            }
            
            .brand-logo {
                font-size: 36px;
            }
            
            .form-title {
                font-size: 36px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 15px;
            }
            
            .container {
                max-width: 100%;
            }
            
            .social-buttons {
                flex-direction: column;
            }
            
            .form-title {
                font-size: 32px;
            }
            
            .brand-logo {
                font-size: 32px;
            }
            
            .form-panel {
                padding: 30px 20px;
            }
            
            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .fashion-panel {
                padding: 30px 20px;
            }
            
            .fashion-icons {
                gap: 20px;
            }
            
            .fashion-icon {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
        }

        /* Theme toggle */
        .theme-toggle {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 20;
        }

        .theme-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 107, 139, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--dark);
            font-size: 18px;
        }

        .theme-btn:hover {
            transform: scale(1.1) rotate(180deg);
            background: var(--primary);
            color: white;
        }

        @media (prefers-color-scheme: dark) {
            .theme-btn {
                background: rgba(30, 30, 30, 0.9);
                color: var(--dark);
            }
        }
    </style>
</head>
<body>
    <!-- Abstract colorful shapes -->
    <div class="color-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Geometric pattern -->
    <div class="geometric-pattern"></div>

    <!-- Theme toggle -->
    <div class="theme-toggle">
        <button class="theme-btn" id="themeToggle" aria-label="Toggle dark mode">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <!-- Main container -->
    <div class="container">
        <!-- Left Panel - Fashion Hero -->
        <div class="fashion-panel">
            <div class="fashion-overlay"></div>
            
            <div class="brand-header">
                <div class="brand-logo">NovaWear</div>
                <div class="brand-tagline">ÉLÉGANCE MODERNE</div>
            </div>
           
            
            
        </div>

        <!-- Right Panel - Login Form -->
        <div class="form-panel">
            <div class="form-header">
                <h1 class="form-title">Bienvenue de retour</h1>
                <p class="form-subtitle">Connectez-vous à votre compte NovaWear</p>
            </div>

            <!-- Session Status -->
            <div class="session-status" id="sessionStatus">
                {{ session('status') }}
            </div>

            <form method="POST" action="{{ route('login') }}" class="form" id="loginForm">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">Adresse Email</label>
                    <input id="email" 
                           class="form-input" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus 
                           autocomplete="email"
                           placeholder="vous@exemple.com">
                    @if($errors->has('email'))
                        <span class="error-message">{{ $errors->first('email') }}</span>
                    @endif
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="password-wrapper">
                        <input id="password" 
                               class="form-input" 
                               type="password" 
                               name="password" 
                               required 
                               autocomplete="current-password"
                               placeholder="Votre mot de passe">
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="far fa-eye"></i>
                        </button>
                    </div>
                    @if($errors->has('password'))
                        <span class="error-message">{{ $errors->first('password') }}</span>
                    @endif
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="form-options">
                    <div class="remember-container" onclick="toggleRememberMe()">
                        <label class="checkbox">
                            <input id="remember_me" type="checkbox" name="remember">
                            <span class="checkbox-checkmark">✓</span>
                        </label>
                        <span class="remember-text">Se souvenir de moi</span>
                    </div>
                    
                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            Mot de passe oublié ?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn" id="submitBtn">
                    <span class="btn-icon"><i class="fas fa-lock"></i></span>
                    <span>Se Connecter</span>
                </button>

                <!-- Register Link -->
                <div class="register-link">
                    Pas encore de compte ?
                    <a href="{{ route('register') }}">Créer un compte</a>
                </div>

                <!-- Social Login Divider -->
                

                <!-- Social Login Buttons -->
                

            

    <script>
        // Dark mode functionality
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle.querySelector('i');
        let isDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;

        // Update icon based on initial mode
        updateThemeIcon();

        // Toggle theme on button click
        themeToggle.addEventListener('click', () => {
            isDarkMode = !isDarkMode;
            updateThemeIcon();
            applyTheme();
            saveThemePreference();
        });

        function updateThemeIcon() {
            themeIcon.className = isDarkMode ? 'fas fa-sun' : 'fas fa-moon';
            themeToggle.setAttribute('aria-label', isDarkMode ? 'Passer en mode clair' : 'Passer en mode sombre');
        }

        function applyTheme() {
            if (isDarkMode) {
                document.documentElement.style.setProperty('--primary', '#FF8FA3');
                document.documentElement.style.setProperty('--primary-light', '#33262A');
                document.documentElement.style.setProperty('--secondary', '#B8A9B9');
                document.documentElement.style.setProperty('--accent', '#6FE0D9');
                document.documentElement.style.setProperty('--gold', '#FFDF80');
                document.documentElement.style.setProperty('--dark', '#F5F5F7');
                document.documentElement.style.setProperty('--light', '#121212');
                document.documentElement.style.setProperty('--beige', '#1A1A1A');
                document.documentElement.style.setProperty('--gray-200', '#2D2D2D');
                document.documentElement.style.setProperty('--gray-600', '#A0A0A0');
                
                // Update body background
                document.body.style.background = 'linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%)';
                
                // Update container
                const container = document.querySelector('.container');
                container.style.background = 'rgba(18, 18, 18, 0.92)';
                container.style.boxShadow = '0 12px 32px rgba(0, 0, 0, 0.4)';
            } else {
                // Reset to light mode
                document.documentElement.style.setProperty('--primary', '#FF6B8B');
                document.documentElement.style.setProperty('--primary-light', '#FFE4E9');
                document.documentElement.style.setProperty('--secondary', '#6D5D6B');
                document.documentElement.style.setProperty('--accent', '#4ECDC4');
                document.documentElement.style.setProperty('--gold', '#FFD166');
                document.documentElement.style.setProperty('--dark', '#2A2A2A');
                document.documentElement.style.setProperty('--light', '#FFFFFF');
                document.documentElement.style.setProperty('--beige', '#FFF8F0');
                document.documentElement.style.setProperty('--gray-200', '#F0F0F0');
                document.documentElement.style.setProperty('--gray-600', '#666666');
                
                // Update body background
                document.body.style.background = 'linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%)';
                
                // Update container
                const container = document.querySelector('.container');
                container.style.background = 'rgba(255, 255, 255, 0.92)';
                container.style.boxShadow = '0 12px 32px rgba(0, 0, 0, 0.16)';
            }
        }

        function saveThemePreference() {
            localStorage.setItem('novaWearDarkMode', isDarkMode);
        }

        function loadThemePreference() {
            const savedTheme = localStorage.getItem('novaWearDarkMode');
            if (savedTheme !== null) {
                isDarkMode = savedTheme === 'true';
                applyTheme();
                updateThemeIcon();
            }
        }

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('novaWearDarkMode')) {
                isDarkMode = e.matches;
                applyTheme();
                updateThemeIcon();
            }
        });

        // Show session status if exists
        const sessionStatus = document.getElementById('sessionStatus');
        if (sessionStatus.textContent.trim()) {
            sessionStatus.classList.add('show');
            setTimeout(() => {
                sessionStatus.classList.remove('show');
            }, 5000);
        }

        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const button = event.target.closest('.toggle-password');
            const icon = button.querySelector('i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.className = 'far fa-eye-slash';
            } else {
                field.type = 'password';
                icon.className = 'far fa-eye';
            }
        }

        // Toggle remember me checkbox
        function toggleRememberMe() {
            const checkbox = document.getElementById('remember_me');
            checkbox.checked = !checkbox.checked;
        }

        // Social login simulation
        function socialLogin(provider) {
            const btn = event.target.closest('.social-btn');
            const originalText = btn.innerHTML;
            
            btn.innerHTML = `<span class="spinner"></span> Connexion à ${provider}...`;
            btn.disabled = true;
            
            setTimeout(() => {
                alert(`Ceci est une démonstration. Dans une application réelle, cela se connecterait à ${provider}.`);
                btn.innerHTML = originalText;
                btn.disabled = false;
            }, 1500);
        }

        // Fill demo credentials
        function fillDemoCredentials(email, password) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
            
            // Show success feedback
            const demoAccount = event.target.closest('.demo-account');
            demoAccount.style.backgroundColor = 'rgba(78, 205, 196, 0.1)';
            demoAccount.style.borderColor = '#4ECDC4';
            
            setTimeout(() => {
                demoAccount.style.backgroundColor = '';
                demoAccount.style.borderColor = '';
            }, 2000);
            
            // Auto-submit after 1 second
            setTimeout(() => {
                document.getElementById('loginForm').submit();
            }, 1000);
        }

        // Form submission handling
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            
            // Show loading state
            submitBtn.innerHTML = '<span class="spinner"></span> Connexion en cours...';
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            
            // In a real app, this would be handled by Laravel
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            }, 3000);
        });

        // Add input validation styling
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.classList.add('error');
                    this.classList.remove('success');
                } else {
                    this.classList.remove('error');
                    this.classList.add('success');
                }
            });
            
            input.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    this.classList.remove('error');
                    this.classList.add('success');
                }
            });
        });

        // Auto-focus email field
        document.getElementById('email').focus();

        // Enter key submits form
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && (e.target.type !== 'checkbox' && e.target.type !== 'button')) {
                e.preventDefault();
                document.getElementById('loginForm').submit();
            }
        });

        // Show password on Caps Lock
        document.getElementById('password').addEventListener('keyup', function(e) {
            const capsWarning = document.getElementById('capsWarning');
            if (!capsWarning) {
                const warning = document.createElement('div');
                warning.id = 'capsWarning';
                warning.className = 'error-message';
                warning.innerHTML = '⚠️ Verrouillage Majuscule activé';
                this.parentNode.appendChild(warning);
            }
            
            if (e.getModifierState('CapsLock')) {
                document.getElementById('capsWarning').style.display = 'block';
            } else {
                const warning = document.getElementById('capsWarning');
                if (warning) warning.style.display = 'none';
            }
        });

        // Interactive shapes
        document.querySelectorAll('.shape').forEach(shape => {
            shape.addEventListener('mouseenter', () => {
                shape.style.opacity = '0.25';
                shape.style.filter = 'blur(30px)';
            });
            
            shape.addEventListener('mouseleave', () => {
                shape.style.opacity = '0.15';
                shape.style.filter = 'blur(40px)';
            });
        });

        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadThemePreference();
            
            // Animate fashion icons on hover
            document.querySelectorAll('.fashion-icon').forEach(icon => {
                icon.addEventListener('mouseenter', () => {
                    icon.style.transform = 'scale(1.2) rotate(15deg)';
                    icon.style.transition = 'transform 0.3s ease';
                });
                
                icon.addEventListener('mouseleave', () => {
                    icon.style.transform = 'scale(1) rotate(0deg)';
                });
            });

            // Add floating effect to demo accounts
            document.querySelectorAll('.demo-account').forEach(account => {
                account.addEventListener('mouseenter', () => {
                    account.style.transform = 'translateX(5px)';
                });
                
                account.addEventListener('mouseleave', () => {
                    account.style.transform = 'translateX(0)';
                });
            });
        });

        // Mouse move effect for shapes
        document.addEventListener('mousemove', (e) => {
            const shapes = document.querySelectorAll('.shape');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            shapes.forEach((shape, index) => {
                const speed = index * 0.5 + 1;
                const x = (mouseX - 0.5) * 20 * speed;
                const y = (mouseY - 0.5) * 20 * speed;
                
                shape.style.transform = `translate(${x}px, ${y}px) rotate(${mouseX * 360}deg)`;
            });
        });

        // Create floating particles on click
        document.addEventListener('click', (e) => {
            for (let i = 0; i < 3; i++) {
                const particle = document.createElement('div');
                particle.style.cssText = `
                    position: fixed;
                    width: 8px;
                    height: 8px;
                    background: linear-gradient(45deg, var(--primary), var(--accent));
                    border-radius: 50%;
                    pointer-events: none;
                    z-index: 100;
                    top: ${e.clientY}px;
                    left: ${e.clientX}px;
                    animation: particleFloat 1s ease-out forwards;
                `;
                
                document.body.appendChild(particle);
                setTimeout(() => particle.remove(), 1000);
            }
        });

        // Add particle animation
        const particleStyle = document.createElement('style');
        particleStyle.textContent = `
            @keyframes particleFloat {
                0% {
                    transform: translate(0, 0) scale(1);
                    opacity: 1;
                }
                100% {
                    transform: translate(${Math.random() * 100 - 50}px, -80px) scale(0);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(particleStyle);
    </script>
</body>
</html>