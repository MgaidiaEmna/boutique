<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NovaWear - Boutique Mode Élégante</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary: #FF6B8B;        /* Rose vif */
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;      /* Mauve moderne */
            --accent: #4ECDC4;         /* Turquoise */
            --gold: #FFD166;           /* Jaune doux */
            --dark: #2A2A2A;
            --light: #FFFFFF;
            --gray-200: #F0F0F0;
            --gray-600: #666666;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.16);
            --radius: 12px;
            --radius-lg: 20px;
        }

        /* Dark mode */
        @media (prefers-color-scheme: dark) {
            :root {
                --primary: #FF8FA3;
                --primary-light: #33262A;
                --secondary: #B8A9B9;
                --accent: #6FE0D9;
                --gold: #FFDF80;
                --dark: #F5F5F7;
                --light: #121212;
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
            font-family: 'Montserrat', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%);
            color: var(--dark);
            line-height: 1.6;
            min-height: 100vh;
            transition: background 0.5s ease, color 0.5s ease;
        }

        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%);
            }
        }

        /* Abstract background shapes */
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

        /* NAVBAR ÉLÉGANTE */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 20px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 2px solid var(--primary-light);
            transition: all 0.3s ease;
        }

        @media (prefers-color-scheme: dark) {
            header {
                background: rgba(18, 18, 18, 0.95);
                border-bottom: 2px solid var(--secondary);
            }
        }

        header .logo {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        header nav {
            display: flex;
            gap: 35px;
        }

        header nav a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            font-size: 15px;
            position: relative;
            padding: 8px 0;
            transition: all 0.3s ease;
        }

        header nav a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.3s ease;
        }

        header nav a:hover {
            color: var(--primary);
        }

        header nav a:hover::after {
            width: 100%;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .header-icons {
            display: flex;
            gap: 20px;
        }

        .header-icons i {
            width: 40px;
            height: 40px;
            background: var(--gray-200);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: var(--dark);
        }

        .header-icons i:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        @media (prefers-color-scheme: dark) {
            .header-icons i {
                background: var(--gray-200);
                color: var(--dark);
            }
        }

        /* Bouton de déconnexion élégant */
        .logout-btn {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-sm);
        }

        .logout-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .logout-form {
            display: inline;
        }

        /* HERO ÉLÉGANT */
        .hero {
            height: 85vh;
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                        url("{{ asset('assets/images/first.jpg') }}") center/cover no-repeat;
            display: flex;
            align-items: center;
            padding-left: 100px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 107, 139, 0.2), rgba(78, 205, 196, 0.1));
        }

        .hero-text {
            max-width: 500px;
            position: relative;
            z-index: 2;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            line-height: 1.2;
        }

        .hero-text p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .hero-text button {
            padding: 16px 40px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: var(--shadow-md);
        }

        .hero-text button:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        /* CATEGORIES ÉLÉGANTES */
        .categories {
            display: flex;
            justify-content: center;
            gap: 60px;
            padding: 70px 0;
            background: rgba(255, 255, 255, 0.5);
            backdrop-filter: blur(10px);
        }

        @media (prefers-color-scheme: dark) {
            .categories {
                background: rgba(30, 30, 30, 0.5);
            }
        }

        .category {
            text-align: center;
            font-weight: 500;
            color: var(--dark);
            font-size: 18px;
            position: relative;
            padding: 15px 30px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .category::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            transition: width 0.3s ease;
        }

        .category:hover {
            color: var(--primary);
            transform: translateY(-5px);
        }

        .category:hover::after {
            width: 100%;
        }

        /* PRODUCTS ÉLÉGANTS */
        .products {
            padding: 80px;
            position: relative;
        }

        .products h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 60px;
            color: var(--dark);
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        .products h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .product {
            background: var(--light);
            padding: 25px;
            text-align: center;
            border-radius: var(--radius);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid var(--gray-200);
            overflow: hidden;
            position: relative;
            box-shadow: var(--shadow-sm);
        }

        .product:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .product::before {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(45deg, var(--primary), var(--accent), var(--gold));
            border-radius: var(--radius);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .product:hover::before {
            opacity: 0.3;
        }

        .product img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            margin-bottom: 20px;
            border-radius: var(--radius);
            transition: transform 0.5s ease;
        }

        .product:hover img {
            transform: scale(1.05);
        }

        .product h4 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .product span {
            font-size: 18px;
            color: var(--primary);
            font-weight: 600;
        }

        /* FOOTER ÉLÉGANT */
        footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 60px 80px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-top: 80px;
        }

        footer > div {
            padding: 20px;
        }

        footer h4 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
            position: relative;
            display: inline-block;
        }

        footer h4::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--primary);
        }

        footer p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
            line-height: 1.6;
        }

        .social-icons {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }

        .social-icons i {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 18px;
        }

        .social-icons i:hover {
            background: var(--primary);
            transform: translateY(-5px);
        }

        /* Animations */
        @keyframes float {
            0% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(30px, 30px) rotate(90deg); }
            50% { transform: translate(0, 60px) rotate(180deg); }
            75% { transform: translate(-30px, 30px) rotate(270deg); }
            100% { transform: translate(0, 0) rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .product-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 992px) {
            header {
                padding: 20px 40px;
            }
            
            .products {
                padding: 60px 40px;
            }
            
            footer {
                padding: 50px 40px;
                grid-template-columns: repeat(2, 1fr);
            }
            
            .hero {
                padding-left: 60px;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }
            
            nav {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .header-right {
                gap: 15px;
            }
            
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 30px;
            }
            
            .hero {
                padding: 40px;
                height: 70vh;
            }
            
            .hero-text h1 {
                font-size: 36px;
            }
            
            .categories {
                gap: 30px;
                padding: 50px 20px;
                flex-wrap: wrap;
            }
        }

        @media (max-width: 480px) {
            .product-grid {
                grid-template-columns: 1fr;
            }
            
            footer {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 40px 20px;
            }
            
            .hero-text h1 {
                font-size: 28px;
            }
            
            .products h2 {
                font-size: 32px;
            }
        }

        /* Cart badge */
        .cart-icon {
            position: relative;
        }

        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Theme toggle */
        .theme-toggle {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
        }

        .theme-btn {
            width: 50px;
            height: 50px;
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
            font-size: 20px;
            box-shadow: var(--shadow-sm);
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
    <!-- Abstract background shapes -->
    <div class="color-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Theme toggle -->
    <div class="theme-toggle">
        <button class="theme-btn" id="themeToggle" aria-label="Toggle dark mode">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <header>
        <div class="logo">NovaWear</div>
        <nav>
            <a href="/dashboard">Accueil</a>
            <a href="/boutique">Boutique</a>
            <a href="/about">À propos</a>
            <a href="/contact">Contact</a>
        </nav>
        <div class="header-right">
            <div class="header-icons">
                <i class="fa fa-search"></i>
                <div class="cart-icon">
                    <i class="fa fa-shopping-cart"></i>
                    <span class="cart-badge">0</span>
                </div>
            </div>
            
            {{-- Bouton de déconnexion --}}
            @auth
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="logout-btn">
                    <i class="fas fa-sign-in-alt"></i> Connexion
                </a>
            @endauth
        </div>
    </header>

    <section class="hero">
       
        <div class="hero-text">
            <h1>L’Élégance au Quotidien</h1>
            <p>Découvrez la mode élégante et moderne pour chaque occasion.</p>
            <button >
                <a href="{{ route('shop') }}">
                <i class="fas fa-store" ></i> Découvrir la Collection</a> </button>
        </div>
    </section>

    <section class="categories">
        <div class="category">Nouveautés Mode</div>
        <div class="category">Pulls & Cardigans</div>
        <div class="category">Chaussures</div>
        <div class="category">Accessoires</div>
    </section>

    <section class="products">
        <h2>Produits Phares</h2>

        <div class="product-grid">
            <div class="product">
                <img src="{{ asset('assets/images/aviator.jpg') }}" alt="Robe Florale">
                <h4>Veste Cuir</h4>
                <span>150dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/nike.jpg') }}" alt="Robe Élégante">
                <h4>Nike Jordan</h4>
                <span>170dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/set.jpg') }}" alt="Robe Classique">
                <h4>Set Marron</h4>
                <span>120dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/manteau.jpg') }}" alt="Robe de Soirée">
                <h4>Manteau Beige</h4>
                <span>90dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r1.jpg') }}" alt="Robe de Soirée">
                <h4>Capuche rouge</h4>
                <span>35dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r2.jpg') }}" alt="Robe de Soirée">
                <h4>Robe djean</h4>
                <span>70dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r3.jpg') }}" alt="Robe de Soirée">
                <h4>pull rayé noir</h4>
                <span>25dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r.jpg') }}" alt="Robe de Soirée">
                <h4>Robe noir fleurie</h4>
                <span>70dt</span>
            </div>

            <div class="product">
                <img src="{{ asset('assets/images/r5.jpg') }}" alt="Robe de Soirée">
                <h4>Chemise marron Modern</h4>
                <span>30dt</span>
            </div>
        </div>
    </section>

    <footer>
        <div>
            <h4>À propos</h4>
            <p>NovaWear propose des collections modernes inspirées par les tendances actuelles et pensées pour les femmes confiantes.
Des pièces élégantes, faciles à porter, conçues pour sublimer votre style au quotidien..</p>
        </div>

        <div>
            <h4>Aide</h4>
            <p>Contact</p>
            
        </div>

        
    </footer>

    <script>
        // Dark mode functionality
        const themeToggle = document.getElementById('themeToggle');
        const themeIcon = themeToggle.querySelector('i');
        let isDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;

        updateThemeIcon();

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
                document.documentElement.style.setProperty('--gray-200', '#2D2D2D');
                document.documentElement.style.setProperty('--gray-600', '#A0A0A0');
                
                document.body.style.background = 'linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%)';
            } else {
                document.documentElement.style.setProperty('--primary', '#FF6B8B');
                document.documentElement.style.setProperty('--primary-light', '#FFE4E9');
                document.documentElement.style.setProperty('--secondary', '#6D5D6B');
                document.documentElement.style.setProperty('--accent', '#4ECDC4');
                document.documentElement.style.setProperty('--gold', '#FFD166');
                document.documentElement.style.setProperty('--dark', '#2A2A2A');
                document.documentElement.style.setProperty('--light', '#FFFFFF');
                document.documentElement.style.setProperty('--gray-200', '#F0F0F0');
                document.documentElement.style.setProperty('--gray-600', '#666666');
                
                document.body.style.background = 'linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%)';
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

        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('novaWearDarkMode')) {
                isDarkMode = e.matches;
                applyTheme();
                updateThemeIcon();
            }
        });

        // Confirmation avant déconnexion
        document.querySelector('.logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
                e.preventDefault();
            }
        });

        // Product hover effect
        document.querySelectorAll('.product').forEach(product => {
            product.addEventListener('mouseenter', () => {
                const img = product.querySelector('img');
                img.style.transform = 'scale(1.05)';
            });
            
            product.addEventListener('mouseleave', () => {
                const img = product.querySelector('img');
                img.style.transform = 'scale(1)';
            });
        });

        // Category hover effect
        document.querySelectorAll('.category').forEach(category => {
            category.addEventListener('mouseenter', () => {
                category.style.transform = 'translateY(-5px)';
            });
            
            category.addEventListener('mouseleave', () => {
                category.style.transform = 'translateY(0)';
            });
        });

        // Initialize everything when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadThemePreference();
            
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
        });

        // Search functionality
        document.querySelector('.fa-search').addEventListener('click', () => {
            const searchInput = prompt('Que cherchez-vous?');
            if (searchInput) {
                alert(`Recherche pour: ${searchInput}\n\n(Cette fonctionnalité serait implémentée dans une application complète)`);
            }
        });

        // Cart functionality
        document.querySelector('.fa-shopping-cart').addEventListener('click', () => {
            alert('Votre panier contient 3 articles.\n\n(Cette fonctionnalité serait implémentée dans une application complète)');
        });
    </script>
</body>
</html>