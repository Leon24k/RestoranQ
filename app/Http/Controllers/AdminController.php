<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard admin.
     */
    public function dashboard()
    {
        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $confirmedReservations = Reservation::where('status', 'confirmed')->count();
        $totalOrders = Order::count();

        return view('admin.dashboard', compact(
            'totalReservations',
            'pendingReservations',
            'confirmedReservations',
            'totalOrders'
        ));
    }

    /**
     * Daftar semua reservasi.
     */
    public function reservations()
    {
        $reservations = Reservation::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Detail reservasi.
     */
    public function showReservation(Reservation $reservation)
    {
        return view('admin.reservations.show', compact('reservation'));
    }

    /**
     * Update status reservasi.
     */
    public function updateReservation(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update($validated);

        return redirect()->route('admin.reservations')->with('success', 'Status reservasi berhasil diperbarui.');
    }

    /**
     * Hapus reservasi.
     */
    public function destroyReservation(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('admin.reservations')->with('success', 'Reservasi berhasil dihapus.');
    }
}
