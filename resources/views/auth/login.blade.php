<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Sunless Express</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="hero">
    <div class="auth-container fade-in">
        <div class="card auth-card">
            <h2 style="font-size: 2rem; margin-bottom: 10px;">CONNEXION</h2>
            <p style="color: #666; margin-bottom: 20px;">Bienvenue sur Sunless Express</p>

            @if ($errors->any())
                <div class="error-msg" style="margin-bottom: 20px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="auth-form">
                @csrf
                
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="exemple@email.com">
                </div>

                <div class="input-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>

                <button type="submit" class="btn-auth">SE CONNECTER</button>
            </form>

            <div class="auth-footer">
                <p>Pas encore de compte ? <a href="{{ route('register') }}" style="color: var(--primary);">Créer un compte</a></p>
                <p><a href="{{ route('home') }}">Retour à l'accueil</a></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>