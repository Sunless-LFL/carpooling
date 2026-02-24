<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trajet extends Model
{
    use HasFactory;

    protected $fillable = [
        'conducteur_id', 
        'ville_depart', 
        'ville_arrivee', 
        'date_trajet', 
        'heure_trajet', 
        'nb_places_total', 
        'nb_places_restantes', 
        'prix_par_place', 
        'statut'
    ];

    // Relationship: A trip belongs to a driver (User)
    public function conducteur() {
        return $this->belongsTo(User::class, 'conducteur_id');
    }
}