<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function updateQuantity(Request $request, $id)
{
    $cart = Cart::find($id);
    if ($cart) {
        $cart->update(['quantity' => $request->quantity]);
    }
    return response()->json(['status' => 'ok']);
}

    public function addToCart(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        // Identify user or session
        $userId = Auth::id();
        $sessionId = $request->session()->getId();

        // Check if already in cart
        $cartItem = Cart::where(function ($q) use ($userId, $sessionId) {
                if ($userId) $q->where('user_id', $userId);
                else $q->where('session_id', $sessionId);
            })
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            Cart::create([
                'user_id' => $userId,
                'session_id' => $userId ? null : $sessionId,
                'product_id' => $productId,
                'quantity' => 1,
                'price' => $product->discount_price ?? $product->price,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Product added to cart successfully!'
        ]);
    }

    public function getCart(Request $request)
    {
        $userId = Auth::id();
        $sessionId = $request->session()->getId();

        $cartItems = Cart::with('product')
            ->where(function ($q) use ($userId, $sessionId) {
                if ($userId) $q->where('user_id', $userId);
                else $q->where('session_id', $sessionId);
            })
            ->get();

        return view('frontend.cart', compact('cartItems'));
    }

  public function removeItem($id)
{
    $cart = \App\Models\Cart::find($id);
    if ($cart) {
        $cart->delete();
        return response()->json(['status' => 'ok']);
    }

    return response()->json(['status' => 'error', 'message' => 'Item not found'], 404);
}

}
