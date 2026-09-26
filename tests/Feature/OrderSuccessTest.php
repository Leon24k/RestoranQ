<?php

use App\Models\Order;
use App\Models\Table;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('order success page cannot expose an order without session ownership', function () {
    $table = Table::create([
        'table_number' => 'A1',
        'capacity' => 2,
        'status' => 'available',
    ]);
    $order = Order::create([
        'table_id' => $table->id,
        'customer_name' => 'Customer',
        'total_price' => 25000,
        'status' => 'pending',
    ]);

    $this->get(route('order.success', $order))
        ->assertNotFound();
});

test('order success page is available once for the creating session', function () {
    $table = Table::create([
        'table_number' => 'A1',
        'capacity' => 2,
        'status' => 'available',
    ]);
    $order = Order::create([
        'table_id' => $table->id,
        'customer_name' => 'Customer',
        'total_price' => 25000,
        'status' => 'pending',
    ]);

    $this->withSession(['order_success_id' => $order->id])
        ->get(route('order.success', $order))
        ->assertOk()
        ->assertViewIs('cart.success');

    $this->get(route('order.success', $order))
        ->assertNotFound();
});