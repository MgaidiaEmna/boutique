<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Commandes - NovaWear</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #1A0F12 0%, #1A1A1A 30%, #0F1A1A 100%);
                color: #F5F5F7;
            }
        }
        
        .commandes-container {
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
        }
        
        .confirmation-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
            text-align: center;
            margin-bottom: 30px;
            border: 2px solid #4ECDC4;
        }
        
        @media (prefers-color-scheme: dark) {
            .confirmation-card {
                background: rgba(30, 30, 30, 0.95);
                border-color: #6FE0D9;
            }
        }
        
        .success-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #4ECDC4, #6FE0D9);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: white;
            font-size: 36px;
            animation: bounce 1s ease-in-out;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .confirmation-card h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #2A2A2A;
            margin-bottom: 15px;
        }
        
        @media (prefers-color-scheme: dark) {
            .confirmation-card h1 {
                color: #F5F5F7;
            }
        }
        
        .confirmation-message {
            font-size: 18px;
            color: #666666;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        
        @media (prefers-color-scheme: dark) {
            .confirmation-message {
                color: #A0A0A0;
            }
        }
        
        .montant-commande {
            background: linear-gradient(135deg, #FFE4E9, #F0F9FF);
            padding: 30px;
            border-radius: 12px;
            margin: 30px 0;
            border: 2px dashed #FF6B8B;
            position: relative;
            overflow: hidden;
        }
        
        @media (prefers-color-scheme: dark) {
            .montant-commande {
                background: linear-gradient(135deg, #33262A, #0F1A1A);
                border-color: #FF6B8B;
            }
        }
        
        .montant-commande::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #FF6B8B, #4ECDC4);
        }
        
        .montant-label {
            font-size: 16px;
            color: #666666;
            margin-bottom: 10px;
            display: block;
            font-weight: 500;
        }
        
        @media (prefers-color-scheme: dark) {
            .montant-label {
                color: #A0A0A0;
            }
        }
        
        .montant-valeur {
            font-size: 48px;
            font-weight: 700;
            color: #FF6B8B;
            font-family: 'Playfair Display', serif;
            margin: 10px 0;
        }
        
        .commande-date {
            font-size: 14px;
            color: #666666;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 15px;
        }
        
        @media (prefers-color-scheme: dark) {
            .commande-date {
                color: #A0A0A0;
            }
        }
        
        .details-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }
        
        @media (prefers-color-scheme: dark) {
            .details-card {
                background: rgba(30, 30, 30, 0.95);
            }
        }
        
        .details-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: #2A2A2A;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #4ECDC4;
        }
        
        @media (prefers-color-scheme: dark) {
            .details-card h2 {
                color: #F5F5F7;
            }
        }
        
        .order-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #f1f1f1;
            animation: fadeIn 0.5s ease-out;
        }
        
        .order-detail:last-child {
            border-bottom: none;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .order-info h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #2A2A2A;
            margin-bottom: 5px;
        }
        
        @media (prefers-color-scheme: dark) {
            .order-info h3 {
                color: #F5F5F7;
            }
        }
        
        .order-date {
            color: #666666;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        @media (prefers-color-scheme: dark) {
            .order-date {
                color: #A0A0A0;
            }
        }
        
        .order-montant {
            font-size: 22px;
            font-weight: 700;
            color: #4ECDC4;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 35px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            background: linear-gradient(135deg, #FF6B8B, #4ECDC4);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #4ECDC4;
            color: #4ECDC4;
        }
        
        @media (prefers-color-scheme: dark) {
            .btn-outline {
                border-color: #6FE0D9;
                color: #6FE0D9;
            }
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(255, 107, 139, 0.25);
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #FFE4E9, #F0F9FF);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: #FF6B8B;
            font-size: 40px;
        }
        
        @media (prefers-color-scheme: dark) {
            .empty-icon {
                background: linear-gradient(135deg, #33262A, #0F1A1A);
            }
        }
        
        .empty-state h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: #2A2A2A;
            margin-bottom: 15px;
        }
        
        @media (prefers-color-scheme: dark) {
            .empty-state h2 {
                color: #F5F5F7;
            }
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .commandes-container {
                max-width: 100%;
            }
            
            .confirmation-card, .details-card {
                padding: 25px;
            }
            
            .confirmation-card h1 {
                font-size: 26px;
            }
            
            .montant-valeur {
                font-size: 36px;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
            
            .order-detail {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .order-montant {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="commandes-container">
        <!-- Carte de confirmation -->
        <div class="confirmation-card">
            <div class="success-icon">
                <i class="fas fa-check"></i>
            </div>
            
            <h1>Commande confirmée !</h1>
            
            <div class="confirmation-message">
                <p>Votre commande a bien été enregistrée avec succès.</p>
                <p>Vous recevrez une confirmation par email dans quelques instants.</p>
            </div>
            
            @if($orders->count() > 0)
                @php
                    $latestOrder = $orders->first();
                @endphp
                <div class="montant-commande">
                    <span class="montant-label">Montant de votre commande</span>
                    <div class="montant-valeur">{{ number_format($latestOrder->montant, 2) }} dt</div>
                    <div class="commande-date">
                        <i class="far fa-calendar"></i>
                        Commande du {{ $latestOrder->created_at->format('d/m/Y à H:i') }}
                    </div>
                </div>
                
                <p style="color: #666; font-size: 14px; margin-top: 10px;">
                    <i class="fas fa-info-circle"></i>
                    Référence : Commande #{{ $latestOrder->id }}
                </p>
            @endif
            
            <div class="btn-group">
                <a href="{{ route('shop') }}" class="btn">
                    <i class="fas fa-store"></i>
                    Retour à la boutique
                </a>
                <a href="{{ route('user.panier') }}" class="btn btn-outline">
                    <i class="fas fa-shopping-cart"></i>
                    Voir mon panier
                </a>
            </div>
        </div>
        
        

    <script>
        // Animation pour les détails de commande
        document.addEventListener('DOMContentLoaded', function() {
            const orderDetails = document.querySelectorAll('.order-detail');
            orderDetails.forEach((detail, index) => {
                detail.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Animation du succès
            const successIcon = document.querySelector('.success-icon');
            setTimeout(() => {
                successIcon.style.animation = 'none';
                setTimeout(() => {
                    successIcon.style.animation = 'bounce 0.5s ease-in-out';
                }, 100);
            }, 1000);
            
            // Animation du montant
            const montantValeur = document.querySelector('.montant-valeur');
            if (montantValeur) {
                montantValeur.style.opacity = '0';
                montantValeur.style.transform = 'scale(0.8)';
                
                setTimeout(() => {
                    montantValeur.style.transition = 'all 0.8s cubic-bezier(0.34, 1.56, 0.64, 1)';
                    montantValeur.style.opacity = '1';
                    montantValeur.style.transform = 'scale(1)';
                }, 500);
            }
        });
    </script>
</body>
</html>