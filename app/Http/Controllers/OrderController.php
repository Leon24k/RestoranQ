<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Tampilkan halaman checkout.
     */
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang kosong. Silakan pilih menu terlebih dahulu.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $tables = Table::orderBy('table_number')->get();

        return view('cart.checkout', compact('cart', 'total', 'tables'));
    }

    /**
     * Proses pemesanan.
     */
    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Keranjang kosong.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'table_id'      => 'required|exists:tables,id',
        ]);

        // Hitung total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Buat order
        $order = Order::create([
            'table_id'      => $validated['table_id'],
            'customer_name' => $validated['customer_name'],
            'total_price'   => $total,
            'status'        => 'pending',
        ]);

        // Buat order items
        foreach ($cart as $menuId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id'  => $menuId,
                'quantity' => $item['quantity'],
                'price'    => $item['price'],
            ]);
        }

        // Kosongkan keranjang
        session()->forget('cart');

        return redirect()->route('order.success', $order)->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Halaman konfirmasi pesanan berhasil.
     */
    public function success(Order $order)
    {
        $order->load('items.menu', 'table');
        return view('cart.success', compact('order'));
    }
}
