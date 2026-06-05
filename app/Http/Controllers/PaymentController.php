<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class PaymentController extends Controller
{
    public function notification(Request $request)
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $notification = new Notification();

        $orderId = $notification->order_id;
        $transactionStatus = $notification->transaction_status;
        $paymentType = $notification->payment_type;

        $order = Order::where('reference', $orderId)->first();

        if ($order) {
            switch ($transactionStatus) {
                case 'capture':
                case 'settlement':
                    $order->update([
                        'status' => 'paid',
                        'payment_type' => $paymentType,
                        'paid_at' => now()
                    ]);
                    break;
                case 'pending':
                    $order->update(['status' => 'pending']);
                    break;
                case 'deny':
                case 'cancel':
                case 'expire':
                    $order->update(['status' => 'failed']);
                    break;
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
