<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Panier - NovaWear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #FFE4E9 0%, #FFF8F0 30%, #F0F9FF 100%);
            color: #2A2A2A;
            min-height: 100vh;
            padding: 20px;
        }
        
        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%);
                color: #F5F5F7;
            }
        }
        
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }
        
        @media (prefers-color-scheme: dark) {
            .cart-container {
                background: rgba(30, 30, 30, 0.95);
            }
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #FF6B8B;
        }
        
        .header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            background: linear-gradient(135deg, #FF6B8B, #4ECDC4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: linear-gradient(135deg, #FF6B8B, #4ECDC4);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255, 107, 139, 0.3);
        }
        
        .cart-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        @media (max-width: 768px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
        }
        
        .cart-items {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        @media (prefers-color-scheme: dark) {
            .cart-items {
                background: rgba(40, 40, 40, 0.9);
            }
        }
        
        .cart-header {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1fr;
            padding: 15px 0;
            border-bottom: 1px solid #e1e5eb;
            font-weight: 600;
            color: #2A2A2A;
        }
        
        @media (prefers-color-scheme: dark) {
            .cart-header {
                color: #F5F5F7;
            }
        }
        
        @media (max-width: 768px) {
            .cart-header {
                display: none;
            }
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 3fr 1fr 1fr 1fr;
            padding: 20px 0;
            border-bottom: 1px solid #f1f1f1;
            align-items: center;
            gap: 15px;
        }
        
        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 1fr;
                padding: 20px;
                margin-bottom: 20px;
                border: 1px solid #e1e5eb;
                border-radius: 8px;
            }
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .product-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            background: linear-gradient(135deg, #FFE4E9, #F0F9FF);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }
        
        @media (prefers-color-scheme: dark) {
            .product-image {
                background: linear-gradient(135deg, #33262A, #0F1A1A);
            }
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-details h3 {
            margin-bottom: 5px;
            color: #2A2A2A;
            font-family: 'Playfair Display', serif;
        }
        
        @media (prefers-color-scheme: dark) {
            .product-details h3 {
                color: #F5F5F7;
            }
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 1px solid #ddd;
            background-color: white;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.2s;
        }
        
        .quantity-btn:hover {
            background-color: #FF6B8B;
            border-color: #FF6B8B;
            color: white;
        }
        
        .quantity {
            font-weight: 600;
            min-width: 30px;
            text-align: center;
        }
        
        .price {
            font-weight: 600;
            color: #2A2A2A;
        }
        
        @media (prefers-color-scheme: dark) {
            .price {
                color: #F5F5F7;
            }
        }
        
        .delete-btn {
            color: #FF6B8B;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.2s;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .delete-btn:hover {
            background-color: rgba(255, 107, 139, 0.1);
        }
        
        .order-summary {
            background: linear-gradient(135deg, #FFE4E9, #F0F9FF);
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        @media (prefers-color-scheme: dark) {
            .order-summary {
                background: linear-gradient(135deg, #33262A, #0F1A1A);
            }
        }
        
        .order-summary h2 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e1e5eb;
            color: #2A2A2A;
        }
        
        @media (prefers-color-scheme: dark) {
            .order-summary h2 {
                color: #F5F5F7;
            }
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            color: #666666;
        }
        
        @media (prefers-color-scheme: dark) {
            .summary-row {
                color: #A0A0A0;
            }
        }
        
        .summary-row.total {
            font-size: 24px;
            font-weight: 700;
            color: #2A2A2A;
            border-top: 2px solid #e1e5eb;
            padding-top: 15px;
            margin-top: 10px;
        }
        
        @media (prefers-color-scheme: dark) {
            .summary-row.total {
                color: #F5F5F7;
            }
        }
        
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #FF6B8B, #4ECDC4);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(255, 107, 139, 0.3);
        }
        
        .checkout-btn:disabled {
            background: #cccccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #666666;
        }
        
        @media (prefers-color-scheme: dark) {
            .empty-cart {
                color: #A0A0A0;
            }
        }
        
        .empty-cart i {
            font-size: 80px;
            margin-bottom: 20px;
            color: #FF6B8B;
            opacity: 0.5;
        }
        
        .empty-cart h3 {
            margin-bottom: 15px;
            color: #2A2A2A;
            font-family: 'Playfair Display', serif;
            font-size: 24px;
        }
        
        @media (prefers-color-scheme: dark) {
            .empty-cart h3 {
                color: #F5F5F7;
            }
        }
        
        .mobile-info {
            display: none;
            font-size: 14px;
            color: #666666;
            margin-bottom: 5px;
        }
        
        @media (max-width: 768px) {
            .mobile-info {
                display: block;
            }
        }
        
        @media (prefers-color-scheme: dark) {
            .mobile-info {
                color: #A0A0A0;
            }
        }
        
        .cart-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e1e5eb;
        }
        
        /* Style pour les images par défaut */
        .default-icon {
            font-size: 2rem;
            color: #FF6B8B;
        }

        /* Style pour la confirmation de commande */
        .order-confirmation {
            text-align: center;
            padding: 60px 20px;
            background: rgba(78, 205, 196, 0.1);
            border-radius: 12px;
            margin: 20px 0;
            border: 2px solid #4ECDC4;
        }

        .order-confirmation i {
            font-size: 80px;
            margin-bottom: 20px;
            color: #4ECDC4;
        }

        .order-confirmation h3 {
            margin-bottom: 15px;
            color: #2A2A2A;
            font-family: 'Playfair Display', serif;
            font-size: 28px;
        }

        .order-confirmation p {
            margin: 10px 0;
            font-size: 16px;
        }

        .order-confirmation .order-details {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 20px auto;
            max-width: 400px;
            text-align: left;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        @media (prefers-color-scheme: dark) {
            .order-confirmation {
                background: rgba(78, 205, 196, 0.2);
                border-color: #6FE0D9;
            }

            .order-confirmation i {
                color: #6FE0D9;
            }

            .order-confirmation h3 {
                color: #F5F5F7;
            }

            .order-confirmation .order-details {
                background: #2D2D2D;
            }
        }

        /* Message d'erreur */
        .error-message {
            background: rgba(255, 107, 139, 0.1);
            border: 1px solid #FF6B8B;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            color: #FF6B8B;
            text-align: center;
            display: none;
        }

        /* Loader */
        .loader {
            border: 3px solid #f3f3f3;
            border-radius: 50%;
            border-top: 3px solid #FF6B8B;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="cart-container">
        <div class="header">
            <h1>Votre Panier</h1>
            <a href="{{ route('shop') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Retour à la boutique
            </a>
        </div>
        
        <div class="cart-content">
            <div class="cart-items">
                <div class="cart-header">
                    <div>Produit</div>
                    <div>Prix</div>
                    <div>Quantité</div>
                    <div>Total</div>
                </div>
                
                <div id="cart-items-container">
                    <!-- Les produits seront ajoutés dynamiquement ici -->
                </div>
                
                <div id="empty-cart-message" class="empty-cart" style="display: none;">
                    <i class="fas fa-shopping-cart"></i>
                    <h3>Votre panier est vide</h3>
                    <p>Ajoutez des articles à votre panier pour les voir apparaître ici.</p>
                    <a href="{{ route('shop') }}" class="back-btn" style="margin-top: 20px;">
                        <i class="fas fa-store"></i>
                        Découvrir la boutique
                    </a>
                </div>

                <div id="order-confirmation" style="display: none;">
                    <!-- La confirmation de commande sera affichée ici -->
                </div>

                <div id="error-message" class="error-message" style="display: none;">
                    <!-- Les messages d'erreur seront affichés ici -->
                </div>
            </div>
            
            <div class="order-summary">
                <h2>Récapitulatif de commande</h2>
                
                <div class="summary-row">
                    <span>Sous-total</span>
                    <span id="subtotal">0.00 dt</span>
                </div>
                <div class="summary-row">
                    <span>Livraison</span>
                    <span>Gratuite</span>
                </div>
                <div class="summary-row">
                    <span>Taxes</span>
                    <span>0.00 dt</span>
                </div>
                
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="total-amount">0.00 dt</span>
                </div>
                
                <button id="checkout-btn" class="checkout-btn">
                    <i class="fas fa-lock"></i>
                    Passer la commande
                </button>
                
                <div class="cart-footer">
                    <div>
                        <i class="fas fa-shield-alt"></i>
                        <span style="margin-left: 8px;">Paiement sécurisé</span>
                    </div>
                    <div>
                        <i class="fas fa-truck"></i>
                        <span style="margin-left: 8px;">Livraison offerte</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Récupérer le panier depuis le localStorage
    let cart = JSON.parse(localStorage.getItem('novaWearCart')) || [];

    // Afficher les produits du panier
    function displayCartItems() {
        const container = document.getElementById('cart-items-container');
        const emptyMessage = document.getElementById('empty-cart-message');
        const checkoutBtn = document.getElementById('checkout-btn');
        const orderConfirmation = document.getElementById('order-confirmation');
        const errorMessage = document.getElementById('error-message');

        // Masquer les messages
        orderConfirmation.style.display = 'none';
        errorMessage.style.display = 'none';
        container.innerHTML = '';
        container.style.display = 'block';

        if (cart.length === 0) {
            container.style.display = 'none';
            emptyMessage.style.display = 'block';
            checkoutBtn.disabled = true;
            checkoutBtn.innerHTML = '<i class="fas fa-lock"></i> Panier vide';
            updateCartTotals(0);
            return;
        }

        container.style.display = 'block';
        emptyMessage.style.display = 'none';
        checkoutBtn.disabled = false;
        checkoutBtn.innerHTML = '<i class="fas fa-lock"></i> Passer la commande';

        let subtotal = 0;

        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;

            let imageHTML = '';

            if (item.image) {
                imageHTML = `
                    <img src="${item.image}"
                         alt="${item.name}"
                         onerror="this.parentElement.innerHTML='<i class=\\'fas fa-tshirt default-icon\\'></i>'">
                `;
            } else {
                imageHTML = '<i class="fas fa-tshirt default-icon"></i>';
            }

            const itemElement = document.createElement('div');
            itemElement.className = 'cart-item';
            itemElement.innerHTML = `
                <div class="product-info">
                    <div class="product-image">${imageHTML}</div>
                    <div class="product-details">
                        <span class="mobile-info">Produit</span>
                        <h3>${item.name}</h3>
                    </div>
                </div>

                <div>
                    <span class="mobile-info">Prix</span>
                    <div class="price">${item.price.toFixed(2)} dt</div>
                </div>

                <div>
                    <span class="mobile-info">Quantité</span>
                    <div class="quantity-controls">
                        <button class="quantity-btn" onclick="updateQuantity(${index}, -1)">-</button>
                        <span class="quantity">${item.quantity}</span>
                        <button class="quantity-btn" onclick="updateQuantity(${index}, 1)">+</button>
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <span class="mobile-info">Total</span>
                        <div class="price">${itemTotal.toFixed(2)} dt</div>
                    </div>
                    <button class="delete-btn" onclick="removeItem(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            `;

            container.appendChild(itemElement);
        });

        updateCartTotals(subtotal);
    }

    function updateQuantity(index, change) {
        if (!cart[index]) return;

        cart[index].quantity += change;

        if (cart[index].quantity < 1) {
            removeItem(index);
            return;
        }

        saveCartToStorage();
        displayCartItems();
    }

    function removeItem(index) {
        if (confirm('Supprimer ce produit du panier ?')) {
            cart.splice(index, 1);
            saveCartToStorage();
            displayCartItems();
        }
    }

    function updateCartTotals(subtotal) {
        document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' dt';
        document.getElementById('total-amount').textContent = subtotal.toFixed(2) + ' dt';
    }

    function saveCartToStorage() {
        localStorage.setItem('novaWearCart', JSON.stringify(cart));
    }

    // Fonction pour passer la commande
    // Fonction pour passer la commande - CORRIGÉE
function passerCommande() {
    @if(!auth()->check())
        showError('Veuillez vous connecter pour passer commande.');
        setTimeout(() => {
            window.location.href = '{{ route("login") }}';
        }, 2000);
        return;
    @endif

    if (cart.length === 0) {
        showError('Votre panier est vide !');
        return;
    }

    // Calculer le total
    const total = cart.reduce((sum, item) => {
        return sum + (parseFloat(item.price) * parseInt(item.quantity));
    }, 0);

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // CORRECTION : Envoyer seulement le montant, pas les items
    const orderData = {
        montant: total.toFixed(2),
        _token: token
    };

    const checkoutBtn = document.getElementById('checkout-btn');
    const originalText = checkoutBtn.innerHTML;
    checkoutBtn.innerHTML = '<div class="loader"></div> Traitement en cours...';
    checkoutBtn.disabled = true;

    document.getElementById('error-message').style.display = 'none';

    // CORRECTION : Changer la route de 'commande.passer' à 'order.passer'
    fetch('{{ route("order.passer") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify(orderData)
    })
    .then(response => {
        if (response.status === 401) {
            throw new Error('Non authentifié');
        }
        
        if (response.status === 422) {
            return response.json().then(data => {
                const errors = Object.values(data.errors || {}).flat().join(', ');
                throw new Error('Erreur de validation: ' + errors);
            });
        }
        
        if (!response.ok) {
            throw new Error('Erreur serveur: ' + response.status);
        }
        
        return response.json();
    })
    .then(data => {
        console.log('Réponse:', data);
        
        if (data.success) {
            // Vider le panier
            cart = [];
            saveCartToStorage();
            
            // CORRECTION : Rediriger vers mes-commandes
            window.location.href = '{{ route("mes-commandes") }}';
        } else {
            showError(data.message || 'Erreur lors de la création de la commande');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        
        if (error.message === 'Non authentifié') {
            showError('Veuillez vous connecter pour passer commande.');
            setTimeout(() => {
                window.location.href = '{{ route("login") }}';
            }, 2000);
        } else {
            showError('Erreur: ' + error.message);
        }
    })
    .finally(() => {
        checkoutBtn.innerHTML = originalText;
        checkoutBtn.disabled = false;
    });
}
    // Fonction pour afficher les erreurs
    function showError(message) {
        const errorDiv = document.getElementById('error-message');
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-circle"></i>
            <strong>Erreur:</strong> ${message}
        `;
        errorDiv.style.display = 'block';
        
        setTimeout(() => {
            errorDiv.style.display = 'none';
        }, 5000);
    }

    // Initialiser l'affichage du panier
    document.addEventListener('DOMContentLoaded', () => {
        displayCartItems();
        
        // Ajouter un écouteur pour le bouton "Passer la commande"
        document.getElementById('checkout-btn').addEventListener('click', passerCommande);
    });
    </script>

</body>
</html>