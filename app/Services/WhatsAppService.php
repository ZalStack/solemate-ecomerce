<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected $apiUrl;
    protected $apiKey;
    protected $phoneNumber;

    public function __construct()
    {
        // Using Fonnte.com API (free WhatsApp gateway)
        $this->apiUrl = 'https://api.fonnte.com/send';
        $this->apiKey = env('FONNTE_API_KEY', '');
        $this->phoneNumber = env('ADMIN_PHONE', '');
    }

    public function sendInvoice(Order $order)
    {
        if (!$this->apiKey) {
            Log::warning('WhatsApp API key not configured');
            return false;
        }

        $message = $this->generateInvoiceMessage($order);

        // Send to customer
        if ($order->customer_phone) {
            $this->sendMessage($order->customer_phone, $message);
        }

        // Send to admin
        if ($this->phoneNumber) {
            $this->sendMessage($this->phoneNumber, $message);
        }

        return true;
    }

    public function sendOrderStatusUpdate(Order $order)
    {
        if (!$this->apiKey) {
            return false;
        }

        $statusMessages = [
            'pending' => '⏳ Your order is pending payment confirmation.',
            'paid' => '✅ Payment confirmed! Your order is being processed.',
            'shipped' => '🚚 Great news! Your order has been shipped.',
            'done' => '🎉 Order completed! Thank you for shopping with SoleMate.',
            'failed' => '❌ Payment failed. Please try again or contact support.',
            'expired' => '⏰ Payment expired. Please place a new order.'
        ];

        $message = $this->generateStatusMessage($order, $statusMessages[$order->status] ?? 'Status updated');

        if ($order->customer_phone) {
            $this->sendMessage($order->customer_phone, $message);
        }

        return true;
    }

    protected function generateInvoiceMessage(Order $order)
    {
        $items = "";
        foreach ($order->items as $item) {
            $items .= "• {$item->product_name} (Size: {$item->size}) x{$item->quantity} = Rp " . number_format($item->subtotal, 0, ',', '.') . "\n";
        }

        return "🧾 *INVOICE SOLEMATE STORE*\n\n" .
               "━━━━━━━━━━━━━━━━━━━━━━\n" .
               "*Order ID:* {$order->reference}\n" .
               "*Date:* " . $order->created_at->format('d/m/Y H:i') . "\n" .
               "*Customer:* {$order->customer_name}\n" .
               "*Phone:* {$order->customer_phone}\n" .
               "━━━━━━━━━━━━━━━━━━━━━━\n" .
               "*Order Items:*\n{$items}\n" .
               "━━━━━━━━━━━━━━━━━━━━━━\n" .
               "*Total Amount:* Rp " . number_format($order->total_amount, 0, ',', '.') . "\n" .
               "*Status:* " . strtoupper($order->status) . "\n" .
               "━━━━━━━━━━━━━━━━━━━━━━\n" .
               "*Shipping Address:*\n{$order->shipping_address}\n" .
               "━━━━━━━━━━━━━━━━━━━━━━\n" .
               "Thank you for shopping at SoleMate! 👟\n" .
               "Track your order: " . route('track.order', $order->reference);
    }

    protected function generateStatusMessage(Order $order, $statusText)
    {
        return "🔄 *ORDER STATUS UPDATE*\n\n" .
               "Order ID: {$order->reference}\n" .
               "Status: {$statusText}\n\n" .
               "Track your order: " . route('track.order', $order->reference) . "\n\n" .
               "Thank you for shopping at SoleMate!";
    }

    protected function sendMessage($phone, $message)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => $this->apiKey
            ])->post($this->apiUrl, [
                'target' => $phone,
                'message' => $message,
                'countryCode' => '62'
            ]);

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('WhatsApp send error: ' . $e->getMessage());
            return false;
        }
    }
}
