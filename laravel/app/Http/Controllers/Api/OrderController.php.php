<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()
            ->orders()
            ->with('items')
            ->orderByDesc('created_at')
            ->paginate(10);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return $order->load('items.product');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'shipping_country' => ['required', 'string', 'max:255'],
            'payment_method' => ['sometimes', 'string', 'in:cod,card'],
        ]);

        $user = $request->user();
        $cart = $user->cart()->with('items.product')->first();

        if (! $cart || $cart->items->isEmpty()) {
            throw ValidationException::withMessages(['cart' => ['Your cart is empty.']]);
        }

        foreach ($cart->items as $item) {
            if ($item->product->stock < $item->quantity) {
                throw ValidationException::withMessages([
                    'cart' => ["Not enough stock for {$item->product->name}."],
                ]);
            }
        }

        $order = DB::transaction(function () use ($data, $user, $cart) {
            $total = $cart->total();

            $order = Order::create([
                ...$data,
                'user_id' => $user->id,
                'status' => 'pending',
                'total' => $total,
                'payment_method' => $data['payment_method'] ?? 'cod',
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $cart->items()->delete();

            return $order;
        });

        return response()->json($order->load('items'), 201);
    }
}
