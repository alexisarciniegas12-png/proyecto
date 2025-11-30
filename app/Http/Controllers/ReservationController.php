<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (in_array($user->role->name, ['Administrador', 'Empleado'])) {
            $reservations = Reservation::with(['user', 'event'])->paginate(10);
        } else {
            // Cliente: solo sus reservas
            $reservations = Reservation::with(['user', 'event'])
                ->where('user_id', $user->id)
                ->paginate(10);
        }

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $events = Event::all(); // cliente elige evento
        return view('reservations.create', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'reservation_date' => 'required|date',
        ]);

        Reservation::create([
            'user_id' => Auth::id(),
            'event_id' => $request->event_id,
            'reservation_date' => $request->reservation_date,
            'status' => 'Pending',
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reserva creada exitosamente.');
    }

    public function edit(Reservation $reservation)
    {
        $events = Event::all();
        return view('reservations.edit', compact('reservation', 'events'));
    }

    public function update(Request $request, Reservation $reservation)
    {

        $request->validate([
            'event_id' => 'required|exists:events,id',
            'reservation_date' => 'required|date',
            'status' => 'required|in:Pending,Confirmed,Cancelled',
        ]);

        $reservation->update($request->only('event_id', 'reservation_date', 'status'));

        return redirect()->route('reservations.index')->with('success', 'Reserva actualizada exitosamente.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Reserva eliminada exitosamente.');
    }
}
