<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $cart = session()->get('cart', []);

        // Every new add = new separate cart entry
        $cart[] = [
            'product_id' => $request->id,
            'name'       => $request->name,
            'price'      => $request->price,
            'booking'    => [
                'date' => null,
                'slot' => null,
            ]
        ];

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Package added to cart!');
    }


    public function index()
    {
        $cart = session()->get('cart', []);
        return view('frontend.pages.cart', compact('cart'));
    }


    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        unset($cart[$request->row]); // remove by row index

        session()->put('cart', array_values($cart)); // reindex array

        return redirect()->back()->with('success', 'Item removed!');
    }


    public function updateBooking(Request $request)
    {
        $cart = session()->get('cart', []);

        $row = $request->row; // cart row index

        if (isset($cart[$row])) {
            $cart[$row]['booking']['date'] = $request->date;
            $cart[$row]['booking']['slot'] = $request->slot;
        }

        session()->put('cart', $cart);

        return response()->json(['success' => true]);
    }

}
