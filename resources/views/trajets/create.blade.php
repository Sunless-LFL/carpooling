<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Publier un trajet - Sunless Express</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="hero">
    <div class="auth-container fade-in">
        <div class="card auth-card" style="max-width: 700px;">
            
            <h2 style="font-size: 2rem; margin-bottom: 10px;">PROPOSER UN TRAJET</h2>
            <p style="color: #666; margin-bottom: 20px;">Devenez conducteur et économisez</p>

            @if ($errors->any())
                <div style="color: red; margin-bottom: 15px;">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('trajets.store') }}" class="auth-form">
                @csrf
                
                <div style="display: flex; gap: 15px;">
                    <div class="input-group" style="flex: 1;">
                        <label>DÉPART</label>
                        <input type="text" name="ville_depart" required placeholder="Ex: Paris">
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label>ARRIVÉE</label>
                        <input type="text" name="ville_arrivee" required placeholder="Ex: Lyon">
                    </div>
                </div>

                <div style="display: flex; gap: 15px;">
                    <div class="input-group" style="flex: 1;">
                        <label>DATE</label>
                        <input type="date" name="date_trajet" required>
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label>HEURE</label>
                        <input type="time" name="heure_trajet" required>
                    </div>
                </div>

                <div style="display: flex; gap: 15px;">
                    <div class="input-group" style="flex: 1;">
                        <label>PRIX (€)</label>
                        <input type="number" name="prix_par_place" step="0.5" required placeholder="25.00">
                    </div>
                    <div class="input-group" style="flex: 1;">
                        <label>PLACES</label>
                        <input type="number" name="nb_places_total" min="1" max="8" required placeholder="3">
                    </div>
                </div>

                <button type="submit" class="btn-auth">PUBLIER LE TRAJET</button>
            </form>

            <div class="auth-footer">
                <p><a href="{{ route('home') }}">Annuler et retour à l'accueil</a></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>