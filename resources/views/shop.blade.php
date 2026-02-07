<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Boutique - NovaWear</title>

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
            font-weight: 600;
        }

        /* HERO SECTION NOVAWEAR */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), 
                        linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            color: white;
            text-align: center;
            padding: 4rem 2rem;
            margin-bottom: 3rem;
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

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .hero p {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
        }

        /* CATEGORIES FILTER */
        .categories-filter-section {
            padding: 2rem 0;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            margin: 2rem auto;
            max-width: 1200px;
            width: 95%;
            box-shadow: var(--shadow-sm);
        }

        @media (prefers-color-scheme: dark) {
            .categories-filter-section {
                background: rgba(30, 30, 30, 0.7);
            }
        }

        .categories-filter-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 1.5rem;
            color: var(--dark);
        }

        .categories-filter {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.75rem;
            padding: 0 1rem;
        }

        .category-btn {
            padding: 0.75rem 1.5rem;
            border: 2px solid var(--gray-200);
            border-radius: 2rem;
            background: var(--light);
            color: var(--dark);
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
            box-shadow: var(--shadow-sm);
        }

        @media (prefers-color-scheme: dark) {
            .category-btn {
                background: var(--light);
                border: 2px solid var(--gray-200);
                color: var(--dark);
            }
        }

        .category-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .category-btn.active {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border-color: transparent;
            box-shadow: var(--shadow-md);
        }

        /* PRODUCTS GRID */
        .products-section {
            padding: 2rem 0;
            max-width: 1200px;
            margin: 0 auto;
            width: 95%;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            padding: 1rem;
        }

        .product-card {
            background: var(--light);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border: 1px solid var(--gray-200);
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .product-card::before {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(45deg, var(--primary), var(--accent), var(--gold));
            border-radius: var(--radius);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .product-card:hover::before {
            opacity: 0.3;
        }

        .product-image {
            height: 250px;
            background: linear-gradient(135deg, var(--primary-light), var(--gray-200));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .product-card:hover .product-image img {
            transform: scale(1.05);
        }

        .product-content {
            padding: 1.5rem;
        }

        .product-category {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .product-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .product-description {
            color: var(--gray-600);
            font-size: 0.875rem;
            line-height: 1.5;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
        }

        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary);
            font-family: 'Montserrat', sans-serif;
        }

        .stock-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .in-stock {
            background: rgba(78, 205, 196, 0.1);
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        .low-stock {
            background: rgba(255, 209, 102, 0.1);
            color: var(--gold);
            border: 1px solid var(--gold);
        }

        .out-stock {
            background: rgba(255, 107, 139, 0.1);
            color: var(--primary);
            border: 1px solid var(--primary);
        }

        .btn-add-to-cart {
            width: 100%;
            margin-top: 1rem;
            padding: 0.75rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-add-to-cart:hover {
            background: linear-gradient(135deg, var(--accent), var(--primary));
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-add-to-cart:disabled {
            background: var(--gray-200);
            color: var(--gray-600);
            cursor: not-allowed;
            transform: none;
        }

        .no-products {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--gray-600);
            grid-column: 1 / -1;
        }

        .no-products i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--primary);
            opacity: 0.5;
        }

        .no-products h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        /* FOOTER ÉLÉGANT */
        .footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 3rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        @media (min-width: 768px) {
            .footer-content {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .footer-section h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--gold);
        }

        .footer-section p, .footer-section a {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.75rem;
            display: block;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-section a:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer-section i {
            margin-right: 10px;
            color: var(--gold);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            margin-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
            max-width: 1200px;
            margin: 2rem auto 0;
            padding: 2rem 2rem 0;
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
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1.5rem;
            }
        }

        @media (max-width: 992px) {
            header {
                padding: 20px 40px;
            }
            
            .hero {
                padding: 3rem 1rem;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }
            
            header nav {
                gap: 20px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .header-right {
                gap: 15px;
            }
            
            .hero {
                padding: 2rem 1rem;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .categories-filter {
                gap: 0.5rem;
            }
            
            .category-btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .products-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .hero h1 {
                font-size: 1.75rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .categories-filter-section h2 {
                font-size: 1.5rem;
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

    <!-- Theme Toggle -->
    <div class="theme-toggle">
        <button class="theme-btn" id="themeToggle" aria-label="Toggle dark mode">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <!-- NAVBAR NOVAWEAR -->
    <header>
        <div class="logo">NovaWear</div>
        <nav>
            <a href="{{ url('/dashboard') }}">Accueil</a>
            <a href="{{ route('shop') }}" style="color: var(--primary);">Boutique</a>
            <a href="{{ route('about') }}">À propos</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>
        <a href="{{ route('user.panier') }}" class="cart-icon" style="text-decoration: none; color: inherit;">
    <i class="fas fa-shopping-cart"></i>
    <span class="cart-badge" id="cartCount">0</span>
</a>
            
            <!-- Bouton de déconnexion -->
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

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Notre Collection Exclusive</h1>
            <p>Découvrez des pièces uniques qui célèbrent l'élégance féminine. Chaque création est pensée pour sublimer votre style au quotidien.</p>
        </div>
    </section>

    <!-- Categories Filter -->
    <section class="categories-filter-section">
        <h2>Filtrer par catégorie</h2>
        <div class="categories-filter">
            <button class="category-btn active" onclick="filterProducts('all')">Toutes les collections</button>
            @foreach($categories as $category)
            <button class="category-btn" onclick="filterProducts('{{ $category->id }}')">
                {{ $category->name }}
                @if(isset($category->products_count))
                <span style="font-size: 0.8em; opacity: 0.8;">({{ $category->products_count }})</span>
                @endif
            </button>
            @endforeach
        </div>
    </section>

    <!-- Products Grid -->
    <section class="products-section">
        <div id="productsContainer">
            @if($products->isEmpty())
            <div class="no-products">
                <i class="fas fa-box-open"></i>
                <h3>Aucun produit disponible pour le moment</h3>
                <p>Revenez bientôt pour découvrir nos nouvelles collections !</p>
            </div>
            @else
            <div class="products-grid">
                @foreach($products as $product)
                <div class="product-card" data-category="{{ $product->category_id }}" id="product-{{ $product->id }}">
                    <div class="product-image">
                        @if($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @else
                        <div style="display: flex; align-items: center; justify-content: center; height: 100%;">
                            <i class="fas fa-tshirt" style="font-size: 4rem; color: var(--primary); opacity: 0.5;"></i>
                        </div>
                        @endif
                    </div>
                    <div class="product-content">
                        <span class="product-category">{{ $product->category->name ?? 'Non catégorisé' }}</span>
                        <h3 class="product-title">{{ $product->name }}</h3>
                        <p class="product-description">{{ $product->description ?? 'Une pièce unique et élégante de notre collection.' }}</p>
                        <div class="product-footer">
                            <span class="product-price">{{ number_format($product->price, 2, ',', ' ') }} dt</span>
                            @if($product->quantity > 10)
                            <span class="stock-badge in-stock">En stock</span>
                            @elseif($product->quantity > 0)
                            <span class="stock-badge low-stock">Stock limité</span>
                            @else
                            <span class="stock-badge out-stock">Épuisé</span>
                            @endif
                        </div>
                        <button class="btn-add-to-cart" onclick="addToCart('{{ $product->id }}', '{{ addslashes($product->name) }}', {{ $product->price }})" 
                                {{ $product->quantity == 0 ? 'disabled' : '' }}>
                            <i class="fas fa-shopping-cart"></i>
                            {{ $product->quantity > 0 ? 'Ajouter au panier' : 'Rupture de stock' }}
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>NovaWear</h3>
                <p>Mode élégante et moderne pour la femme contemporaine. Des collections uniques pour chaque occasion.</p>
            </div>
            
            <div class="footer-section">
                <h3>Liens rapides</h3>
                <a href="{{ url('/dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
                <a href="{{ route('shop') }}"><i class="fas fa-store"></i> Boutique</a>
                <a href="#"><i class="fas fa-star"></i> Collections</a>
                <a href="{{ url('/contact') }}"><i class="fas fa-envelope"></i> Contact</a>
            </div>
            
            <div class="footer-section">
                <h3>Contact</h3>
                <p><i class="fas fa-phone"></i> +33 1 23 45 67 89</p>
                <p><i class="fas fa-envelope"></i> contact@novawear.com</p>
                <p><i class="fas fa-map-marker-alt"></i> 123 Avenue de la Mode, Paris</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2024 NovaWear. Tous droits réservés.</p>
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

        // Filtrer les produits par catégorie
        function filterProducts(categoryId) {
            // Mettre à jour les boutons actifs
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Filtrer les produits
            const products = document.querySelectorAll('.product-card');
            products.forEach(product => {
                if (categoryId === 'all' || product.dataset.category === categoryId) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
            
            // Vérifier si aucun produit n'est visible
            const visibleProducts = Array.from(products).filter(p => p.style.display !== 'none');
            if (visibleProducts.length === 0) {
                document.getElementById('productsContainer').innerHTML = `
                    <div class="no-products">
                        <i class="fas fa-search"></i>
                        <h3>Aucun produit dans cette catégorie</h3>
                        <p>Essayez une autre catégorie ou revenez plus tard.</p>
                    </div>
                `;
            }
        }
        
        // Gestion du panier
        let cart = JSON.parse(localStorage.getItem('novaWearCart')) || [];
        
        function updateCartCount() {
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = totalItems;
        }
        
       function addToCart(productId, productName, price) {
    // Récupérer l'image du produit
    const productCard = event.target.closest('.product-card');
    const productImage = productCard.querySelector('.product-image img');
    let imageUrl = '';
    
    if (productImage && productImage.src) {
        imageUrl = productImage.src;
    }
    
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            name: productName,
            price: price,
            quantity: 1,
            image: imageUrl // Stocker l'URL de l'image
        });
    }
    
    localStorage.setItem('novaWearCart', JSON.stringify(cart));
    updateCartCount();
    
    // Animation d'ajout
    event.target.innerHTML = '<i class="fas fa-check"></i> Ajouté !';
    event.target.style.background = 'linear-gradient(135deg, var(--accent), var(--primary))';
    setTimeout(() => {
        event.target.innerHTML = '<i class="fas fa-shopping-cart"></i> Ajouter au panier';
        event.target.style.background = 'linear-gradient(135deg, var(--primary), var(--accent))';
    }, 1500);
    
    // Notification
    showNotification(`${productName} a été ajouté au panier !`);
}
        
        function viewCart() {
            if (cart.length === 0) {
                alert('Votre panier est vide. Ajoutez des produits pour commencer vos achats !');
            } else {
                // Ici, vous pouvez rediriger vers la page panier
                 window.location.href = '/panier';
                alert(`Vous avez ${cart.length} article(s) dans votre panier.\nTotal: ${calculateCartTotal().toFixed(2)} €`);
            }
        }
        
        function calculateCartTotal() {
            return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
        }
        
        function showNotification(message) {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, var(--primary), var(--accent));
                color: white;
                padding: 1rem 1.5rem;
                border-radius: var(--radius);
                box-shadow: var(--shadow-md);
                z-index: 1000;
                animation: slideIn 0.3s ease;
                display: flex;
                align-items: center;
                gap: 10px;
            `;
            notification.innerHTML = `
                <i class="fas fa-check-circle"></i>
                <span>${message}</span>
            `;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
        
        // Recherche
        function openSearch() {
            const searchTerm = prompt('Que cherchez-vous ?');
            if (searchTerm) {
                const products = document.querySelectorAll('.product-card');
                products.forEach(product => {
                    const title = product.querySelector('.product-title').textContent.toLowerCase();
                    const description = product.querySelector('.product-description').textContent.toLowerCase();
                    
                    if (title.includes(searchTerm.toLowerCase()) || description.includes(searchTerm.toLowerCase())) {
                        product.style.display = 'block';
                        product.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        product.style.animation = 'highlight 2s ease-in-out';
                        setTimeout(() => {
                            product.style.animation = '';
                        }, 2000);
                    } else {
                        product.style.display = 'none';
                    }
                });
            }
        }
        
        // Confirmation avant déconnexion
        document.querySelector('.logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
                e.preventDefault();
            }
        });
        
        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            loadThemePreference();
            updateCartCount();
            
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
            
            // Vérifier si l'URL contient un hash pour un produit spécifique
            if (window.location.hash) {
                const productId = window.location.hash.replace('#product-', '');
                const productElement = document.getElementById(`product-${productId}`);
                if (productElement) {
                    productElement.scrollIntoView({ behavior: 'smooth' });
                    productElement.style.animation = 'highlight 2s ease-in-out';
                    setTimeout(() => {
                        productElement.style.animation = '';
                    }, 2000);
                }
            }
        });
    </script>
    
    <style>
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        @keyframes highlight {
            0% { box-shadow: 0 0 0 0 rgba(255, 107, 139, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(255, 107, 139, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 107, 139, 0); }
        }
    </style>
</body>
</html>