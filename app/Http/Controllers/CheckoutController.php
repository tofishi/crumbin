<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;

class CheckoutController extends Controller
{
    /**
     * Show checkout page
     */
    public function index()
    {
        $user = Auth::user();

        // Fetch user's addresses
        $addresses = Address::where('user_id', $user->id)->get();

        // Get default address
        $defaultAddress = $addresses->where('is_default', 1)->first() ?? $addresses->first();

        // Get cart items
        $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

        // Calculate totals
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = 0; // free or flat shipping
        $total = $subtotal + $shipping;

        return view('frontend.checkout', compact('addresses', 'defaultAddress', 'cartItems', 'subtotal', 'shipping', 'total'));
    }

    /**
     * Select Address (AJAX)
     */
    public function selectAddress(Request $request)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
        ]);

        $user = Auth::user();

        // Make selected address default
        Address::where('user_id', $user->id)->update(['is_default' => false]);
        Address::where('id', $request->address_id)->where('user_id', $user->id)->update(['is_default' => true]);

        return response()->json(['success' => true, 'message' => 'Address selected successfully.']);
    }

    /**
     * Place Order (Cash on Delivery)
     */
   public function placeOrder(Request $request)
{
    $request->validate([
        'address_id' => 'required|exists:addresses,id',
        'payment_method' => 'required|in:cod',
    ]);

    $user = Auth::user();

    $address = Address::where('id', $request->address_id)
        ->where('user_id', $user->id)
        ->firstOrFail();

    $cartItems = Cart::with('product')->where('user_id', $user->id)->get();

    if ($cartItems->isEmpty()) {
        return response()->json(['success' => false, 'message' => 'Your cart is empty.'], 400);
    }

    DB::beginTransaction();

    try {
        $subtotal = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping = 0;
        $total = $subtotal + $shipping;

        // ✅ Safe fallback values to avoid null error
        $userName  = $user->name ?? ($address->type ?? 'Customer');
        $userEmail = $user->email ?? 'noemail@domain.com';
        $userPhone = $address->phone ?? '0000000000';

        // 🧾 Create Order using your schema
        $order = Order::create([
            'user_id'           => $user->id,
            'session_id'        => session()->getId(),
            'name'              => $userName,
            'email'             => $userEmail,
            'phone'             => $userPhone,
            'address_id'        => $address->id,
            'billing_address'   => $address->address_line,
            'shipping_address'  => $address->address_line,
            'city'              => $address->city ?? 'N/A',
            'state'             => $address->state ?? 'N/A',
            'zip_code'          => $address->postal_code ?? '000000',
            'total'             => $total,
            'payment_method'    => 'cod',
            'payment_status'    => 'pending',
            'status'            => 'placed',
        ]);

        // 🛍️ Create Order Items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $item->product_id,
                'quantity'   => $item->quantity,
                'price'      => $item->product->price,
                'total'      => $item->product->price * $item->quantity,
            ]);
        }

        // 🧹 Clear cart
        Cart::where('user_id', $user->id)->delete();

        DB::commit();

        return response()->json([
            'success'  => true,
            'message'  => 'Your order has been placed successfully!',
            'redirect' => route('orders.index'),
        ]);
    } catch (\Throwable $e) {
        DB::rollBack();

        return response()->json([
            'success' => false,
            'message' => 'Something went wrong. Please try again later.',
            'error'   => $e->getMessage(),
        ], 500);
    }
}

}
