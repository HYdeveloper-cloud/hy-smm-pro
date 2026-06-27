<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 📋 Show all orders
    public function index()
    {
        // Keep it simple for now: index page shows stored fields.
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // Create form
    public function create()
    {
        $services = \App\Models\Service::where('status', 1)->get();
        $charge = 0;

        return view('admin.orders.create', compact('services', 'charge'));
    }

    // Store order
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'service_id' => 'required|integer|exists:services,id',
            'link' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|string|in:pending,processing,completed,cancelled',
        ]);

        $service = \App\Models\Service::findOrFail($request->service_id);
        $quantity = (int) $request->quantity;

        // rate is per 1000
        $charge = (float) $service->rate * $quantity / 1000;
        $charge = round($charge, 2);

        $order = Order::create([
            'user_id' => $request->user_id,
            'service_id' => $request->service_id,
            'link' => $request->link,
            'quantity' => $quantity,
            'charge' => $charge,
            'status' => $request->status,
            // snapshot from service
            'service_name' => $service->name,
            'service_category' => $service->category,
            'service_description' => $service->description,
            'service_rate' => $service->rate,
            'service_min' => $service->min,
            'service_max' => $service->max,
        ]);


        return redirect()->route('admin.orders.index')->with('success', 'Order created successfully');
    }

    // Edit form
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $services = \App\Models\Service::all();

        $service = \App\Models\Service::findOrFail($order->service_id);
        $charge = round((float) $service->rate * (int) $order->quantity / 1000, 2);

        return view('admin.orders.edit', compact('order', 'services', 'charge'));
    }

    // Update order
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'service_id' => 'required|integer|exists:services,id',
            'link' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'status' => 'required|string|in:pending,processing,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);

        $service = \App\Models\Service::findOrFail($request->service_id);
        $quantity = (int) $request->quantity;
        $charge = round((float) $service->rate * $quantity / 1000, 2);

        $order->update([
            'user_id' => $request->user_id,
            'service_id' => $request->service_id,
            'link' => $request->link,
            'quantity' => $quantity,
            'charge' => $charge,
            'status' => $request->status,

            // snapshot from service
            'service_name' => $service->name,
            'service_category' => $service->category,
            'service_description' => $service->description,
            'service_rate' => $service->rate,
            'service_min' => $service->min,
            'service_max' => $service->max,
        ]);


        return redirect()->route('admin.orders.index')->with('success', 'Order updated successfully');
    }

    // ✏️ Update order status (quick update)
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated');
    }

    // 🗑 Delete order
    public function destroy($id)
    {
        Order::findOrFail($id)->delete();
        return back()->with('success', 'Order deleted');
    }
}
