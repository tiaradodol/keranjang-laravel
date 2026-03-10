<?php

namespace App\Http\Controllers;
use App\Models\Order;


use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders=Order::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('user', 'orderItems.product')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }
    public function update(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:pending,processing,completed,cancelled',
        'payment_status' => 'required|in:unpaid,paid',
    ]);

    $order = Order::findOrFail($id);
    $order->status = $request->status;
    $order->payment_status = $request->payment_status;
    $order->save();

    return redirect()->route('admin.orders.index')
        ->with(['success' => 'Order status updated successfully']);
}

}
