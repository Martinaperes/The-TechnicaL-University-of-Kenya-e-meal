<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;

class CartController extends Controller
{
    // Show cart
    public function index(Request $request)
    {
        // get cart from session or empty array
        $cart = session()->get('cart', []);

        // pass as $cartItems to avoid "$item" confusion in Blade
        return view('cart.index', ['cartItems' => $cart]);
    }

    // Add an item to cart
    public function add(Request $request, $id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'id'       => $menuItem->id,
                'name'     => $menuItem->name,
                'price'    => $menuItem->price,
                'quantity' => 1,
                'image'    => $menuItem->image, // store relative path (e.g. meals/ugali.jpg)
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', "{$menuItem->name} added to cart!");
    }

    // Remove an item completely from cart
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session(['cart' => $cart]);
        }

        return back()->with('success', 'Item removed from cart!');
    }

    // Clear the whole cart
    public function clear(Request $request)
    {
        session()->forget('cart');
        return back()->with('success', 'Cart cleared!');
    }
}
