<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion PayPal</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; background: #f5f7fa; }
        .paypal-box { background: white; padding: 40px; width: 100%; max-width: 350px; border: 1px solid #ddd; border-radius: 8px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .logo { color: #003087; font-size: 2rem; font-weight: bold; font-style: italic; margin-bottom: 20px; display: block; }
        input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-pp { width: 100%; padding: 12px; background: #003087; color: white; font-weight: bold; border: none; border-radius: 25px; cursor: pointer; }
        .btn-pp:hover { background: #002366; }
    </style>
</head>
<body>

    <div class="paypal-box">
        <span class="logo">PayPal</span>
        
        <form id="paypal-form" action="{{ route('trajets.process', $trajet->id) }}" method="POST">
            @csrf
            <input type="hidden" name="payment_method" value="PayPal">
            
            <input type="email" placeholder="Email ou mobile" value="user@example.com">
            <input type="password" placeholder="Mot de passe" value="password">
            
            <button type="button" class="btn-pp" onclick="fakeLogin()">
                Payer {{ number_format($trajet->prix_par_place, 0) }} DH
            </button>
        </form>

        <p style="margin-top: 20px; color: #666; font-size: 0.8rem;">Ceci est une simulation.</p>
        <a href="{{ route('trajets.payment', $trajet->id) }}" style="color: #666; text-decoration: none; font-size: 0.8rem;">Annuler</a>
    </div>

    <script>
        function fakeLogin() {
            document.querySelector('.btn-pp').innerText = "Connexion...";
            setTimeout(() => {
                document.getElementById('paypal-form').submit();
            }, 1000);
        }
    </script>
</body>
</html>