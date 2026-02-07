<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mon Compte - Boutique Fashion</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    <style>
        :root {
            --primary: #7c3aed;
            --primary-dark: #6d28d9;
            --secondary: #f59e0b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1e293b;
            --light: #f8fafc;
            --sidebar-width: 280px;
            --header-height: 70px;
            --ecom-primary: #8b5cf6;
            --ecom-secondary: #ec4899;
            --fashion-pink: #ec4899;
            --fashion-purple: #8b5cf6;
            --fashion-teal: #14b8a6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8fafc;
            color: #334155;
            min-height: 100vh;
        }

        .dark body {
            background: #0f172a;
            color: #cbd5e1;
        }

        .client-dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Client */
        .client-sidebar {
            width: var(--sidebar-width);
            background: white;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.05);
            position: fixed;
            height: 100vh;
            transition: all 0.3s ease;
            z-index: 100;
            overflow-y: auto;
        }

        .dark .client-sidebar {
            background: #1e293b;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.2);
        }

        .client-sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
        }

        .dark .client-sidebar-header {
            border-bottom-color: #334155;
        }

        .client-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: white;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--fashion-purple);
            font-size: 2rem;
            font-weight: 700;
            border: 4px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .client-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.25rem;
        }

        .client-email {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.9);
        }

        .client-menu {
            padding: 1.5rem;
        }

        .menu-section {
            margin-bottom: 1.5rem;
        }

        .menu-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #94a3b8;
            font-weight: 600;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
            padding-left: 0.5rem;
        }

        .dark .menu-title {
            color: #64748b;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            color: #64748b;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            border: 1px solid transparent;
        }

        .dark .menu-item {
            color: #94a3b8;
        }

        .menu-item:hover {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(236, 72, 153, 0.1));
            color: var(--fashion-purple);
            border-color: rgba(139, 92, 246, 0.2);
            transform: translateX(5px);
        }

        .menu-item.active {
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
            color: white;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
            border-color: transparent;
        }

        .menu-icon {
            width: 20px;
            height: 20px;
            stroke-width: 1.5;
        }

        .menu-badge {
            margin-left: auto;
            background: var(--danger);
            color: white;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            min-width: 24px;
            text-align: center;
        }

        .client-wallet {
            padding: 1.5rem;
            margin: 1.5rem;
            background: linear-gradient(135deg, #1e293b, #334155);
            border-radius: 16px;
            color: white;
        }

        .dark .client-wallet {
            background: linear-gradient(135deg, #334155, #475569);
        }

        .wallet-label {
            font-size: 0.875rem;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 0.5rem;
        }

        .wallet-amount {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .wallet-btn {
            width: 100%;
            padding: 0.75rem;
            background: white;
            color: var(--fashion-purple);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .wallet-btn:hover {
            background: #f8fafc;
            transform: translateY(-2px);
        }

        /* Main Content */
        .client-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header */
        .client-header {
            height: var(--header-height);
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .dark .client-header {
            background: rgba(30, 41, 59, 0.95);
            border-bottom-color: #334155;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .welcome-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .dark .welcome-title {
            background: linear-gradient(135deg, #c4b5fd, #f0abfc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-subtitle {
            font-size: 0.875rem;
            color: #64748b;
        }

        .dark .welcome-subtitle {
            color: #94a3b8;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .cart-btn {
            position: relative;
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
            border: none;
            cursor: pointer;
            padding: 0.625rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cart-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.3);
        }

        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            font-size: 0.75rem;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            font-weight: 600;
        }

        .dark .cart-count {
            border-color: #1e293b;
        }

        .notification-btn {
            position: relative;
            background: #f1f5f9;
            border: none;
            cursor: pointer;
            padding: 0.625rem;
            border-radius: 10px;
            transition: all 0.3s ease;
            color: #64748b;
        }

        .dark .notification-btn {
            background: #334155;
            color: #94a3b8;
        }

        .notification-btn:hover {
            background: var(--fashion-purple);
            color: white;
            transform: translateY(-2px);
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--danger);
            color: white;
            font-size: 0.75rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        .dark .notification-badge {
            border-color: #1e293b;
        }

        /* Content Area */
        .client-content {
            padding: 2rem;
            flex: 1;
        }

        /* Fashion Hero Banner */
        .fashion-hero {
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
            border-radius: 20px;
            padding: 2.5rem;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .fashion-hero::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }

        .hero-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 1;
        }

        .hero-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .hero-btn {
            padding: 0.875rem 2rem;
            background: white;
            color: var(--fashion-purple);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .hero-btn:hover {
            background: #f8fafc;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }

        /* Stats Cards */
        .client-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .client-stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .dark .client-stat-card {
            background: #1e293b;
            border-color: #334155;
        }

        .client-stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .dark .client-stat-card:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon.orders { 
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(139, 92, 246, 0.2));
            color: var(--fashion-purple);
        }
        .stat-icon.wishlist { 
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.1), rgba(236, 72, 153, 0.2));
            color: var(--fashion-pink);
        }
        .stat-icon.reviews { 
            background: linear-gradient(135deg, rgba(20, 184, 166, 0.1), rgba(20, 184, 166, 0.2));
            color: var(--fashion-teal);
        }
        .stat-icon.points { 
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(245, 158, 11, 0.2));
            color: var(--warning);
        }

        .stat-content {
            flex: 1;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .dark .stat-value {
            color: #f1f5f9;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #64748b;
            font-weight: 500;
        }

        .dark .stat-label {
            color: #94a3b8;
        }

        /* Fashion Grid */
        .fashion-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        @media (max-width: 1200px) {
            .fashion-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Recent Orders */
        .recent-orders {
            background: white;
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .dark .recent-orders {
            background: #1e293b;
            border-color: #334155;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark);
            font-family: 'Poppins', sans-serif;
        }

        .dark .section-title {
            color: #f1f5f9;
        }

        .view-all {
            color: var(--fashion-purple);
            font-weight: 600;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }

        .view-all:hover {
            color: var(--fashion-pink);
            transform: translateX(5px);
        }

        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .order-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .dark .order-item {
            background: #2d3748;
            border-color: #4b5563;
        }

        .order-item:hover {
            transform: translateX(5px);
            border-color: var(--fashion-purple);
        }

        .order-image {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1.25rem;
        }

        .order-info {
            flex: 1;
        }

        .order-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--dark);
        }

        .dark .order-name {
            color: #f1f5f9;
        }

        .order-details {
            font-size: 0.875rem;
            color: #64748b;
        }

        .dark .order-details {
            color: #94a3b8;
        }

        .order-status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-delivered {
            background: #d1fae5;
            color: #065f46;
        }

        .dark .status-delivered {
            background: #064e3b;
            color: #a7f3d0;
        }

        .status-processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .dark .status-processing {
            background: #1e3a8a;
            color: #93c5fd;
        }

        .status-shipped {
            background: #fef3c7;
            color: #92400e;
        }

        .dark .status-shipped {
            background: #78350f;
            color: #fcd34d;
        }

        /* Wishlist Sidebar */
        .wishlist-sidebar {
            background: white;
            border-radius: 20px;
            padding: 1.75rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .dark .wishlist-sidebar {
            background: #1e293b;
            border-color: #334155;
        }

        .wishlist-items {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .wishlist-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .dark .wishlist-item {
            background: #2d3748;
            border-color: #4b5563;
        }

        .wishlist-item:hover {
            transform: translateY(-2px);
            border-color: var(--fashion-pink);
        }

        .wishlist-image {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            background: linear-gradient(135deg, var(--fashion-pink), #f97316);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .wishlist-info {
            flex: 1;
        }

        .wishlist-name {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--dark);
            margin-bottom: 0.25rem;
        }

        .dark .wishlist-name {
            color: #f1f5f9;
        }

        .wishlist-price {
            font-size: 0.875rem;
            color: var(--fashion-purple);
            font-weight: 700;
        }

        .wishlist-remove {
            background: none;
            border: none;
            color: #ef4444;
            cursor: pointer;
            padding: 0.25rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .wishlist-remove:hover {
            background: rgba(239, 68, 68, 0.1);
        }

        /* Recommended Products */
        .recommended-section {
            margin-top: 2rem;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }

        .product-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            text-align: center;
        }

        .dark .product-card {
            background: #1e293b;
            border-color: #334155;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--fashion-purple);
        }

        .product-image {
            width: 100%;
            height: 150px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 2rem;
        }

        .product-name {
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .dark .product-name {
            color: #f1f5f9;
        }

        .product-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--fashion-purple);
            margin-bottom: 1rem;
        }

        .product-btn {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, var(--fashion-purple), var(--fashion-pink));
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .product-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.3);
        }

        /* Footer */
        .client-footer {
            padding: 1.5rem 2rem;
            text-align: center;
            color: #94a3b8;
            font-size: 0.875rem;
            border-top: 1px solid #e2e8f0;
            background: white;
        }

        .dark .client-footer {
            background: #1e293b;
            border-top-color: #334155;
            color: #64748b;
        }

        /* Mobile Menu Toggle */
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: background 0.2s ease;
            color: #64748b;
        }

        .mobile-toggle:hover {
            background: #f1f5f9;
        }

        .dark .mobile-toggle {
            color: #94a3b8;
        }

        .dark .mobile-toggle:hover {
            background: #334155;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .fashion-grid {
                grid-template-columns: 1fr;
            }
            
            .client-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .client-sidebar {
                transform: translateX(-100%);
            }

            .client-sidebar.active {
                transform: translateX(0);
            }

            .client-main {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .client-header {
                padding: 0 1rem;
            }

            .client-content {
                padding: 1rem;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .client-stats {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .products-grid {
                grid-template-columns: 1fr;
            }

            .header-right {
                gap: 1rem;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        /* Fashion Tags */
        .fashion-tag {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: rgba(139, 92, 246, 0.1);
            color: var(--fashion-purple);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .dark .fashion-tag {
            background: rgba(139, 92, 246, 0.2);
        }

        /* Fashion Collection */
        .collection-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: var(--fashion-pink);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="client-dashboard">
        <!-- Client Sidebar -->
        <aside class="client-sidebar">
            <div class="client-sidebar-header">
                <div class="client-avatar">JD</div>
                <h3 class="client-name">Jean Dupont</h3>
                <p class="client-email">jean.dupont@email.com</p>
            </div>
            
            <nav class="client-menu">
                <div class="menu-section">
                    <div class="menu-title">Mon Compte</div>
                    <a href="#" class="menu-item active">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Tableau de bord
                    </a>
                    <a href="#" class="menu-item">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Mon Profil
                    </a>
                    <a href="#" class="menu-item">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        Sécurité
                    </a>
                </div>
                
                <div class="menu-section">
                    <div class="menu-title">Mes Achats</div>
                    <a href="#" class="menu-item">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Commandes
                        <span class="menu-badge">3</span>
                    </a>
                    <a href="#" class="menu-item">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        Wishlist
                        <span class="menu-badge">8</span>
                    </a>
                    <a href="#" class="menu-item">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                        </svg>
                        Avis & Notes
                    </a>
                </div>
                
                <div class="menu-section">
                    <div class="menu-title">Avantages</div>
                    <a href="#" class="menu-item">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Points Fidélité
                        <span class="menu-badge">1,250</span>
                    </a>
                    <a href="#" class="menu-item">
                        <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Coupons
                        <span class="menu-badge">2</span>
                    </a>
                </div>

                <div class="client-wallet">
                    <div class="wallet-label">Mon Solde</div>
                    <div class="wallet-amount">€ 245.00</div>
                    <button class="wallet-btn">Recharger le portefeuille</button>
                </div>

                <div class="menu-section">
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <a href="{{ route('logout') }}" 
                           onclick="event.preventDefault(); this.closest('form').submit();" 
                           class="menu-item">
                            <svg class="menu-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            Déconnexion
                        </a>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="client-main">
            <!-- Header -->
            <header class="client-header">
                <div class="header-left">
                    <button class="mobile-toggle" id="mobileToggle">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="welcome-title">Bienvenue, Jean ! 👋</h1>
                        <p class="welcome-subtitle">Voici votre tableau de bord personnel</p>
                    </div>
                </div>
                
                <div class="header-right">
                    <button class="notification-btn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="notification-badge">3</span>
                    </button>
                    
                    <button class="cart-btn">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="cart-count">5</span>
                    </button>
                </div>
            </header>

            <!-- Content Area -->
            <div class="client-content">
                <!-- Fashion Hero Banner -->
                <div class="fashion-hero fade-in">
                    <h2 class="hero-title">Collection Printemps 2024 🌸</h2>
                    <p class="hero-subtitle">Découvrez les nouvelles tendances mode avec -20% sur votre première commande</p>
                    <button class="hero-btn">Voir la collection</button>
                    <div class="fashion-tag">Nouveauté</div>
                    <div class="fashion-tag">Tendance</div>
                    <div class="fashion-tag">Exclusif</div>
                </div>

                <!-- Client Stats -->
                <div class="client-stats fade-in">
                    <div class="client-stat-card">
                        <div class="stat-icon orders">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">12</div>
                            <div class="stat-label">Commandes actives</div>
                        </div>
                    </div>
                    
                    <div class="client-stat-card">
                        <div class="stat-icon wishlist">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">8</div>
                            <div class="stat-label">Articles en wishlist</div>
                        </div>
                    </div>
                    
                    <div class="client-stat-card">
                        <div class="stat-icon reviews">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">24</div>
                            <div class="stat-label">Avis rédigés</div>
                        </div>
                    </div>
                    
                    <div class="client-stat-card">
                        <div class="stat-icon points">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value">1,250</div>
                            <div class="stat-label">Points fidélité</div>
                        </div>
                    </div>
                </div>

                <!-- Fashion Grid -->
                <div class="fashion-grid">
                    <!-- Recent Orders -->
                    <div class="recent-orders fade-in">
                        <div class="section-header">
                            <h3 class="section-title">🎁 Mes Commandes Récentes</h3>
                            <a href="#" class="view-all">Voir tout →</a>
                        </div>
                        <div class="orders-list">
                            @for($i = 1; $i <= 4; $i++)
                            <div class="order-item">
                                <div class="order-image">P{{ $i }}</div>
                                <div class="order-info">
                                    <div class="order-name">Produit Fashion {{ $i }}</div>
                                    <div class="order-details">
                                        Commande #ORD{{ str_pad($i, 6, '0', STR_PAD_LEFT) }} • 
                                        {{ now()->subDays(rand(1, 7))->format('d/m/Y') }}
                                    </div>
                                </div>
                                <div class="order-status {{ ['status-delivered', 'status-processing', 'status-shipped'][rand(0, 2)] }}">
                                    @php
                                        $statuses = ['Livré', 'En cours', 'Expédié'];
                                        echo $statuses[rand(0, 2)];
                                    @endphp
                                </div>
                            </div>
                            @endfor
                        </div>
                    </div>

                    <!-- Wishlist Sidebar -->
                    <div class="wishlist-sidebar fade-in">
                        <div class="section-header">
                            <h3 class="section-title">❤️ Ma Wishlist</h3>
                            <a href="#" class="view-all">Voir tout →</a>
                        </div>
                        <div class="wishlist-items">
                            @for($i = 1; $i <= 3; $i++)
                            <div class="wishlist-item">
                                <div class="wishlist-image">W{{ $i }}</div>
                                <div class="wishlist-info">
                                    <div class="wishlist-name">Article Fashion {{ $i }}</div>
                                    <div class="wishlist-price">€ {{ rand(30, 150) }},00</div>
                                </div>
                                <button class="wishlist-remove">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Recommended Products -->
                <div class="recommended-section fade-in">
                    <div class="section-header">
                        <h3 class="section-title">✨ Recommandé pour vous</h3>
                        <a href="#" class="view-all">Tout voir →</a>
                    </div>
                    <div class="products-grid">
                        @for($i = 1; $i <= 4; $i++)
                        <div class="product-card">
                            <div class="collection-badge">Nouveau</div>
                            <div class="product-image">F{{ $i }}</div>
                            <h4 class="product-name">Produit Exclusif {{ $i }}</h4>
                            <div class="product-price">€ {{ rand(40, 200) }},00</div>
                            <button class="product-btn">Ajouter au panier</button>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="client-footer">
                <p>© 2024 Fashion Art Boutique. Tous droits réservés. | Mode & Élégance depuis 2010</p>
            </footer>
        </main>
    </div>

    <!-- JavaScript -->
    <script>
        // Mobile Menu Toggle
        document.getElementById('mobileToggle').addEventListener('click', function() {
            document.querySelector('.client-sidebar').classList.toggle('active');
        });

        // Active Navigation
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (this.classList.contains('logout-btn')) return;
                
                e.preventDefault();
                document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
                
                // Close sidebar on mobile after selection
                if (window.innerWidth <= 768) {
                    document.querySelector('.client-sidebar').classList.remove('active');
                }
            });
        });

        // Notification Bell
        const notificationBtn = document.querySelector('.notification-btn');
        if (notificationBtn) {
            notificationBtn.addEventListener('click', function() {
                alert('Vous avez 3 notifications\n• Nouvelle collection disponible\n• Commande expédiée\n• Code promo: SPRING20');
            });
        }

        // Cart Button
        const cartBtn = document.querySelector('.cart-btn');
        if (cartBtn) {
            cartBtn.addEventListener('click', function() {
                alert('Votre panier contient 5 articles\nTotal: € 245,00\n➜ Voir le panier');
            });
        }

        // Hero Button
        const heroBtn = document.querySelector('.hero-btn');
        if (heroBtn) {
            heroBtn.addEventListener('click', function() {
                alert('Redirection vers la collection Printemps 2024');
            });
        }

        // Product Buttons
        document.querySelectorAll('.product-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const productName = this.closest('.product-card').querySelector('.product-name').textContent;
                alert(`"${productName}" a été ajouté à votre panier !`);
            });
        });

        // Wishlist Remove Buttons
        document.querySelectorAll('.wishlist-remove').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                const item = this.closest('.wishlist-item');
                const itemName = item.querySelector('.wishlist-name').textContent;
                
                if (confirm(`Retirer "${itemName}" de votre wishlist ?`)) {
                    item.style.opacity = '0';
                    item.style.transform = 'translateX(-20px)';
                    setTimeout(() => {
                        item.remove();
                        updateWishlistCount();
                    }, 300);
                }
            });
        });

        // Wallet Button
        const walletBtn = document.querySelector('.wallet-btn');
        if (walletBtn) {
            walletBtn.addEventListener('click', function() {
                alert('Redirection vers la page de recharge du portefeuille');
            });
        }

        // Update wishlist count
        function updateWishlistCount() {
            const wishlistItems = document.querySelectorAll('.wishlist-item').length;
            const badge = document.querySelector('.menu-item:nth-child(2) .menu-badge');
            if (badge) {
                badge.textContent = wishlistItems;
            }
        }

        // Fashion tags animation
        const fashionTags = document.querySelectorAll('.fashion-tag');
        fashionTags.forEach((tag, index) => {
            tag.style.animationDelay = `${index * 0.1}s`;
            tag.classList.add('fade-in');
        });

        // Simulate live updates
        function updateCartCount() {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                const current = parseInt(cartCount.textContent);
                const change = Math.random() > 0.7 ? 1 : 0;
                cartCount.textContent = Math.max(0, current + change);
                cartCount.style.animation = 'none';
                setTimeout(() => {
                    cartCount.style.animation = 'bounce 0.5s';
                }, 10);
            }
        }

        // Random cart updates every 30 seconds
        setInterval(updateCartCount, 30000);

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.client-sidebar');
            const mobileToggle = document.getElementById('mobileToggle');
            
            if (window.innerWidth <= 768 && 
                sidebar && 
                mobileToggle && 
                !sidebar.contains(event.target) && 
                !mobileToggle.contains(event.target) && 
                sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
            }
        });

        // Add bounce animation for cart
        const style = document.createElement('style');
        style.textContent = `
            @keyframes bounce {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.2); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>