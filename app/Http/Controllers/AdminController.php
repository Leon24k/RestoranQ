<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $confirmedReservations = Reservation::where('status', 'confirmed')->count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $totalMenus = Menu::count();

        return view('admin.dashboard', compact(
            'totalReservations',
            'pendingReservations',
            'confirmedReservations',
            'totalOrders',
            'pendingOrders',
            'totalMenus'
        ));
    }

    public function reservations()
    {
        $reservations = Reservation::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.reservations.index', compact('reservations'));
    }

    public function showReservation(Reservation $reservation)
    {
        return view('admin.reservations.show', compact('reservation'));
    }

    public function updateReservation(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $reservation->update($validated);

        return redirect()->route('admin.reservations')->with('success', 'Status reservasi berhasil diperbarui.');
    }

    public function destroyReservation(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('admin.reservations')->with('success', 'Reservasi berhasil dihapus.');
    }

    // ─── ORDER MANAGEMENT ─────────────────────────────────

    public function orders()
    {
        $orders = Order::with('table', 'items')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        $order->load('table', 'items.menu');
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,preparing,served,paid',
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders')->with('success', 'Status pesanan berhasil diperbarui.');
    }
}

