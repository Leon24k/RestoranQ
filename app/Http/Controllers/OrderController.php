<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $order = DB::transaction(function () use ($validated, $total, $cart) {
            $order = Order::create([
                'table_id'      => $validated['table_id'],
                'customer_name' => $validated['customer_name'],
                'total_price'   => $total,
                'status'        => 'pending',
            ]);

            foreach ($cart as $menuId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id'  => $menuId,
                    'quantity' => $item['quantity'],
                    'price'    => $item['price'],
                ]);
            }

            return $order;
        });

        // Kosongkan keranjang
        session()->forget('cart');
        session()->put('order_success_id', $order->id);

        return redirect()->route('order.success', $order)->with('success', 'Pesanan berhasil dibuat!');
    }

    /**
     * Halaman konfirmasi pesanan berhasil.
     */
    public function success(Order $order)
    {
        abort_unless(session('order_success_id') === $order->id, 404);

        session()->forget('order_success_id');
        $order->load('items.menu', 'table');
        return view('cart.success', compact('order'));
    }
}
