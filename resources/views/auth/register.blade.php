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
            --primary: #FF8FA3;        /* Rose vif (mode sombre) */
            --primary-light: #33262A;
            --secondary: #B8A9B9;      /* Mauve moderne */
            --accent: #6FE0D9;         /* Turquoise */
            --gold: #FFDF80;           /* Jaune doux */
            --dark: #F5F5F7;
            --light: #121212;
            --beige: #1A1A1A;
            --gray-200: #2D2D2D;
            --gray-600: #A0A0A0;
            --danger: #FF4757;
            --success: #4ECDC4;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.25);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.35);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.45);
            --radius: 12px;
            --radius-lg: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
            background: linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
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
            opacity: 0.2;
            filter: blur(50px);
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
            background: rgba(18, 18, 18, 0.92);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 2px solid transparent;
            background-clip: padding-box;
            display: flex;
            position: relative;
            z-index: 10;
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
            background: #2D2D2D;
            color: var(--dark);
            font-family: 'Montserrat', sans-serif;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.1);
            background: #3A3A3A;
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

    <!-- Main container -->
    <div class="container">
        <!-- Left Panel - Registration Form -->
        <div class="form-panel">
            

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
                </form>
            </div>
        </div>

        <!-- Right Panel - Fashion Hero -->
        <div class="fashion-panel">
            <div class="fashion-overlay"></div>
            
            <div class="hero-content">
                <h2>Rejoignez NovaWear</h2>
                <p>Créez votre compte et découvrez un univers d'élégance moderne et de style personnalisé.</p>
                
                
    <script>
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
                shape.style.opacity = '0.2';
                shape.style.filter = 'blur(50px)';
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
    </script>
</body>
</html>