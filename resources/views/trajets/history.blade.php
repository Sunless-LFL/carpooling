<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Mes Billets</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .history-card {
            background: #161616; border: 1px solid #333; padding: 20px; border-radius: 12px; margin-bottom: 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .refund-btn {
            background: transparent; border: 1px solid #ff4757; color: #ff4757; 
            padding: 8px 15px; border-radius: 5px; cursor: pointer; transition: 0.3s;
        }
        .refund-btn:hover { background: #ff4757; color: white; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container nav-container">
        <a href="{{ route('home') }}" class="logo">Sunless<span class="highlight">Express</span></a>
        <a href="{{ route('home') }}" class="btn-login">Retour</a>
    </div>
</nav>

<div class="container" style="margin-top: 100px;">
    <h2 class="section-title">Mes Réservations</h2>

    @foreach($reservations as $res)
        <div class="history-card fade-in">
            <div>
                <h3 style="margin-bottom: 5px;">{{ $res->trajet->ville_depart }} ➝ {{ $res->trajet->ville_arrivee }}</h3>
                <p style="color: #aaa; font-size: 0.9rem;">
                    Date: {{ \Carbon\Carbon::parse($res->trajet->date_trajet)->format('d M') }} à {{ \Carbon\Carbon::parse($res->trajet->heure_trajet)->format('H:i') }}
                </p>
                <p style="color: #00b894; margin-top: 5px;">
                    Prix Payé: {{ number_format($res->trajet->prix_par_place / 11, 2) }} €
                </p>
                <a href="{{ route('trajets.ticket', $res->id) }}" style="color: white; font-size: 0.8rem; text-decoration: underline;">Voir le Ticket</a>
            </div>
            
            <form action="{{ route('reservations.cancel', $res->id) }}" method="POST" onsubmit="return confirm('Annuler ce billet ?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="refund-btn">
                    <i class="fas fa-undo"></i> Rembourser
                </button>
            </form>
        </div>
    @endforeach

    @if($reservations->isEmpty())
        <p style="text-align: center; color: #666;">Vous n'avez aucun billet en cours.</p>
    @endif
</div>

</body>
</html>