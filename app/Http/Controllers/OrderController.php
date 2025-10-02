<?php
namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function show($id)
    {
        $order = Order::with('items.book')->findOrFail($id);

        return view('orders.show', compact('order'));
    }
}
