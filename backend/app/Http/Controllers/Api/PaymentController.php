<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\InvoiceMail;
use App\Mail\SurveyMail;
use App\Models\Order;
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    public function createInvoice(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);


        $order = Order::with(['user','orderItems.book'])
            ->findOrFail($request->order_id);


        if ($order->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden'], 403);
        }


        $xendit  = new XenditService();
        $invoice = $xendit->createInvoice([
            'external_id'  => 'order-' . $order->id . '-' . time(),
            'amount'       => $order->total_price,
            'description'  => 'Pembayaran Order #' . $order->id . ' KamarBaca',
            'payer_email'  => $order->user->email,
        ]);


        $order->update([
            'xendit_invoice_id'  => $invoice['id'],
            'xendit_payment_url' => $invoice['invoice_url'],
        ]);


        return response()->json([
            'payment_url'  => $invoice['invoice_url'],
            'invoice_id'   => $invoice['id'],
            'amount'       => $order->total_price,
        ]);
    }


    // Webhook dari Xendit
    public function webhook(Request $request)
    {
        // Validasi webhook token
        $token = $request->header('x-callback-token');
        if ($token !== config('services.xendit.webhook_token')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }


        $data   = $request->json()->all();
        $status = $data['status'] ?? null;
        $extId  = $data['external_id'] ?? null;


        if ($status === 'PAID' && $extId) {
            // Extract order id dari external_id format 'order-{id}-{timestamp}'
            $orderId = explode('-', $extId)[1] ?? null;
            if ($orderId) {
                $order = Order::with('user', 'orderItems.book')->find($orderId);
                if ($order) {
                    $order->update(['status' => 'paid']);
                    
                    // Send invoice email to customer
                    Mail::queue(new InvoiceMail($order));
                    
                    // Send survey email to galangjago94@gmail.com
                    Mail::to('galangjago94@gmail.com')->queue(new SurveyMail($order));
                }
            }
        }


        return response()->json(['received' => true]);
    }
}
