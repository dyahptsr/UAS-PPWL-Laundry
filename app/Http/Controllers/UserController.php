<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)->with('service')->get();
        return view('user.dashboard', compact('orders'));
    }

    public function services()
    {
        $services = Service::all();
        return view('user.services', compact('services'));
    }

    public function createOrder(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $service = Service::find($request->service_id);
        $totalPrice = $service->price * $request->quantity;

        Order::create([
            'user_id' => Auth::id(),
            'service_id' => $request->service_id,
            'quantity' => $request->quantity,
            'total_price' => $totalPrice,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Order placed successfully!');
    }

    public function orderStatus($id)
    {
        $order = Order::where('id', $id)->where('user_id', Auth::id())->with('service')->firstOrFail();
        return view('user.order_status', compact('order'));
    }
}
