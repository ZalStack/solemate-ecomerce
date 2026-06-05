<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TransactionLog;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $whatsapp;

    public function __construct(WhatsAppService $whatsapp)
    {
        $this->whatsapp = $whatsapp;
    }

    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'paid' => Order::where('status', 'paid')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'completed' => Order::where('status', 'done')->count(),
        ];
        return view('admin.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user', 'transactionLogs');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,done,failed,expired'
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        DB::beginTransaction();

        try {
            $order->update(['status' => $newStatus]);

            if ($newStatus === 'paid' && !$order->paid_at) {
                $order->update(['paid_at' => now()]);
            }

            // Add transaction log
            $order->addLog(
                'status_update',
                "Status changed from {$oldStatus} to {$newStatus}",
                ['old_status' => $oldStatus, 'new_status' => $newStatus]
            );

            // Send WhatsApp notification
            if (in_array($newStatus, ['paid', 'shipped', 'done', 'failed'])) {
                $this->whatsapp->sendOrderStatusUpdate($order);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Order status updated successfully. Notification sent to customer.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error updating status: ' . $e->getMessage());
        }
    }

    public function sendInvoice(Order $order)
    {
        try {
            $this->whatsapp->sendInvoice($order);
            $order->addLog('invoice_sent', 'Invoice sent via WhatsApp');

            return redirect()->back()->with('success', 'Invoice sent successfully via WhatsApp');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to send invoice: ' . $e->getMessage());
        }
    }

    public function updateTracking(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:100'
        ]);

        $order->update(['tracking_number' => $request->tracking_number]);
        $order->addLog('tracking_added', 'Tracking number added', ['tracking_number' => $request->tracking_number]);

        // Send tracking notification via WhatsApp
        $this->whatsapp->sendOrderStatusUpdate($order);

        return redirect()->back()->with('success', 'Tracking number added and notification sent');
    }
}
