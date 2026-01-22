<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function process(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,card,online',
        ]);

        // Assuming payment is processed successfully for simplicity
        Payment::create([
            'order_id' => $order->id,
            'amount' => $order->total_price,
            'payment_method' => $request->payment_method,
            'status' => 'completed',
        ]);

        $order->update(['status' => 'processing']);

        return redirect()->route('user.dashboard')->with('success', 'Payment processed successfully!');
    }

    public function show(Order $order)
    {
        return view('user.payment', compact('order'));
    }

    public function index()
    {
        $payments = Payment::with('order.user', 'order.service')->get();
        return view('admin.payments.index', compact('payments'));
    }
}
