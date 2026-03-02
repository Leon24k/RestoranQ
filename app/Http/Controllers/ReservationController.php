<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Simpan data reservasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'required|string|max:20',
            'date'   => 'required|date|after_or_equal:today',
            'time'   => 'required',
            'guests' => 'required|integer|min:1|max:20',
        ]);

        Reservation::create([
            'name'       => $validated['name'],
            'phone'      => $validated['phone'],
            'date'       => $validated['date'],
            'time'       => $validated['time'],
            'party_size' => $validated['guests'],
            'status'     => 'pending',
        ]);

        return redirect()->route('home')->with('success', 'Reservasi berhasil dibuat! Kami akan segera menghubungi Anda.');
    }
}
