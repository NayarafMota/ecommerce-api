<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            return response()->json(Order::with('items.product')->get());
        }

        return response()->json(
            $user->orders()->with('items.product')->get()
        );
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        return response()->json($order->load('items.product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = Auth::user();
        $order = Order::create([
            'user_id' => $user->id,
            'total' => 0,
            'status' => 'pending',
        ]);

        $total = 0;
        foreach ($validated['items'] as $item) {
            $price = \App\Models\Product::find($item['product_id'])->price;
            $total += $price * $item['quantity'];

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $price,
            ]);
        }

        $order->update(['total' => $total]);
        return response()->json($order->load('items.product'), 201);
    }

    public function update(Request $request, Order $order)
    {
        $this->authorize('update', $order);
        $order->update($request->only('status'));
        return response()->json($order);
    }

    public function destroy(Order $order)
    {
        $this->authorize('delete', $order);
        $order->delete();
        return response()->json(['message' => 'Pedido excluído com sucesso.']);
    }
}
