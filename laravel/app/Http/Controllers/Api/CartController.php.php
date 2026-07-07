<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show(Request $request)
    {
        $cart = $this->getCart($request);

        return response()->json([
            'items' => $cart->items()->with('product')->get(),
            'total' => $cart->total(),
        ]);
    }

    public function addItem(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $quantity = $data['quantity'] ?? 1;

        if ($product->stock < $quantity) {
            return response()->json(['message' => 'Not enough stock available.'], 422);
        }

        $cart = $this->getCart($request);

        $item = $cart->items()->where('product_id', $product->id)->first();

        if ($item) {
            $item->increment('quantity', $quantity);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        return response()->json([
            'items' => $cart->items()->with('product')->get(),
            'total' => $cart->total(),
        ], 201);
    }

    public function updateItem(Request $request, int $itemId)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $this->getCart($request);
        $item = $cart->items()->findOrFail($itemId);
        $item->update(['quantity' => $data['quantity']]);

        return response()->json([
            'items' => $cart->items()->with('product')->get(),
            'total' => $cart->total(),
        ]);
    }

    public function removeItem(Request $request, int $itemId)
    {
        $cart = $this->getCart($request);
        $cart->items()->where('id', $itemId)->delete();

        return response()->json([
            'items' => $cart->items()->with('product')->get(),
            'total' => $cart->total(),
        ]);
    }

    public function clear(Request $request)
    {
        $cart = $this->getCart($request);
        $cart->items()->delete();

        return response()->json(['message' => 'Cart cleared.']);
    }

    private function getCart(Request $request)
    {
        return $request->user()->cart()->firstOrCreate([]);
    }
}
