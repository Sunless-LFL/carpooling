<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement - Sunless Express</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { background-color: #121212; color: white; font-family: 'Montserrat', sans-serif; }
        
        /* Summary Box Styles */
        .summary-box {
            background: #1e1e1e;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            border-left: 4px solid #00b894;
        }
        .route-info { font-size: 1.1rem; font-weight: 700; margin-bottom: 5px; color: white; }
        .route-details { display: flex; justify-content: space-between; font-size: 0.9rem; color: #aaa; margin-bottom: 10px; }
        .driver-info { display: flex; align-items: center; border-top: 1px solid #333; padding-top: 10px; margin-top: 10px; }
        .driver-avatar { width: 30px; height: 30px; background: #333; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 10px; color: #00b894; }
        .price-tag { font-size: 1.2rem; font-weight: 800; color: #00b894; text-align: right; }

        /* Payment Buttons */
        .payment-btn { 
            display: flex; align-items: center; justify-content: space-between;
            width: 100%; padding: 15px; margin: 10px 0; 
            background: #1e1e1e; border: 1px solid #333; color: white; 
            border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600;
            transition: all 0.3s ease;
            box-sizing: border-box; 
        }
        .payment-btn:hover { border-color: #00b894; background: #252525; transform: translateY(-2px); }
        .payment-icon { font-size: 1.5rem; margin-right: 15px; width: 30px; text-align: center; }

        /* Apple Pay Popup */
        #applePayModal { display: none; position: fixed; bottom: 0; left: 0; width: 100%; height: 300px; background: #1e1e1e; border-top: 2px solid #00b894; border-radius: 20px 20px 0 0; z-index: 1000; text-align: center; padding-top: 40px; animation: slideUp 0.3s ease-out; }
        @keyframes slideUp { from {bottom: -100%;} to {bottom: 0;} }
        .spinner { border: 4px solid #333; border-top: 4px solid #00b894; border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 20px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div class="hero">
    <div class="auth-container fade-in">
        <div class="card auth-card" style="max-width: 400px; padding: 30px; border-top: 4px solid #00b894;">
            
            <h2 style="text-align: center; margin-bottom: 20px; color: #00b894;">MÉTHODE DE PAIEMENT</h2>

            <div class="summary-box">
                <div class="route-info">
                    {{ $trajet->ville_depart }} <span style="color: #00b894;">➝</span> {{ $trajet->ville_arrivee }}
                </div>
                
                <div class="route-details">
                    <span><i class="far fa-calendar"></i> {{ \Carbon\Carbon::parse($trajet->date_trajet)->format('d M') }}</span>
                    <span><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($trajet->heure_trajet)->format('H:i') }}</span>
                </div>

                <div class="driver-info">
                    <div class="driver-avatar"><i class="fas fa-user"></i></div>
                    <div style="flex-grow: 1;">
                        <span style="display:block; font-size: 0.9rem;">Conducteur</span>
                        <span style="font-weight: 600;">
                            {{ $trajet->conducteur->prenom ?? 'Inconnu' }} {{ $trajet->conducteur->nom ?? '' }}
                        </span>
                    </div>
                    <div class="price-tag">{{ number_format($trajet->prix_par_place, 0) }} €</div>
                </div>
            </div>

            <a href="{{ route('payment.card', ['id' => $trajet->id]) }}" class="payment-btn">
                <div style="display:flex; align-items:center;">
                    <i class="fas fa-credit-card payment-icon"></i> 
                    <span>Carte Bancaire</span>
                </div>
                <i class="fas fa-chevron-right" style="color: #666;"></i>
            </a>

            <button class="payment-btn" onclick="triggerApplePay()">
                <div style="display:flex; align-items:center;">
                    <i class="fab fa-apple payment-icon"></i> 
                    <span>Apple Pay</span>
                </div>
                <i class="fas fa-chevron-right" style="color: #666;"></i>
            </button>

            <form id="apple-pay-form" action="{{ route('trajets.process', $trajet->id) }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="payment_method" value="Apple Pay">
            </form>

            <a href="{{ route('payment.paypal', ['id' => $trajet->id]) }}" class="payment-btn">
                <div style="display:flex; align-items:center;">
                    <i class="fab fa-paypal payment-icon"></i> 
                    <span>PayPal</span>
                </div>
                <i class="fas fa-chevron-right" style="color: #666;"></i>
            </a>
            
            <div style="margin-top: 20px; text-align: center;">
                <a href="{{ route('home') }}" style="color: #666; font-size: 0.9rem; text-decoration: none;">Annuler</a>
            </div>

        </div>
    </div>
</div>

<div id="applePayModal">
    <i class="fab fa-apple" style="font-size: 3rem; margin-bottom: 10px; color: white;"></i>
    <h3>Pay with Touch ID</h3>
    <p style="color: #aaa;">Processing payment of {{ number_format($trajet->prix_par_place, 0) }} €...</p>
    <div class="spinner"></div>
</div>

<script>
    function triggerApplePay() {
        // Show the animation modal
        document.getElementById('applePayModal').style.display = 'block';
        
        // Wait 2.5 seconds, then submit the REAL form
        setTimeout(function() {
            document.getElementById('apple-pay-form').submit();
        }, 2500);
    }
</script>

</body>
</html>