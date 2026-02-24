<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Modifier le Trajet</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="hero">
    <div class="auth-container fade-in">
        <div class="card auth-card" style="max-width: 600px;">
            <h2 style="color: #00b894; margin-bottom: 20px;">MODIFIER LE TRAJET</h2>
            <p style="color: #666; margin-bottom: 20px;">
                Départ : <strong style="color: white">{{ $trajet->ville_depart }}</strong>
            </p>

            <form method="POST" action="{{ route('trajets.update', $trajet->id) }}" class="auth-form">
                @csrf
                @method('PUT') <div class="input-group">
                    <label>Destination (Modifier)</label>
                    <input type="text" name="ville_arrivee" value="{{ $trajet->ville_arrivee }}" required>
                </div>

                <div class="input-group">
                    <label>Nouveau Prix (DH)</label>
                    <input type="number" name="prix_par_place" value="{{ $trajet->prix_par_place }}" step="0.5" required>
                </div>

                <div class="input-group">
                    <label>Nouvelle Heure</label>
                    <input type="time" name="heure_trajet" value="{{ $trajet->heure_trajet }}" required>
                </div>

                <button type="submit" class="btn-auth" style="background: #00b894 !important;">ENREGISTRER</button>
            </form>

            <div class="auth-footer">
                <a href="{{ route('home') }}">Annuler</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>