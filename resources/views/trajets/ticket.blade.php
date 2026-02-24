<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Votre Billet - Sunless Express</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            background-color: #0a0a0a; 
            color: white; 
            font-family: 'Montserrat', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh;
            margin: 0;
        }
        .ticket-card {
            background: #161616;
            width: 100%;
            max-width: 350px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            border: 1px solid #333;
            position: relative;
        }
        .ticket-header {
            background: #00b894; /* Green for Success */
            padding: 20px;
            text-align: center;
        }
        .ticket-header h2 { margin: 0; font-size: 1.5rem; color: #000; }
        .ticket-body { padding: 25px; }
        
        .route-display {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px dashed #444;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #aaa;
        }
        .info-value {
            color: white;
            font-weight: 600;
        }
        .qr-code {
            text-align: center;
            margin: 20px 0;
            background: white;
            padding: 10px;
            border-radius: 8px;
            width: 100px;
            height: 100px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-home {
            display: block;
            width: 100%;
            padding: 15px;
            background: transparent;
            border: 1px solid #00b894;
            color: #00b894;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-home:hover { background: #00b894; color: black; }
    </style>
</head>
<body>

    <div class="ticket-card fade-in">
        <div class="ticket-header">
            <h2><i class="fas fa-check-circle"></i> Paiement Validé</h2>
        </div>
        
        <div class="ticket-body">
            <div class="route-display">
                <span>{{ $reservation->trajet->ville_depart }}</span>
                <span style="color: #00b894;">➝</span>
                <span>{{ $reservation->trajet->ville_arrivee }}</span>
            </div>

            <div class="info-row">
                <span>Passager</span>
                <span class="info-value">{{ Auth::user()->prenom }} {{ Auth::user()->nom }}</span>
            </div>
            
            <div class="info-row">
                <span>Date</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($reservation->trajet->date_trajet)->format('d M Y') }}</span>
            </div>

            <div class="info-row">
                <span>Heure</span>
                <span class="info-value">{{ \Carbon\Carbon::parse($reservation->trajet->heure_trajet)->format('H:i') }}</span>
            </div>

            <div class="info-row">
                <span>Prix Payé</span>
                <span class="info-value" style="color: #00b894;">{{ number_format($reservation->trajet->prix_par_place / 11, 2) }} €</span>
            </div>

            <div class="qr-code">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=Ticket-{{ $reservation->id }}" alt="QR">
            </div>

            <a href="{{ route('home') }}" class="btn-home">Retour à l'accueil</a>
        </div>
    </div>

</body>
</html>