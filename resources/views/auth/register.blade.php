<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Sunless Express</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="hero">
    <div class="auth-container fade-in">
        <div class="card auth-card" style="max-width: 600px;">

            <h2 style="font-size: 2rem; margin-bottom: 10px;">REJOIGNEZ-NOUS</h2>
            <p style="color: #666; margin-bottom: 20px;">
                Créez votre compte Sunless Express
            </p>

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf

                <!-- smiya olknia -->
                <div style="display: flex; gap: 15px;">
                    <div class="input-group" style="flex: 1;">
                        <label>Nom</label>
                        <input type="text" name="nom" required placeholder="Votre nom">
                    </div>

                    <div class="input-group" style="flex: 1;">
                        <label>Prénom</label>
                        <input type="text" name="prenom" required placeholder="Votre prénom">
                    </div>
                </div>

                <!-- phonenumber -->
                <div class="input-group">
                    <label>Téléphone</label>
                    <input type="text" name="telephone" required placeholder="06 12 34 56 78">
                </div>

                <!-- mail -->
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="exemple@email.com">
                </div>

                <!-- password -->
                <div style="display: flex; gap: 15px;">
                    <div class="input-group" style="flex: 1;">
                        <label>Mot de passe</label>
                        <input type="password" name="password" required placeholder="••••••••">
                    </div>

                    <div class="input-group" style="flex: 1;">
                        <label>Confirmer</label>
                        <input type="password" name="password_confirmation" required placeholder="••••••••">
                    </div>
                </div>

                <!-- chose a role -->
                <div class="input-group">
                    <label>
                        Type de compte
                        <span style="font-weight: normal; color: #888;"></span>
                    </label>

                    <div style="display: flex; gap: 20px; margin-top: 8px;">
                        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                            <input type="radio" name="role" value="passager" checked>
                            Utilisateur normal
                        </label>

                        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer;">
                            <input type="radio" name="role" value="conducteur">
                            Conducteur
                        </label>
                    </div>
                </div>

                <!-- button -->
                <button type="submit" class="btn-auth">
                    S'INSCRIRE
                </button>
            </form>

            <!-- Footer -->
            <div class="auth-footer">
                <p>
                    Déjà membre ?
                    <a href="{{ route('login') }}" style="color: var(--primary);">
                        Connectez-vous
                    </a>
                </p>

                <p>
                    <a href="{{ route('home') }}">Retour à l'accueil</a>
                </p>
            </div>

        </div>
    </div>
</div>

</body>
</html>
