<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Carte Bancaire - Sunless Express</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { background-color: #121212; color: white; font-family: 'Montserrat', sans-serif; }
        .input-group { margin-bottom: 15px; }
        .input-dark { width: 100%; padding: 12px; background: #2a2a2a; border: 1px solid #444; color: white; border-radius: 5px; box-sizing: border-box; }
        .input-dark:focus { border-color: #00b894; outline: none; }
        .btn-pay { width: 100%; padding: 15px; background: #00b894; color: black; font-weight: bold; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem; margin-top: 10px; }
        .btn-pay:hover { background: #00a17e; }
    </style>
</head>
<body>

<div class="hero">
    <div class="auth-container fade-in">
        <div class="card auth-card" style="max-width: 400px; padding: 30px; border-top: 4px solid #00b894;">
            
            <h3 style="text-align: center; margin-bottom: 25px;">Détails de la carte</h3>
            
            <form id="payment-form" action="{{ route('trajets.process', $trajet->id) }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="Carte Bancaire">

                <div class="input-group">
                    <input type="text" class="input-dark" placeholder="Numéro de carte (Fake)" maxlength="19">
                </div>

                <div style="display: flex; gap: 15px; margin-bottom: 15px;">
                    <input type="text" class="input-dark" placeholder="MM/AA" maxlength="5">
                    <input type="text" class="input-dark" placeholder="CVC" maxlength="3">
                </div>

                <div class="input-group">
                    <input type="text" class="input-dark" placeholder="Nom du titulaire">
                </div>

                <button type="button" class="btn-pay" onclick="processCard()">
                    Payer {{ number_format($trajet->prix_par_place, 0) }} €
                </button>
            </form>
            
            <br>
            <a href="{{ route('trajets.payment', $trajet->id) }}" style="color: #666; text-decoration: none; font-size: 0.9rem; display:block; text-align: center;">Retour</a>

        </div>
    </div>
</div>

<script>
    function processCard() {
        const btn = document.querySelector('.btn-pay');
        btn.innerText = "Traitement en cours...";
        btn.style.opacity = "0.7";
        
        // Simulate a delay, then submit the form to create the reservation
        setTimeout(() => {
            document.getElementById('payment-form').submit();
        }, 1500);
    }
</script>

</body>
</html>