<?php

namespace App\Http\Controllers;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Invitation;
use App\Mail\RegistrationConfirmationMail;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class EventController extends Controller
{
    public function show(Event $event): View
    {
        // Si l'événement est privé, vérifier qu'on a une invitation valide
        if (!$event->is_public) {
            $token = request()->query('token');

            if ($token) {
                $invitation = Invitation::where('token', $token)
                    ->where('event_id', $event->id)
                    ->first();

                if ($invitation && ($invitation->isAccepted() || $invitation->isPending())) {
                    return view('events.show', compact('event', 'invitation'));
                }
            }

            abort(403, 'Cet événement est privé et nécessite une invitation valide.');
        }

        return view('events.show', compact('event'));
    }


    public function index(): View
    {
        $events = Event::query()
            ->where('is_public', true)
            ->where('date_start', '>=', now())
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    public function register(Event $event): View
    {
        $token = null;
        $invitation = null;

        // Si l'événement est privé, vérifier l'invitation
        if (!$event->is_public) {
            $token = request()->query('token');

            if (!$token) {
                abort(403, 'Cet événement est privé et nécessite une invitation.');
            }

            $invitation = Invitation::where('token', $token)
                ->where('event_id', $event->id)
                ->first();

            if (!$invitation) {
                abort(403, 'Invitation invalide.');
            }

            if (!$invitation->isAccepted()) {
                return redirect()->route('invitations.show', $token)
                    ->with('error', 'Vous devez d\'abord accepter l\'invitation.');
            }
        }

        return view('events.register', compact('event', 'invitation', 'token'));
    }

    public function storeRegistration(Request $request, Event $event)
    {
        // Si l'événement est privé, vérifier l'invitation
        if (!$event->is_public) {
            $token = $request->input('token') ?? request()->query('token');

            if (!$token) {
                abort(403, 'Cet événement est privé et nécessite une invitation.');
            }

            $invitation = Invitation::where('token', $token)
                ->where('event_id', $event->id)
                ->first();

            if (!$invitation || !$invitation->isAccepted()) {
                abort(403, 'Invitation invalide ou non acceptée.');
            }
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'dietary_restrictions' => 'nullable|string|max:500',
            'guests_count' => 'required|integer|min:0|max:2',
            'guests' => 'nullable|array',
            'guests.*.name' => 'required|string|max:255',
            'guests.*.dietary_restrictions' => 'nullable|string|max:255',
        ]);

        // Vérifier si l'événement n'est pas complet
        $totalRequested = 1 + $validated['guests_count'];
        if ($event->availableSpots() < $totalRequested) {
            return back()->with('error', 'Désolé, il n\'y a plus assez de places disponibles pour cet événement.');
        }

        // Créer l'inscription
        $registration = Registration::create([
            'event_id' => $event->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'dietary_restrictions' => $validated['dietary_restrictions'],
            'guests_count' => $validated['guests_count'],
            'guests_details' => $validated['guests'] ?? null,
            'status' => 'confirmed',
            'cancel_token' => Str::random(40),
        ]);

        // Envoyer email de confirmation pour tous les événements
        Mail::to($registration->email)->send(new RegistrationConfirmationMail($registration));

        return redirect()->route('events.confirmation', $event->slug)
            ->with('success', 'Inscription confirmée ! Vous recevrez un email de confirmation.');
    }

    public function cancelRegistration(string $token): View
    {
        $registration = Registration::where('cancel_token', $token)->firstOrFail();

        if ($registration->status !== 'cancelled') {
            $registration->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);
        }

        return view('events.cancelled');
    }

    public function confirmation(Event $event): View
    {
        return view('events.confirmation', compact('event'));
    }

    public function showInvitation(string $token): View
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();
        $event = $invitation->event;

        return view('invitations.show', compact('invitation', 'event'));
    }

    public function acceptInvitation(string $token)
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();

        if (!$invitation->isPending()) {
            return redirect()->route('invitations.show', $token)
                ->with('error', 'Cette invitation a déjà reçu une réponse.');
        }

        $invitation->accept();

        return redirect()->route('events.register', ['event' => $invitation->event->slug, 'token' => $token])
            ->with('success', 'Invitation acceptée ! Veuillez remplir le formulaire d\'inscription.');
    }

    public function refuseInvitation(string $token)
    {
        $invitation = Invitation::where('token', $token)->firstOrFail();

        if (!$invitation->isPending()) {
            return redirect()->route('invitations.show', $token)
                ->with('error', 'Cette invitation a déjà reçu une réponse.');
        }

        $invitation->refuse();

        return redirect()->route('invitations.show', $token)
            ->with('success', 'Vous avez refusé l\'invitation.');
    }

}

