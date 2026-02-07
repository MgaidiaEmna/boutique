<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NovaWear - Édition Produit</title>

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
            text-decoration: none;
        }

        .add-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 12px 30px rgba(255, 107, 139, 0.4);
            color: white;
        }

        .content-center {
            padding: 2rem;
            min-height: calc(100vh - 120px);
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

        /* Image preview */
        .image-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: var(--radius);
            border: 2px solid var(--gray-200);
            transition: all 0.3s ease;
        }

        .image-preview:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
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

        /* Button styling */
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

        .btn-secondary {
            background: var(--gray-200);
            border: none;
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            color: var(--secondary);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--gray-600);
            color: white;
            transform: translateY(-2px);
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
                    <h1>Édition du Produit</h1>
                    <p class="header-subtitle">Modifiez les informations du produit</p>
                </div>
                <a href="{{ route('admin.addproduct') }}" class="add-btn">
                    <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                </a>
            </div>

            <!-- Alert Container -->
            <div class="alert-container">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
                </div>
                @endif
                
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" onclick="this.parentElement.style.display='none'"></button>
                </div>
                @endif
            </div>

            <!-- Contenu principal -->
            <div class="content-center">
                <div class="form-card" style="animation: fadeIn 0.5s ease-in-out;">
                    <h2 class="mb-4">
                        <i class="fas fa-edit me-2" style="color: var(--primary);"></i>Modifier le produit
                    </h2>

                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="editProductForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nom du produit *</label>
                                <input type="text" name="name" class="form-control" 
                                       value="{{ old('name', $product->name) }}" 
                                       required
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
                                    <input type="number" name="price" step="0.01" class="form-control" 
                                           value="{{ old('price', $product->price) }}" 
                                           required
                                           placeholder="0.00">
                                    <span class="input-group-text">€</span>
                                </div>
                                @error('price')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Quantité *</label>
                                <input type="number" name="quantity" class="form-control" 
                                       value="{{ old('quantity', $product->quantity) }}" 
                                       required>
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
                                    <option value="{{ $cat->id }}" 
                                            {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Image du produit</label>
                                <input type="file" name="image" class="form-control" accept="image/*" id="imageInput">
                                @error('image')
                                <div class="text-danger small mt-1">
                                    <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                </div>
                                @enderror
                                <div class="form-text">
                                    <i class="fas fa-info-circle me-1"></i>Laissez vide pour conserver l'image actuelle
                                </div>
                                
                                @if($product->image)
                                <div class="mt-3">
                                    <label class="form-label">Image actuelle :</label>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             class="image-preview"
                                             onerror="this.onerror=null; this.style.display='none'; this.parentElement.innerHTML='<div style=\"width:120px;height:120px;background:var(--gray-100);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--gray-600);\"><i class=\"fas fa-image fa-2x\"></i></div>';">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remove_image" id="remove_image" value="1">
                                            <label class="form-check-label text-danger" for="remove_image">
                                                <i class="fas fa-trash me-1"></i> Supprimer cette image
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="mt-2">
                                    <div class="alert alert-warning p-2">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Aucune image pour ce produit
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      placeholder="Décrivez le produit en détail...">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                            <div class="text-danger small mt-1">
                                <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                            </div>
                            @enderror
                            <div class="form-text">
                                <i class="fas fa-lightbulb text-warning me-1"></i>
                                Une description détaillée aide vos clients à mieux choisir
                            </div>
                        </div>

                        <div class="d-flex justify-content-between gap-3">
                            <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                <i class="fas fa-times me-1"></i> Annuler
                            </button>
                            <div class="d-flex gap-3">
                                <a href="{{ route('admin.addproduct') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-1"></i> Retour à la liste
                                </a>
                                <button class="btn btn-success" type="submit" id="submitBtn">
                                    <i class="fas fa-save me-1"></i> Mettre à jour
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Animation des formes
        document.addEventListener('mousemove', function(e) {
            const shapes = document.querySelectorAll('.shape');
            const mouseX = e.clientX / window.innerWidth;
            const mouseY = e.clientY / window.innerHeight;
            
            shapes.forEach(function(shape, index) {
                const speed = index * 0.3 + 0.5;
                const x = (mouseX - 0.5) * 30 * speed;
                const y = (mouseY - 0.5) * 30 * speed;
                
                shape.style.transform = 'translate(' + x + 'px, ' + y + 'px)';
            });
        });

        // Gérer la case à cocher "supprimer l'image"
        const removeImageCheckbox = document.getElementById('remove_image');
        const imageInput = document.getElementById('imageInput');
        
        if (removeImageCheckbox) {
            removeImageCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    if (imageInput) {
                        imageInput.disabled = true;
                        imageInput.style.opacity = '0.5';
                    }
                    showAlert('warning', 'L\'image actuelle sera supprimée lors de la mise à jour');
                } else {
                    if (imageInput) {
                        imageInput.disabled = false;
                        imageInput.style.opacity = '1';
                    }
                }
            });
        }

        // Aperçu de la nouvelle image
        if (imageInput) {
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const preview = document.querySelector('.image-preview');
                        if (preview) {
                            preview.src = e.target.result;
                        }
                    }
                    reader.readAsDataURL(file);
                    
                    // Décocher "supprimer l'image" si on en upload une nouvelle
                    if (removeImageCheckbox && removeImageCheckbox.checked) {
                        removeImageCheckbox.checked = false;
                        showAlert('info', 'Une nouvelle image sera téléchargée');
                    }
                }
            });
        }

        // Afficher une alerte
        function showAlert(type, message) {
            // Créer une alerte temporaire
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertDiv.style.position = 'fixed';
            alertDiv.style.top = '20px';
            alertDiv.style.right = '20px';
            alertDiv.style.zIndex = '9999';
            alertDiv.style.minWidth = '300px';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
            `;
            
            document.body.appendChild(alertDiv);
            
            // Supprimer automatiquement après 3 secondes
            setTimeout(() => {
                if (alertDiv.parentElement) {
                    alertDiv.style.transition = 'opacity 0.5s';
                    alertDiv.style.opacity = '0';
                    setTimeout(() => alertDiv.remove(), 500);
                }
            }, 3000);
        }

        // Validation du formulaire
        document.getElementById('editProductForm')?.addEventListener('submit', function(e) {
            const nameInput = this.querySelector('input[name="name"]');
            const priceInput = this.querySelector('input[name="price"]');
            const quantityInput = this.querySelector('input[name="quantity"]');
            const submitBtn = document.getElementById('submitBtn');
            
            // Validation basique
            if (!nameInput.value.trim()) {
                e.preventDefault();
                showAlert('danger', 'Veuillez saisir un nom pour le produit');
                nameInput.focus();
                return;
            }
            
            if (!priceInput.value || parseFloat(priceInput.value) <= 0) {
                e.preventDefault();
                showAlert('danger', 'Veuillez saisir un prix valide (supérieur à 0)');
                priceInput.focus();
                return;
            }
            
            if (!quantityInput.value || parseInt(quantityInput.value) < 0) {
                e.preventDefault();
                showAlert('danger', 'Veuillez saisir une quantité valide (0 ou plus)');
                quantityInput.focus();
                return;
            }
            
            // Animation de chargement
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Mise à jour...';
            submitBtn.disabled = true;
            
            // Réinitialiser après 5 secondes (au cas où la soumission échoue)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        });

        // Afficher les messages de session au chargement
        document.addEventListener('DOMContentLoaded', function() {
            // Fermer automatiquement les alertes après 5 secondes
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        alert.style.display = 'none';
                    }, 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>