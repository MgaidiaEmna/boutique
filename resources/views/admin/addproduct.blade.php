<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NovaWear - Gestion Produits</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #FF6B8B;
            --primary-light: #FFE4E9;
            --secondary: #6D5D6B;
            --dark: #2A2A2A;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: fixed;
            width: 280px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-right: 1px solid rgba(255, 107, 139, 0.1);
            z-index: 100;
            padding: 2rem 1.5rem;
        }

        .logo {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #eee;
        }

        .logo h2 {
            color: var(--primary);
            font-weight: 700;
            margin: 0;
        }

        .logo p {
            color: var(--secondary);
            font-size: 0.9rem;
            margin: 0.5rem 0 0 0;
        }

        .nav-links {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem;
            color: var(--secondary);
            text-decoration: none;
            border-radius: var(--radius);
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .nav-link:hover {
            background: var(--primary-light);
            color: var(--primary);
            border-color: rgba(255, 107, 139, 0.2);
        }

        .nav-link.active {
            background: linear-gradient(135deg, var(--primary), #FF8FA3);
            color: white;
            box-shadow: 0 4px 12px rgba(255, 107, 139, 0.3);
        }

        .logout-section {
            margin-top: auto;
            padding-top: 1rem;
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
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: var(--secondary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(109, 93, 107, 0.3);
        }

        .logout-form {
            width: 100%;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            display: flex;
            flex-direction: column;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .header h1 {
            color: var(--dark);
            font-weight: 700;
            margin: 0;
            font-size: 2rem;
        }

        /* Card styling */
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            border: none;
            margin-bottom: 2rem;
        }

        .card-header {
            background: transparent;
            border-bottom: 2px solid #f0f0f0;
            padding: 1.5rem;
        }

        .card-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }

        .card-header i {
            color: var(--primary);
            margin-right: 0.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Formulaire */
        .form-label {
            font-weight: 600;
            color: var(--secondary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border-radius: var(--radius);
            border: 1px solid #dee2e6;
            padding: 0.75rem 1rem;
            font-family: 'Segoe UI', sans-serif;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 107, 139, 0.1);
        }

        .input-group-text {
            border-radius: var(--radius);
            background: #f8f9fa;
            border: 1px solid #dee2e6;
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
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        .btn-secondary {
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 500;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            color: var(--secondary);
        }

        .btn-secondary:hover {
            background: #e9ecef;
            border-color: #dee2e6;
        }

        /* Table styling */
        .table-responsive {
            border-radius: 20px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8f9fa;
            color: var(--secondary);
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: #f8f9fa;
        }

        /* Image styling */
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #dee2e6;
        }

        .img-placeholder {
            width: 60px;
            height: 60px;
            background: #f8f9fa;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #adb5bd;
            border: 1px solid #dee2e6;
        }

        /* Badge styling */
        .price-badge {
            background: linear-gradient(135deg, #10b981, #0da271);
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-block;
        }

        .category-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: linear-gradient(135deg, #FFE4E9, #FFE4E9);
            color: var(--primary);
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .stock-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .bg-success {
            background: #d4edda !important;
            color: #155724 !important;
        }

        .bg-warning {
            background: #fff3cd !important;
            color: #856404 !important;
        }

        .bg-danger {
            background: #fee !important;
            color: #dc3545 !important;
        }

        /* Action buttons */
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 3px;
        }

        .btn-edit {
            background: #e3f2fd;
            color: #0d6efd;
        }

        .btn-edit:hover {
            background: #0d6efd;
            color: white;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #fee;
            color: #dc3545;
        }

        .btn-delete:hover {
            background: #dc3545;
            color: white;
            transform: translateY(-2px);
        }

        /* No products */
        .no-products {
            text-align: center;
            padding: 3rem;
            color: var(--secondary);
        }

        .no-products i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--primary);
            opacity: 0.5;
        }

        .no-products h3 {
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        /* Alert */
        .alert-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }

        .alert-success {
            background: linear-gradient(135deg, #10b981, #0da271);
            color: white;
            border: none;
            border-radius: var(--radius);
        }

        .alert-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border: none;
            border-radius: var(--radius);
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        #productsTableBody tr {
            opacity: 0;
            animation: fadeInUp 0.3s ease-out forwards;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h2>NovaWear</h2>
                <p>Tableau de bord</p>
            </div>

            <div class="nav-links">
                <a href="/dashboard" class="nav-link">
                    <i class="fas fa-home"></i>
                    Dashboard
                </a>

                <a href="/addproduct" class="nav-link active">
                    <i class="fas fa-tshirt"></i>
                    Produits
                </a>

                <a href="/addcategory" class="nav-link">
                    <i class="fas fa-tags"></i>
                    Catégories
                </a>

                <a href="/admin/commandes" class="nav-link">
                    <i class="fas fa-shopping-cart"></i>
                    Commandes
                </a>

                <a href="/admin/clients" class="nav-link">
                    <i class="fas fa-users"></i>
                    Clients
                </a>
            </div>

            <div class="logout-section">
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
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
            <header class="header">
                <h1>Gestion des Produits</h1>
            </header>

            <!-- Alert Container -->
            <div class="alert-container">
                <div id="liveAlert" class="alert alert-dismissible fade d-none" role="alert">
                    <span id="alertMessage"></span>
                    <button type="button" class="btn-close" onclick="closeAlert()"></button>
                </div>
            </div>

            <!-- Formulaire d'ajout -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-plus-circle"></i>Ajouter un nouveau produit</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.addproduct.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom du produit *</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required
                                       placeholder="Ex: Robe été florale">
                                @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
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
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Quantité *</label>
                                <input type="number" name="quantity" class="form-control" value="{{ old('quantity', 0) }}" required>
                                @error('quantity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Catégorie</label>
                                <select name="category_id" class="form-select">
                                    <option value="">-- Sélectionnez --</option>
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
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" 
                                      placeholder="Décrivez le produit...">{{ old('description') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-redo me-1"></i>Réinitialiser
                            </button>
                            <button class="btn btn-success" type="submit">
                                <i class="fas fa-save me-1"></i> Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Liste des produits -->
            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-boxes"></i>Liste des produits</h2>
                </div>
                <div class="card-body">
                    @if($products->isEmpty())
                    <div class="no-products">
                        <i class="fas fa-box-open"></i>
                        <h3>Aucun produit disponible</h3>
                        <p class="text-muted">Commencez par ajouter votre premier produit</p>
                    </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Description</th>
                                    <th>Prix</th>
                                    <th>Stock</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="productsTableBody">
                                @foreach($products as $index => $p)
                                <tr id="productRow{{ $p->id }}">
                                    <td>#{{ $p->id }}</td>
                                    <td>
                                        @if($p->image)
                                            <img src="{{ asset('storage/' . $p->image) }}" 
                                                 alt="{{ $p->name }}" 
                                                 class="product-img">
                                        @else
                                            <div class="img-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-semibold">{{ $p->name }}</div>
                                        @if($p->category)
                                        <span class="category-badge">{{ $p->category->name }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" 
                                             title="{{ $p->description }}">
                                            {{ $p->description ?: '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="price-badge">{{ number_format($p->price, 2) }} dt</span>
                                    </td>
                                    <td>
                                        @if($p->quantity > 10)
                                        <span class="stock-badge bg-success">{{ $p->quantity }} en stock</span>
                                        @elseif($p->quantity > 0)
                                        <span class="stock-badge bg-warning">{{ $p->quantity }} restants</span>
                                        @else
                                        <span class="stock-badge bg-danger">Rupture</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.edit', $p->id) }}" class="action-btn btn-edit" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                onclick="deleteProduct({{ $p->id }}, '{{ addslashes($p->name) }}')" 
                                                class="action-btn btn-delete" 
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Animation au chargement
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('#productsTableBody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });

            @if(session('success'))
                showAlert('success', '{{ session("success") }}');
            @endif
            
            @if(session('error'))
                showAlert('danger', '{{ session("error") }}');
            @endif
        });

        function deleteProduct(productId, productName) {
            if (!confirm(`Supprimer "${productName}" ?`)) return;

            const row = document.getElementById(`productRow${productId}`);
            const originalContent = row.innerHTML;
            
            row.innerHTML = `
                <td colspan="7" class="text-center py-3">
                    <div class="spinner-border spinner-border-sm text-primary me-2"></div>
                    Suppression...
                </td>
            `;

            fetch(`/admin/products/${productId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    row.style.transition = 'all 0.5s ease';
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(100%)';
                    
                    setTimeout(() => {
                        row.remove();
                        showAlert('success', data.message);
                    }, 500);
                } else {
                    row.innerHTML = originalContent;
                    showAlert('danger', data.message);
                }
            })
            .catch(() => {
                row.innerHTML = originalContent;
                showAlert('danger', 'Erreur de connexion');
            });
        }

        function showAlert(type, message) {
            const alertDiv = document.getElementById('liveAlert');
            const alertMessage = document.getElementById('alertMessage');
            
            alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
            alertMessage.textContent = message;
            alertDiv.classList.remove('d-none');
            
            setTimeout(() => closeAlert(), 3000);
        }

        function closeAlert() {
            const alertDiv = document.getElementById('liveAlert');
            alertDiv.classList.remove('show');
            alertDiv.classList.add('d-none');
        }

        // Validation formulaire
        document.getElementById('productForm')?.addEventListener('submit', function(e) {
            const name = this.querySelector('input[name="name"]').value.trim();
            const price = this.querySelector('input[name="price"]').value;
            
            if (!name) {
                e.preventDefault();
                showAlert('danger', 'Veuillez saisir un nom');
                return;
            }
            
            if (!price || price <= 0) {
                e.preventDefault();
                showAlert('danger', 'Prix invalide');
                return;
            }
        });
    </script>
</body>
</html>