<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NovaWear - Gestion Produits</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF6B8B;
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;
            --accent: #4ECDC4;
            --gold: #FFD166;
            --dark: #2A2A2A;
            --light: #FFFFFF;
            --beige: #FFF8F0;
            --gray-100: #F9F9F9;
            --gray-200: #F0F0F0;
            --gray-600: #666666;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --radius: 12px;
            --radius-lg: 20px;
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%);
            color: var(--dark);
            min-height: 100vh;
        }

        /* Colorful background shapes */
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
            opacity: 0.08;
            filter: blur(40px);
        }

        .shape-1 {
            width: 400px;
            height: 400px;
            background: var(--primary);
            top: -100px;
            right: -100px;
        }

        .shape-2 {
            width: 300px;
            height: 300px;
            background: var(--accent);
            bottom: -50px;
            left: -50px;
        }

        .shape-3 {
            width: 200px;
            height: 200px;
            background: var(--gold);
            top: 50%;
            left: 10%;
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

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            position: fixed;
            height: 100vh;
            box-shadow: var(--shadow-sm);
            border-right: 1px solid rgba(255, 107, 139, 0.1);
            z-index: 100;
        }

        .main-content {
            margin-left: 280px;
            min-height: 100vh;
            width: calc(100% - 280px);
        }

        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-circle {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.3);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .store-info {
            font-size: 0.75rem;
            color: var(--secondary);
            margin-top: 0.25rem;
            font-weight: 500;
        }

        .nav-menu {
            padding: 1.5rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1rem;
            color: var(--gray-600);
            text-decoration: none;
            border-radius: var(--radius);
            margin-bottom: 0.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: rgba(255, 107, 139, 0.2);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.3);
            border-color: transparent;
        }

        .nav-link.active:hover {
            transform: translateX(5px);
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--gray-200);
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .logout-btn {
            background: transparent;
            color: var(--secondary);
            border: 2px solid var(--secondary);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
        }

        .logout-btn:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(109, 93, 107, 0.3);
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1.5rem 2rem;
            border-bottom: 1px solid rgba(255, 107, 139, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .header-subtitle {
            color: var(--secondary);
            font-size: 0.875rem;
            font-weight: 500;
        }

        .add-btn {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 25px rgba(255, 107, 139, 0.3);
        }

        .add-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 30px rgba(255, 107, 139, 0.4);
        }

        .content-center {
            padding: 2rem;
            min-height: calc(100vh - 120px);
        }

        /* Card styling */
        .product-card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            border: 1px solid var(--gray-200);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
        }

        .product-card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            background: var(--primary-light);
            padding: 1.25rem 1.5rem;
            border-bottom: 2px solid rgba(255, 107, 139, 0.1);
        }

        .card-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
            margin: 0;
        }

        .card-body {
            padding: 2rem;
        }

        /* Form styling */
        .form-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-sm);
            margin-bottom: 2rem;
            border: 1px solid var(--gray-200);
        }

        .form-label {
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control {
            border-radius: var(--radius);
            border: 1px solid var(--gray-200);
            padding: 0.75rem 1rem;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.1);
            transform: translateY(-1px);
        }

        .form-select {
            border-radius: var(--radius);
            border: 1px solid var(--gray-200);
            padding: 0.75rem 1rem;
            font-family: 'Montserrat', sans-serif;
        }

        .form-text {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        /* Table styling */
        .product-table {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }

        .product-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .product-table th {
            background: var(--primary-light);
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: var(--secondary);
            border-bottom: 2px solid rgba(255, 107, 139, 0.1);
            font-family: 'Playfair Display', serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.875rem;
        }

        .product-table td {
            padding: 1.5rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
            font-weight: 500;
        }

        .product-table tr:hover {
            background: var(--primary-light);
        }

        /* Image styling */
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: var(--radius);
            border: 2px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .product-img:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        /* Badge styling */
        .price-badge {
            background: linear-gradient(135deg, var(--accent), #3bbcb4);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .category-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, var(--primary-light), #FFE4E9);
            color: var(--primary);
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        /* Button styling */
        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-edit {
            color: var(--accent);
            background: rgba(78, 205, 196, 0.1);
        }

        .btn-edit:hover {
            background: var(--accent);
            color: white;
        }

        .btn-delete {
            color: var(--danger);
            background: rgba(239, 68, 68, 0.1);
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
        }

        /* Alert styling */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }

        .alert-success {
            background: linear-gradient(135deg, var(--accent), #3bbcb4);
            color: white;
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: white;
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }

        /* No products styling */
        .no-products {
            text-align: center;
            padding: 4rem;
            color: var(--secondary);
        }

        .no-products i {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
            opacity: 0.7;
        }

        .no-products h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            margin-bottom: 1rem;
            color: var(--dark);
        }

        .no-products p {
            font-size: 1rem;
            color: var(--gray-600);
            max-width: 400px;
            margin: 0 auto;
        }

        /* Form buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 139, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #0da271);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);
        }

        /* Modal styling */
        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: white;
            border-radius: var(--radius) var(--radius) 0 0 !important;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 600;
        }

        .modal-content {
            border-radius: var(--radius-lg) !important;
            border: none;
            box-shadow: var(--shadow-md);
        }

        /* Modern scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #FF8FA3, #3bbcb4);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(100%); }
        }
        
        @keyframes slideOut {
            from { 
                opacity: 1;
                transform: translateX(0);
                max-height: 100px;
            }
            to { 
                opacity: 0;
                transform: translateX(100%);
                max-height: 0;
            }
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                z-index: 1000;
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            
            .content-center {
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
                padding: 1rem;
            }
            
            .add-btn {
                width: 100%;
                justify-content: center;
            }
            
            .product-table {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <!-- Colorful background shapes -->
    <div class="color-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Geometric pattern -->
    <div class="geometric-pattern"></div>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <div class="logo-circle">NW</div>
                    <div>
                        <div class="logo-text">NovaWear</div>
                        <small class="store-info">Admin Dashboard</small>
                    </div>
                </div>
            </div>
            
            <nav class="nav-menu">
                <a href="/dashboard" class="nav-link">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.addcategory') }}" class="nav-link">
                    <i class="fas fa-tags"></i>
                    Catégories
                </a>
                
                <a href="{{ route('admin.addproduct') }}" class="nav-link active">
                    <i class="fas fa-tshirt"></i>
                    Produits
                </a>
            </nav>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <div class="header">
                <div class="header-left">
                    <h1>Gestion des Produits</h1>
                    <p class="header-subtitle">Créez et gérez votre collection avec élégance</p>
                </div>
            </div>

            <!-- Alert Container -->
            <div class="alert-container">
                <div id="liveAlert" class="alert alert-dismissible fade d-none" role="alert">
                    <span id="alertMessage"></span>
                    <button type="button" class="btn-close" onclick="closeAlert()"></button>
                </div>
            </div>

            <!-- Contenu principal -->
            <div class="content-center">
                <!-- Formulaire d'ajout de produit -->
                <div class="form-card" style="animation: fadeIn 0.5s ease-in-out;">
                    <h2 class="mb-4">
                        <i class="fas fa-plus-circle me-2" style="color: var(--primary);"></i>Ajouter un nouveau produit
                    </h2>
                    
                    @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('admin.addproduct.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nom du produit *</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                                       placeholder="Ex: Robe été florale">
                                @error('name')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Prix *</label>
                                <div class="input-group">
                                    <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price') }}" required
                                           placeholder="0.00">
                                    <span class="input-group-text">dt</span>
                                </div>
                                @error('price')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Quantité *</label>
                                <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 0) }}" required>
                                @error('quantity')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Catégorie</label>
                                <select name="category_id" class="form-select">
                                    <option value="">-- Sélectionnez une catégorie --</option>
                                    @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Image du produit</label>
                                <input type="file" name="image" class="form-control" accept="image/*">
                                @error('image')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Formats acceptés : JPG, PNG, GIF (max 2MB)
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      placeholder="Décrivez le produit en détail...">{{ old('description') }}</textarea>
                            <div class="form-text">
                                <i class="fas fa-lightbulb text-warning me-1"></i>
                                Une description détaillée aide vos clients à mieux choisir
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3">
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i>Réinitialiser
                            </button>
                            <button class="btn btn-success" type="submit">
                                <i class="fas fa-save me-1"></i> Enregistrer le produit
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Liste des produits -->
                <div class="product-table" style="animation: fadeIn 0.7s ease-in-out;">
                    <div class="card-header">
                        <h2><i class="fas fa-boxes me-2"></i>Liste des produits</h2>
                    </div>
                    
                    @if($products->isEmpty())
                    <div class="no-products">
                        <i class="fas fa-box-open"></i>
                        <h3>Aucun produit disponible</h3>
                        <p>Commencez par ajouter votre premier produit à la collection</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>N°</th>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Description</th>
                                    <th>Prix</th>
                                    <th>Stock</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productsTableBody">
                                @forelse($products as $index => $p)
                                <tr id="productRow{{ $p->id }}" style="animation: fadeIn 0.5s ease-in-out;">
                                    <td class="fw-bold">#{{ $index + 1 }}</td>
                                    <td>
                                        @if($p->image)
                                            <img src="{{ asset('storage/' . $p->image) }}" 
                                                 alt="{{ $p->name }}" 
                                                 class="product-img"
                                                 onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div style=\"width:80px;height:80px;background:var(--gray-100);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--gray-600);\"><i class=\"fas fa-image\"></i></div>'">
                                        @else
                                            <div class="product-img d-flex align-items-center justify-content-center" 
                                                 style="background: var(--gray-100); color: var(--gray-600);">
                                                <i class="fas fa-image fa-2x"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $p->name }}</div>
                                        @if($p->category)
                                        <div class="category-badge mt-1">{{ $p->category->name }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" 
                                             title="{{ $p->description }}">
                                            {{ $p->description ?: 'Aucune description' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price-badge">{{ number_format($p->price, 2, ',', ' ') }} €</span>
                                    </td>
                                    <td>
                                        @if($p->quantity > 10)
                                        <span class="badge bg-success">{{ $p->quantity }} en stock</span>
                                        @elseif($p->quantity > 0)
                                        <span class="badge bg-warning">{{ $p->quantity }} restants</span>
                                        @else
                                        <span class="badge bg-danger">Rupture</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Bouton Édition -->
                                            <a href="{{ route('admin.edit', $p->id) }}" class="action-btn btn-edit" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <!-- Bouton Suppression AJAX -->
                                            <button type="button" 
                                                    onclick="deleteProduct({{ $p->id }}, '{{ addslashes($p->name) }}')" 
                                                    class="action-btn btn-delete" 
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-box-open fa-2x mb-2"></i>
                                            <p>Aucun produit trouvé</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Fonction pour supprimer un produit via AJAX
        function deleteProduct(productId, productName) {
            if (!confirm(`Êtes-vous sûr de vouloir supprimer le produit "${productName}" ?\n\nCette action est irréversible.`)) {
                return;
            }

            // Récupérer la ligne du produit
            const row = document.getElementById(`productRow${productId}`);
            const originalRowHTML = row.innerHTML;
            
            // Afficher l'indicateur de chargement
            row.innerHTML = `
                <td colspan="7" class="text-center py-3">
                    <div class="spinner-border spinner-border-sm text-primary me-2"></div>
                    Suppression en cours...
                </td>
            `;
            row.style.backgroundColor = 'rgba(255, 107, 139, 0.05)';

            // Envoyer la requête AJAX
            fetch(`/admin/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Animation de suppression
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(100%)';
                    row.style.maxHeight = '0';
                    row.style.padding = '0';
                    row.style.border = 'none';
                    
                    setTimeout(() => {
                        // Supprimer la ligne du DOM
                        row.remove();
                        
                        // Réorganiser les numéros des lignes
                        reorganizeRowNumbers();
                        
                        // Afficher le message de succès
                        showAlert('success', data.message);
                        
                        // Vérifier si le tableau est vide
                        checkIfTableEmpty();
                    }, 500);
                } else {
                    // Restaurer la ligne en cas d'erreur
                    row.innerHTML = originalRowHTML;
                    row.style.backgroundColor = '';
                    showAlert('danger', data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                row.innerHTML = originalRowHTML;
                row.style.backgroundColor = '';
                showAlert('danger', 'Erreur lors de la suppression. Veuillez réessayer.');
            });
        }

        // Réorganiser les numéros des lignes après suppression
       // Modifiez la fonction reorganizeRowNumbers() pour qu'elle utilise l'index seulement à l'affichage :
function reorganizeRowNumbers() {
    const rows = document.querySelectorAll('#productsTableBody tr');
    rows.forEach((row, index) => {
        // Vérifier si c'est une vraie ligne de produit (pas une ligne vide)
        if (row.cells && row.cells.length > 1) {
            const firstCell = row.cells[0];
            if (firstCell) {
                // Mettre à jour uniquement le numéro d'affichage, pas l'ID réel
                firstCell.textContent = `#${index + 1}`;
            }
        }
    });
}

        // Vérifier si le tableau est vide
        function checkIfTableEmpty() {
            const tableBody = document.getElementById('productsTableBody');
            const rows = tableBody.querySelectorAll('tr');
            
            if (rows.length === 0) {
                // Afficher le message "Aucun produit"
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <div class="text-muted">
                                <i class="fas fa-box-open fa-2x mb-2"></i>
                                <p>Aucun produit trouvé</p>
                            </div>
                        </td>
                    </tr>
                `;
            }
        }

        // Afficher une alerte
        function showAlert(type, message) {
            const alertDiv = document.getElementById('liveAlert');
            const alertMessage = document.getElementById('alertMessage');
            
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertMessage.textContent = message;
            
            // Animation d'entrée
            alertDiv.style.transform = 'translateX(100%)';
            alertDiv.style.opacity = '0';
            alertDiv.style.display = 'block';
            
            setTimeout(() => {
                alertDiv.style.transition = 'all 0.3s ease';
                alertDiv.style.transform = 'translateX(0)';
                alertDiv.style.opacity = '1';
            }, 10);
            
            // Fermer automatiquement après 5 secondes
            setTimeout(closeAlert, 5000);
        }

        // Fermer l'alerte
        function closeAlert() {
            const alertDiv = document.getElementById('liveAlert');
            alertDiv.style.transform = 'translateX(100%)';
            alertDiv.style.opacity = '0';
            setTimeout(() => {
                alertDiv.classList.remove('show');
                alertDiv.classList.add('d-none');
                alertDiv.style.transform = '';
                alertDiv.style.opacity = '';
                alertDiv.style.display = 'none';
            }, 300);
        }

        // Animation des formes au mouvement de la souris
        document.addEventListener('mousemove', (e) => {
            const shapes = document.querySelectorAll('.shape');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            shapes.forEach((shape, index) => {
                const speed = index * 0.3 + 0.5;
                const x = (mouseX - 0.5) * 30 * speed;
                const y = (mouseY - 0.5) * 30 * speed;
                
                shape.style.transform = `translate(${x}px, ${y}px)`;
            });
        });

        // Effets visuels sur les images
        document.addEventListener('DOMContentLoaded', function() {
            const productImages = document.querySelectorAll('.product-img');
            productImages.forEach(img => {
                img.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.1)';
                    this.style.boxShadow = '0 8px 20px rgba(0, 0, 0, 0.15)';
                });
                
                img.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = 'none';
                });
            });
            
            // Afficher les messages de succès de la session
            @if(session('success'))
                showAlert('success', '{{ session("success") }}');
            @endif
            
            @if(session('error'))
                showAlert('danger', '{{ session("error") }}');
            @endif
        });

        // Validation du formulaire
        document.getElementById('productForm')?.addEventListener('submit', function(e) {
            const nameInput = this.querySelector('input[name="name"]');
            const priceInput = this.querySelector('input[name="price"]');
            
            if (!nameInput.value.trim()) {
                e.preventDefault();
                showAlert('danger', 'Veuillez saisir un nom pour le produit');
                nameInput.focus();
                return;
            }
            
            if (!priceInput.value || parseFloat(priceInput.value) <= 0) {
                e.preventDefault();
                showAlert('danger', 'Veuillez saisir un prix valide');
                priceInput.focus();
                return;
            }
            
            // Animation de chargement
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Enregistrement...';
            submitBtn.disabled = true;
            
            // Réinitialiser après 5 secondes (au cas où la soumission échoue)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        });

        // Fonction pour rafraîchir le tableau après ajout de produit
        @if(session('success') && !session()->has('from_ajax'))
            // Recharger la page après ajout de produit pour voir le nouveau produit
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        @endif
    </script>
</body>
</html>