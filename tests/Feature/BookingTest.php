<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Trajet;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_one_ticket_can_consume_the_last_seat(): void
    {
        $driver = User::factory()->create(['role' => 'conducteur']);
        $buyer = User::factory()->create();
        $trip = Trajet::create([
            'conducteur_id' => $driver->id,
            'ville_depart' => 'Rabat', 'ville_arrivee' => 'Fès',
            'date_trajet' => now()->addDay()->toDateString(), 'heure_trajet' => '12:00',
            'nb_places_total' => 1, 'nb_places_restantes' => 1, 'prix_par_place' => 50,
        ]);
        $url = route('trajets.process', $trip->id);
        $payment = ['payment_method' => 'PayPal'];
        $this->actingAs($buyer)->post($url, [])->assertSessionHasErrors('payment_method');
        $this->post($url, $payment)->assertRedirect();
        $this->post($url, $payment)->assertStatus(409);
        $this->assertSame(0, (int) $trip->refresh()->nb_places_restantes);
        $ticket = Reservation::sole();
        $cancel = route('reservations.cancel', $ticket->id);
        $this->actingAs($driver)->delete($cancel)->assertForbidden();
        $this->assertSame(0, (int) $trip->refresh()->nb_places_restantes);
        $this->actingAs($buyer)->delete($cancel)->assertRedirect();
        $this->delete($cancel)->assertNotFound();
        $this->assertSame(1, (int) $trip->refresh()->nb_places_restantes);
        $this->assertDatabaseCount('reservations', 0);
    }
}
