<?php

namespace App\Http\Controllers;

use App\Models\Trajet;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrajetController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | 1. SEARCH & PUBLIC LISTING
    |--------------------------------------------------------------------------
    */
    public function index(Request $request)
    {
        $query = Trajet::query();

        if ($request->filled('ville_depart')) {
            $query->where('ville_depart', 'like', '%' . $request->ville_depart . '%');
        }

        if ($request->filled('ville_arrivee')) {
            $query->where('ville_arrivee', 'like', '%' . $request->ville_arrivee . '%');
        }

        if ($request->filled('date_trajet')) {
            $query->whereDate('date_trajet', $request->date_trajet);
        }

        // Show newest trips first
        $trajets = $query->orderBy('date_trajet', 'desc')->get();

        return view('home', compact('trajets'));
    }

    /*
    |--------------------------------------------------------------------------
    | 2. DRIVER ACTIONS (Publish & Edit)
    |--------------------------------------------------------------------------
    */
    
    // Show "Publish Trip" Form
    public function create()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }
        return view('trajets.create');
    }

    // Save New Trip
    public function store(Request $request)
    {
        $validated = $request->validate([
            'ville_depart' => 'required|string|max:255',
            'ville_arrivee' => 'required|string|max:255',
            'date_trajet' => 'required|date|after:today',
            'heure_trajet' => 'required',
            'prix_par_place' => 'required|numeric|min:0',
            'nb_places_total' => 'required|integer|min:1|max:8',
        ]);

        Trajet::create([
            'conducteur_id' => auth()->id(),
            'ville_depart' => $validated['ville_depart'],
            'ville_arrivee' => $validated['ville_arrivee'],
            'date_trajet' => $validated['date_trajet'],
            'heure_trajet' => $validated['heure_trajet'],
            'prix_par_place' => $validated['prix_par_place'],
            'nb_places_total' => $validated['nb_places_total'],
            'nb_places_restantes' => $validated['nb_places_total'],
            'statut' => 'ouvert',
        ]);

        return redirect()->route('home');
    }

    // Show "Edit Trip" Form
    public function edit($id)
    {
        $trajet = Trajet::findOrFail($id);

        // SECURITY: Only the driver who created it can edit it
        if ($trajet->conducteur_id != auth()->id()) {
            abort(403, "Accès refusé. Ce n'est pas votre trajet.");
        }

        return view('trajets.edit', compact('trajet'));
    }

    // Update Trip in Database
    public function update(Request $request, $id)
    {
        $trajet = Trajet::findOrFail($id);

        // SECURITY CHECK
        if ($trajet->conducteur_id != auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'ville_arrivee' => 'required|string|max:255',
            'prix_par_place' => 'required|numeric|min:0',
            'heure_trajet' => 'required',
        ]);

        $trajet->update($validated);

        return redirect()->route('home');
    }

    /*
    |--------------------------------------------------------------------------
    | 3. PAYMENT FLOW
    |--------------------------------------------------------------------------
    */

    // Show Payment Hub (Selection Page)
    public function showPayment($id)
    {
        $trajet = Trajet::findOrFail($id);
        
        // Prevent booking your own trip
        if ($trajet->conducteur_id == auth()->id()) {
            return redirect()->route('home'); 
        }

        return view('trajets.payment', compact('trajet'));
    }

    // Show Credit Card Page
    public function paymentCard($id)
    {
        $trajet = Trajet::findOrFail($id);
        return view('trajets.card', compact('trajet')); 
    }

    // Show PayPal Page
    public function paymentPaypal($id)
    {
        $trajet = Trajet::findOrFail($id);
        return view('trajets.paypal', compact('trajet'));
    }

    // Process Payment & Create Reservation
    public function processPayment(Request $request, $id)
    {
        $data = $request->validate([
            'payment_method' => 'required|string|in:Carte Bancaire,Apple Pay,PayPal',
        ]);

        $reservation = DB::transaction(function () use ($id, $data) {
            $updated = Trajet::whereKey($id)->where('statut', 'ouvert')
                ->where('nb_places_restantes', '>', 0)
                ->decrement('nb_places_restantes');
            abort_unless($updated === 1, 409, 'Trajet indisponible.');

            return Reservation::create([
                'user_id' => auth()->id(),
                'trajet_id' => $id,
                'payment_method' => $data['payment_method'],
            ]);
        }, 3);

        // Redirect to Ticket
        return redirect()->route('trajets.ticket', $reservation->id);
    }

    // Show Final Ticket
    public function showTicket($id)
    {
        $reservation = Reservation::findOrFail($id);
        
        // Security: Ensure the user viewing the ticket is the one who bought it
        // (Optional check, good practice)
        if($reservation->user_id != auth()->id() && $reservation->trajet->conducteur_id != auth()->id()) {
             abort(403);
        }

        return view('trajets.ticket', compact('reservation'));
    }

    /*
    |--------------------------------------------------------------------------
    | 4. PASSENGER ACTIONS (History & Refunds)
    |--------------------------------------------------------------------------
    */

    // Show "My Tickets" (Basket)
    public function myTickets()
    {
        // Get reservations for the logged-in user
        $reservations = Reservation::where('user_id', auth()->id())
                        ->with('trajet')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('trajets.history', compact('reservations'));
    }

    // Cancel/Refund Reservation
    public function cancelReservation($id)
    {
        DB::transaction(function () use ($id) {
            $reservation = Reservation::lockForUpdate()->findOrFail($id);
            abort_unless($reservation->user_id == auth()->id(), 403);
            $restored = Trajet::whereKey($reservation->trajet_id)
                ->whereColumn('nb_places_restantes', '<', 'nb_places_total')
                ->increment('nb_places_restantes');
            abort_unless($restored === 1, 409, 'Capacité incohérente.');
            $reservation->delete();
        }, 3);

        return back()->with('success', 'Remboursement effectué.');
    }
}
