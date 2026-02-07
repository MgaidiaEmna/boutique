<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - NovaWear Fashion</title>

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

        /* Left Panel - Registration Form */
        .form-panel {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            color: white;
            font-weight: 700;
            font-size: 24px;
            font-family: 'Playfair Display', serif;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 28px;
            color: var(--dark);
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-container {
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }

        .form-header {
            margin-bottom: 40px;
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

        .form-header h1 {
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

        .form-header p {
            font-size: 16px;
            color: var(--gray-600);
            font-weight: 300;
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

        .success-message {
            display: block;
            margin-top: 8px;
            font-size: 13px;
            color: var(--success);
            font-weight: 500;
        }

        /* Terms Checkbox */
        .terms-container {
            display: flex;
            align-items: flex-start;
            margin-bottom: 35px;
            gap: 15px;
        }

        .checkbox {
            width: 22px;
            height: 22px;
            border: 2px solid var(--gray-200);
            border-radius: 6px;
            margin-top: 2px;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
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

        .terms-text {
            font-size: 14px;
            color: var(--gray-600);
            line-height: 1.6;
        }

        .terms-text a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .terms-text a:hover {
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

        /* Login Link */
        .login-link {
            text-align: center;
            color: var(--gray-600);
            font-size: 15px;
            margin-bottom: 40px;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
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
            margin-bottom: 30px;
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

        /* Right Panel - Fashion Hero */
        .fashion-panel {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 40px;
        }

        .fashion-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 30% 20%, rgba(255, 255, 255, 0.1) 0%, transparent 50%);
        }

        .hero-content {
            text-align: center;
            color: white;
            z-index: 2;
            position: relative;
            max-width: 450px;
        }

        .hero-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 600;
            margin-bottom: 25px;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .hero-content p {
            font-size: 18px;
            margin-bottom: 40px;
            opacity: 0.9;
            line-height: 1.7;
        }

        .benefits {
            text-align: left;
            margin-top: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: var(--radius);
            transition: all 0.3s ease;
        }

        .benefit-item:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(10px);
        }

        .benefit-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }

        .benefit-text {
            font-size: 16px;
            color: white;
            font-weight: 500;
        }

        /* Password strength indicator */
        .password-strength {
            margin-top: 8px;
            height: 4px;
            background: var(--gray-200);
            border-radius: 2px;
            overflow: hidden;
        }

        .strength-meter {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak {
            background: var(--danger);
            width: 33%;
        }

        .strength-medium {
            background: var(--gold);
            width: 66%;
        }

        .strength-strong {
            background: var(--success);
            width: 100%;
        }

        .strength-text {
            font-size: 12px;
            margin-top: 6px;
            color: var(--gray-600);
            text-align: right;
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

        /* Responsive Design */
        @media (max-width: 992px) {
            .container {
                flex-direction: column;
                height: auto;
                max-width: 550px;
            }
            
            .fashion-panel {
                order: -1;
                padding: 40px 30px;
                min-height: 300px;
            }
            
            .form-panel {
                padding: 40px 30px;
            }
            
            .hero-content h2 {
                font-size: 32px;
            }
            
            .form-header h1 {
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
            
            .form-header h1 {
                font-size: 32px;
            }
            
            .hero-content h2 {
                font-size: 28px;
            }
            
            .form-panel {
                padding: 30px 20px;
            }
            
            .fashion-panel {
                padding: 30px 20px;
            }
            
            .benefit-item {
                padding: 12px;
            }
            
            .benefit-icon {
                width: 35px;
                height: 35px;
                margin-right: 15px;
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
        <!-- Left Panel - Registration Form -->
        <div class="form-panel">
            <div class="logo">
                <div class="logo-icon">NW</div>
                <div class="logo-text">NovaWear</div>
            </div>

            <div class="form-container">
                <div class="form-header">
                    <h1>Créer un Compte</h1>
                    <p>Rejoignez notre communauté de femmes élégantes</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="form" id="registerForm">
                    @csrf

                    <!-- Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">Nom Complet</label>
                        <input id="name" 
                               class="form-input" 
                               type="text" 
                               name="name" 
                               value="{{ old('name') }}" 
                               required 
                               autofocus 
                               autocomplete="name"
                               placeholder="Votre nom complet">
                        @if($errors->has('name'))
                            <span class="error-message">{{ $errors->first('name') }}</span>
                        @endif
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">Adresse Email</label>
                        <input id="email" 
                               class="form-input" 
                               type="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               required 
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
                                   autocomplete="new-password"
                                   placeholder="Créez un mot de passe sécurisé"
                                   oninput="checkPasswordStrength(this.value)">
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="strength-meter" id="passwordStrength"></div>
                        </div>
                        <div class="strength-text" id="strengthText"></div>
                        @if($errors->has('password'))
                            <span class="error-message">{{ $errors->first('password') }}</span>
                        @endif
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                        <div class="password-wrapper">
                            <input id="password_confirmation" 
                                   class="form-input" 
                                   type="password" 
                                   name="password_confirmation" 
                                   required 
                                   autocomplete="new-password"
                                   placeholder="Confirmez votre mot de passe"
                                   oninput="checkPasswordMatch()">
                            <button type="button" class="toggle-password" onclick="togglePassword('password_confirmation')">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <span class="success-message" id="passwordMatchMessage" style="display: none;">
                            <i class="fas fa-check"></i> Les mots de passe correspondent
                        </span>
                        @if($errors->has('password_confirmation'))
                            <span class="error-message">{{ $errors->first('password_confirmation') }}</span>
                        @endif
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="terms-container">
                        <label class="checkbox">
                            <input type="checkbox" name="terms" required>
                            <span class="checkbox-checkmark">✓</span>
                        </label>
                        <div class="terms-text">
                            J'accepte les <a href="#">Conditions d'utilisation</a> et la <a href="#">Politique de confidentialité</a>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span class="btn-icon"><i class="fas fa-user-plus"></i></span>
                        <span>Créer mon compte</span>
                    </button>

                    <!-- Login Link -->
                    <div class="login-link">
                        Vous avez déjà un compte ?
                        <a href="{{ route('login') }}">Se connecter</a>
                    </div>

                   

                    <!-- Social Login Buttons -->
                    
                </form>
            </div>
        </div>

        <!-- Right Panel - Fashion Hero -->
        <div class="fashion-panel">
            <div class="fashion-overlay"></div>
            
            <div class="hero-content">
                <h2>Rejoignez NovaWear</h2>
                <p>Créez votre compte et découvrez un univers d'élégance moderne et de style personnalisé.</p>
                
                <div class="benefits">
                    <div class="benefit-item">
                        <div class="benefit-icon">👗</div>
                        <div class="benefit-text">Collections exclusives pour membres</div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">✨</div>
                        <div class="benefit-text">Livraison express gratuite dès 100€</div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">💎</div>
                        <div class="benefit-text">Recommandations personnalisées</div>
                    </div>
                    <div class="benefit-item">
                        <div class="benefit-icon">⭐</div>
                        <div class="benefit-text">Accès aux ventes privées</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

        // Check password strength
        function checkPasswordStrength(password) {
            const strengthBar = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let text = '';
            let className = '';
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;
            
            if (password.length === 0) {
                text = '';
                className = '';
            } else if (strength < 2) {
                text = 'Faible';
                className = 'strength-weak';
            } else if (strength < 4) {
                text = 'Moyen';
                className = 'strength-medium';
            } else {
                text = 'Fort';
                className = 'strength-strong';
            }
            
            strengthBar.className = 'strength-meter ' + className;
            strengthText.textContent = text;
        }

        // Check password match
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const message = document.getElementById('passwordMatchMessage');
            
            if (confirmPassword.length === 0) {
                message.style.display = 'none';
                return;
            }
            
            if (password === confirmPassword && password.length > 0) {
                message.style.display = 'block';
                message.className = 'success-message';
                message.innerHTML = '<i class="fas fa-check"></i> Les mots de passe correspondent';
            } else {
                message.style.display = 'block';
                message.className = 'error-message';
                message.innerHTML = '<i class="fas fa-times"></i> Les mots de passe ne correspondent pas';
            }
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

        // Form submission handling
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.innerHTML;
            
            // Validate passwords match
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Les mots de passe ne correspondent pas. Veuillez vérifier et réessayer.');
                return;
            }
            
            // Validate terms
            const terms = document.querySelector('input[name="terms"]');
            if (!terms.checked) {
                e.preventDefault();
                alert('Veuillez accepter les Conditions d\'utilisation et la Politique de confidentialité.');
                return;
            }
            
            // Show loading state
            submitBtn.innerHTML = '<span class="spinner"></span> Création du compte...';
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

        // Auto-focus name field
        document.getElementById('name').focus();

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

        // Benefit items hover effect
        document.querySelectorAll('.benefit-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                const icon = item.querySelector('.benefit-icon');
                icon.style.transform = 'scale(1.2) rotate(10deg)';
                icon.style.transition = 'transform 0.3s ease';
            });
            
            item.addEventListener('mouseleave', () => {
                const icon = item.querySelector('.benefit-icon');
                icon.style.transform = 'scale(1) rotate(0deg)';
            });
        });

        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadThemePreference();
            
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
        });

        // Create floating particles on submit
        document.getElementById('submitBtn').addEventListener('click', (e) => {
            for (let i = 0; i < 5; i++) {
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