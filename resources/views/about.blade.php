<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À Propos - NovaWear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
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

        /* NAVBAR NOVAWEAR */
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

        /* Hero Section */
        .hero-about {
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), 
                        linear-gradient(135deg, var(--primary), var(--secondary), var(--accent));
            color: white;
            text-align: center;
            padding: 6rem 2rem;
            position: relative;
            overflow: hidden;
        }

        .hero-about::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 107, 139, 0.3), rgba(110, 93, 107, 0.3), rgba(78, 205, 196, 0.3));
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .hero-about h1 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }

        .hero-about p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.8;
        }

        /* Mission Section */
        .mission-section {
            padding: 5rem 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .mission-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 4rem;
            align-items: center;
            padding: 0 2rem;
        }

        @media (min-width: 1024px) {
            .mission-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        .mission-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .mission-content p {
            color: var(--gray-600);
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .mission-list {
            list-style: none;
            margin: 2rem 0;
        }

        .mission-list li {
            display: flex;
            align-items: center;
            margin-bottom: 1.2rem;
            color: var(--dark);
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .mission-list i {
            color: var(--primary);
            margin-right: 1rem;
            font-size: 1.2rem;
            background: var(--primary-light);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mission-image {
            position: relative;
            overflow: hidden;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
        }

        .mission-image img {
            width: 100%;
            border-radius: var(--radius);
            transition: transform 0.5s ease;
        }

        .mission-image:hover img {
            transform: scale(1.05);
        }

        .mission-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, transparent 40%, rgba(255, 107, 139, 0.1) 50%, transparent 60%);
            animation: shimmer 3s infinite;
            z-index: 1;
            border-radius: var(--radius);
        }

        /* Valeurs Section */
        .valeurs-section {
            background: var(--light);
            padding: 5rem 0;
            position: relative;
            overflow: hidden;
        }

        .valeurs-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, var(--primary-light) 0%, transparent 100%);
            opacity: 0.1;
        }

        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            z-index: 1;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 1rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .section-title p {
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
            font-size: 1.1rem;
        }

        .valeurs-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 1;
        }

        @media (min-width: 768px) {
            .valeurs-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .valeur-card {
            background: var(--light);
            padding: 2.5rem;
            border-radius: var(--radius);
            text-align: center;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .valeur-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .valeur-card::before {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(45deg, var(--primary), var(--accent), var(--gold));
            border-radius: var(--radius);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .valeur-card:hover::before {
            opacity: 0.2;
        }

        .valeur-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: white;
            font-size: 1.8rem;
            transition: transform 0.3s ease;
        }

        .valeur-card:hover .valeur-icon {
            transform: scale(1.1) rotate(10deg);
        }

        .valeur-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 1rem;
        }

        .valeur-card p {
            color: var(--gray-600);
            line-height: 1.6;
        }

        /* Statistiques */
        .stats-section {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }

        .stats-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 3rem;
            text-align: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 1;
        }

        @media (min-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .stat-item {
            padding: 2rem;
            border-radius: var(--radius);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .stat-item:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .stat-item p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
        }

        /* Équipe Section */
        .equipe-section {
            padding: 5rem 0;
            max-width: 1200px;
            margin: 0 auto;
        }

        .equipe-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 3rem;
            padding: 0 2rem;
        }

        @media (min-width: 640px) {
            .equipe-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .equipe-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        .membre-card {
            text-align: center;
            padding: 2rem;
            border-radius: var(--radius);
            background: var(--light);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--gray-200);
            transition: all 0.4s ease;
        }

        .membre-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: transparent;
        }

        .membre-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            overflow: hidden;
            border: 4px solid var(--gray-200);
            transition: all 0.3s ease;
            position: relative;
        }

        .membre-card:hover .membre-image {
            border-color: var(--primary);
            transform: scale(1.05);
        }

        .membre-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, transparent 40%, rgba(255, 107, 139, 0.2) 50%, transparent 60%);
            animation: shimmer 3s infinite;
            border-radius: 50%;
        }

        .membre-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: relative;
            z-index: 1;
        }

        .membre-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .membre-card p {
            color: var(--gray-600);
            font-style: italic;
            margin-bottom: 1rem;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icons a {
            width: 36px;
            height: 36px;
            background: var(--gray-200);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icons a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--dark), #1a1a1a);
            color: white;
            padding: 5rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23FF6B8B' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 1;
        }

        .cta-content h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }

        .cta-content p {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .btn-cta {
            display: inline-block;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            padding: 1rem 3rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 0.75rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: var(--shadow-md);
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, var(--accent), var(--primary));
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, var(--secondary), #5D536B);
            color: white;
            padding: 4rem 0 2rem;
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

        @keyframes shimmer {
            0% { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }

        /* Responsive */
        @media (max-width: 992px) {
            header {
                padding: 20px 40px;
            }
            
            .hero-about h1 {
                font-size: 2.5rem;
            }
            
            .mission-content h2,
            .section-title h2 {
                font-size: 2rem;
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
            
            .hero-about {
                padding: 4rem 1rem;
            }
            
            .hero-about h1 {
                font-size: 2rem;
            }
            
            .mission-grid,
            .valeurs-grid,
            .stats-grid {
                padding: 0 1rem;
            }
        }

        @media (max-width: 480px) {
            .hero-about h1 {
                font-size: 1.75rem;
            }
            
            .stat-item h3 {
                font-size: 2.5rem;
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
            <a href="{{ route('shop') }}">Boutique</a>
            <a href="{{ url('/about') }}" style="color: var(--primary);">À propos</a>
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>
        <div class="header-right">
            <div class="header-icons">
                <i class="fas fa-search"></i>
                <div class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-badge">3</span>
                </div>
            </div>
            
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
    <section class="hero-about">
        <div class="hero-content">
            <h1>Notre Histoire</h1>
            <p>Depuis 2018, NovaWear redéfinit l'élégance moderne. Notre passion pour la mode et l'innovation nous guide chaque jour pour créer des collections uniques.</p>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="mission-section">
        <div class="mission-grid">
            <div class="mission-content">
                <h2>Notre Mission</h2>
                <p>Chez <strong>NovaWear</strong>, nous croyons que la mode devrait être à la fois élégante, confortable et accessible. Notre mission est de révolutionner votre garde-robe avec :</p>
                
                <ul class="mission-list">
                    <li><i class="fas fa-check"></i> Des designs exclusifs créés par nos stylistes talentueux</li>
                    <li><i class="fas fa-check"></i> Des matières premium et durables pour un confort optimal</li>
                    <li><i class="fas fa-check"></i> Une livraison express dans toute l'Europe</li>
                    <li><i class="fas fa-check"></i> Des collections éco-responsables et éthiques</li>
                    <li><i class="fas fa-check"></i> Un service client dédié disponible 7j/7</li>
                </ul>
                
                <p>Nous ne créons pas simplement des vêtements, nous concevons des expériences qui célèbrent votre individualité et votre style unique.</p>
            </div>
            
            <div class="mission-image">
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Notre équipe NovaWear">
            </div>
        </div>
    </section>

    <!-- Valeurs Section -->
    <section class="valeurs-section">
        <div class="section-title">
            <h2>Nos Valeurs Fondamentales</h2>
            <p>Ces principes guident chacune de nos créations et décisions quotidiennes</p>
        </div>
        
        <div class="valeurs-grid">
            <div class="valeur-card">
                <div class="valeur-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Excellence du Design</h3>
                <p>Chaque pièce NovaWear est conçue avec une attention méticuleuse aux détails, alliant esthétique contemporaine et fonctionnalité.</p>
            </div>
            
            <div class="valeur-card">
                <div class="valeur-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3>Mode Responsable</h3>
                <p>Nous nous engageons pour une mode durable avec des matériaux écologiques et des processus de production respectueux de l'environnement.</p>
            </div>
            
            <div class="valeur-card">
                <div class="valeur-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3>Expérience Client</h3>
                <p>Votre satisfaction est notre priorité. Nous créons des expériages d'achat mémorables du premier clic à la réception de votre commande.</p>
            </div>
        </div>
    </section>

    <!-- Statistiques -->
    <section class="stats-section">
        <div class="stats-grid">
            <div class="stat-item">
                <h3>6+</h3>
                <p>Années d'innovation</p>
            </div>
            
            <div class="stat-item">
                <h3>25K+</h3>
                <p>Clients élégants</p>
            </div>
            
            <div class="stat-item">
                <h3>50+</h3>
                <p>Designers talentueux</p>
            </div>
            
            <div class="stat-item">
                <h3>24/7</h3>
                <p>Style disponible</p>
            </div>
        </div>
    </section>

    <!-- Équipe Section -->
    <section class="equipe-section">
        <div class="section-title">
            <h2>Notre Équipe Créative</h2>
            <p>Les talents derrière les collections NovaWear</p>
        </div>
        
        <div class="equipe-grid">
            <div class="membre-card">
                <div class="membre-image">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Sophie Martin">
                </div>
                <h3>Sophie Martin</h3>
                <p>Directrice Artistique</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
            <div class="membre-card">
                <div class="membre-image">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Thomas Lefèvre">
                </div>
                <h3>Thomas Lefèvre</h3>
                <p>Responsable Design</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
            <div class="membre-card">
                <div class="membre-image">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Clara Dubois">
                </div>
                <h3>Clara Dubois</h3>
                <p>Styliste Senior</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
            
            <div class="membre-card">
                <div class="membre-image">
                    <img src="https://images.unsplash.com/photo-1507591064344-4c6ce005-128b-97dc4c0b8c6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Marc Bernard">
                </div>
                <h3>Marc Bernard</h3>
                <p>Responsable Production</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-content">
            <h2>Rejoignez la Révolution de la Mode</h2>
            <p>Découvrez nos collections exclusives et laissez-vous inspirer par l'élégance moderne de NovaWear. Abonnez-vous à notre newsletter pour recevoir en avant-première nos nouveautés et offres spéciales.</p>
            <button class="btn-cta" onclick="window.location.href='{{ route('shop') }}'">
                <i class="fas fa-shopping-bag"></i> Explorer la Collection
            </button>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>NovaWear</h3>
                <p>Redéfinir l'élégance moderne avec des collections uniques et des designs innovants pour la femme contemporaine.</p>
            </div>
            
            <div class="footer-section">
                <h3>Liens rapides</h3>
                <a href="{{ url('/dashboard') }}"><i class="fas fa-home"></i> Accueil</a>
                <a href="{{ route('shop') }}"><i class="fas fa-store"></i> Boutique</a>
                <a href="{{ url('/about') }}"><i class="fas fa-info-circle"></i> À Propos</a>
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

        // Confirmation avant déconnexion
        document.querySelector('.logout-form')?.addEventListener('submit', function(e) {
            if (!confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
                e.preventDefault();
            }
        });

        // Search icon functionality
        document.querySelector('.fa-search').addEventListener('click', () => {
            const searchInput = prompt('Que cherchez-vous?');
            if (searchInput) {
                alert(`Recherche pour: ${searchInput}\n\n(Cette fonctionnalité serait implémentée dans une application complète)`);
            }
        });

        // Initialize everything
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

            // Add hover effects to team cards
            document.querySelectorAll('.membre-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    const socialIcons = this.querySelector('.social-icons');
                    if (socialIcons) {
                        socialIcons.style.opacity = '1';
                        socialIcons.style.transform = 'translateY(0)';
                    }
                });
                
                card.addEventListener('mouseleave', function() {
                    const socialIcons = this.querySelector('.social-icons');
                    if (socialIcons) {
                        socialIcons.style.opacity = '0.8';
                        socialIcons.style.transform = 'translateY(10px)';
                    }
                });
            });

            // Initialize social icons animation
            document.querySelectorAll('.social-icons').forEach(icons => {
                icons.style.opacity = '0.8';
                icons.style.transform = 'translateY(10px)';
                icons.style.transition = 'all 0.3s ease';
            });
        });
    </script>
</body>
</html>