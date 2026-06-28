<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show(Request $request)
    {
        $cart = Cart::with('items.product.category')
            ->where('user_id', $request->user()->id)
            ->first();

        if (! $cart) {
            return response()->json(['data' => ['items' => [], 'total' => 0]]);
        }

        return new CartResource($cart);
    }

    public function addItem(StoreCartItemRequest $request)
    {
        $user = $request->user();
        $product = Product::findOrFail($request->product_id);

        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        $existingItem = $cart->items()->where('product_id', $product->id)->first();

        if ($existingItem) {
            $existingItem->increment('quantity', $request->quantity);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);
        }

        $cart->load('items.product.category');

        return new CartResource($cart);
    }

    public function updateItem(UpdateCartItemRequest $request, CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $cartItem->load('cart.items.product.category');

        return new CartResource($cartItem->cart);
    }

    public function removeItem(Request $request, CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé.'], 403);
        }

        $cart = $cartItem->cart;
        $cartItem->delete();

        $cart->load('items.product.category');

        return new CartResource($cart);
    }

    public function clear(Request $request)
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json(['data' => ['items' => [], 'total' => 0]]);
    }
}
