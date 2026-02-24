<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trajets', function (Blueprint $table) {
            $table->id();
            // Connects to the users table (Foreign Key)
            $table->foreignId('conducteur_id')->constrained('users')->onDelete('cascade');
            
            $table->string('ville_depart');
            $table->string('ville_arrivee');
            $table->date('date_trajet');
            $table->time('heure_trajet');
            $table->integer('nb_places_total');
            $table->integer('nb_places_restantes');
            $table->decimal('prix_par_place', 8, 2);
            $table->enum('statut', ['ouvert', 'complet', 'annule'])->default('ouvert');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trajets');
    }
};
