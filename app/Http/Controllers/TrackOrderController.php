<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{
    public function index()
    {
        return view('track-order');
    }

    public function track(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string'
        ]);

        $order = Order::where('reference', $request->order_id)
            ->with(['items.product', 'transactionLogs'])
            ->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found. Please check your order ID.');
        }

        return view('track-order-result', compact('order'));
    }

    public function show($reference)
    {
        $order = Order::where('reference', $reference)
            ->with(['items.product', 'transactionLogs'])
            ->firstOrFail();

        return view('track-order-result', compact('order'));
    }
}
