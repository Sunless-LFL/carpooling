<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Trajet;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a Fake Driver (User)
        $driver = User::create([
            'nom' => 'Dupont',
            'prenom' => 'Jean',
            'email' => 'jean@example.com',
            'password' => Hash::make('password123'), // We can use this to login later!
            'telephone' => '0612345678',
        ]);

        // 2. Create 3 Fake Trips linked to this driver
        Trajet::create([
            'conducteur_id' => $driver->id,
            'ville_depart' => 'Paris',
            'ville_arrivee' => 'Lyon',
            'date_trajet' => '2025-12-25',
            'heure_trajet' => '08:00:00',
            'nb_places_total' => 4,
            'nb_places_restantes' => 3,
            'prix_par_place' => 45.50,
            'statut' => 'ouvert',
        ]);

        Trajet::create([
            'conducteur_id' => $driver->id,
            'ville_depart' => 'Marseille',
            'ville_arrivee' => 'Nice',
            'date_trajet' => '2025-12-26',
            'heure_trajet' => '14:30:00',
            'nb_places_total' => 3,
            'nb_places_restantes' => 1,
            'prix_par_place' => 15.00,
            'statut' => 'ouvert',
        ]);

        Trajet::create([
            'conducteur_id' => $driver->id,
            'ville_depart' => 'Bordeaux',
            'ville_arrivee' => 'Toulouse',
            'date_trajet' => '2025-12-28',
            'heure_trajet' => '10:00:00',
            'nb_places_total' => 2,
            'nb_places_restantes' => 2,
            'prix_par_place' => 25.00,
            'statut' => 'ouvert',
        ]);
    }
}