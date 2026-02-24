<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunless Express - Covoiturage</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="container nav-container">
        <a href="{{ route('home') }}" class="logo">Sunless<span class="highlight">Express</span></a>
        <div class="nav-links">
            @auth
                @if(Auth::user()->role === 'conducteur')
                    <a href="{{ route('trajets.create') }}" class="btn-login" style="margin-right: 15px; border-color: var(--primary); color: var(--primary);">
                        + Publier un trajet
                    </a>
                @endif

                <div class="user-menu">
                    <span class="user-name">{{ Auth::user()->prenom }} ({{ ucfirst(Auth::user()->role) }})</span>
                    
                    @if(Auth::user()->role === 'passager')
                        <a href="{{ route('trajets.history') }}" style="color: white; margin-right: 15px; margin-left:10px; text-decoration: underline; font-size: 0.9rem;">
                            Mes Billets
                        </a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="btn-logout">Déconnexion</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn-login">Connexion</a>
                <a href="{{ route('register') }}" class="btn-register">S'inscrire</a>
            @endauth
        </div>
    </div>
</nav>

<header class="hero">
    <div class="container hero-content">
        <h1 class="fade-in">Voyagez sans <span class="highlight">Limites</span>.</h1>
        <p class="fade-in delay-1">Le covoiturage fiable, rapide et sécurisé.</p>
    </div>
</header>

<div class="search-container container fade-in delay-2">
    <form method="GET" action="{{ route('home') }}" class="search-form">
        <div class="input-group">
            <label>Départ</label>
            <input type="text" name="ville_depart" value="{{ request('ville_depart') }}" placeholder="Ville de départ">
        </div>
        <div class="input-group">
            <label>Arrivée</label>
            <input type="text" name="ville_arrivee" value="{{ request('ville_arrivee') }}" placeholder="Ville d'arrivée">
        </div>
        <div class="input-group">
            <label>Date</label>
            <input type="date" name="date_trajet" value="{{ request('date_trajet') }}">
        </div>
        <button type="submit" class="btn-search">Rechercher</button>
    </form>
</div>

<main class="container results-section">
    @if(isset($trajets) && $trajets->count() > 0)
        <h2 class="section-title">Trajets Disponibles</h2>
        <div class="cards-grid">
            @foreach($trajets as $trajet)
                <div class="card scroll-hidden">
                    <div class="card-header">
                        <span class="price">{{ number_format($trajet->prix_par_place / 11, 2) }} €</span>
                        <span class="date">{{ \Carbon\Carbon::parse($trajet->date_trajet)->format('d M') }}</span>
                    </div>
                    <div class="card-body">
                        <div class="route">
                            <span class="city">{{ $trajet->ville_depart }}</span>
                            <span class="arrow">➝</span>
                            <span class="city">{{ $trajet->ville_arrivee }}</span>
                        </div>
                        <div class="driver-info">
                            <div class="avatar-circle">{{ substr($trajet->conducteur->prenom, 0, 1) }}</div>
                            <span>{{ $trajet->conducteur->prenom }}</span>
                        </div>
                    </div>

                    <div style="margin-top: auto;">
                        @auth
                            @if(Auth::user()->role === 'conducteur')
                                
                                @if($trajet->conducteur_id == Auth::id())
                                    <a href="{{ route('trajets.edit', $trajet->id) }}" class="btn-book" style="border-color: #ff9f43; color: #ff9f43; text-align:center; display:block; text-decoration: none;">
                                        <i class="fas fa-edit"></i> Modifier
                                    </a>
                                @else
                                    <button class="btn-book" style="opacity: 0.5; cursor: not-allowed; border-color: #555; color: #555; width: 100%;">
                                        Conducteur
                                    </button>
                                @endif
                                @else
                                @php
                                    $isBooked = \App\Models\Reservation::where('user_id', Auth::id())
                                                ->where('trajet_id', $trajet->id)
                                                ->exists();
                                @endphp

                                @if($isBooked)
                                    <button class="btn-book" style="background: #00b894; border-color: #00b894; color: black; cursor: default; width: 100%;">
                                        <i class="fas fa-check"></i> Réservé
                                    </button>
                                @else
                                    <a href="{{ route('trajets.payment', ['id' => $trajet->id]) }}" class="btn-book" style="text-decoration:none; text-align:center; display:block;">
                                        Réserver
                                    </a>
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn-book" style="text-decoration:none; text-align:center; display:block;">
                                Réserver
                            </a>
                        @endauth
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <h3>Aucun trajet trouvé</h3>
            <p>Essayez une autre date ou une autre ville.</p>
        </div>
    @endif
</main>

<script src="{{ asset('js/index.js') }}"></script>
</body>
</html>