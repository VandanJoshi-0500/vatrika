<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    // FULL PAYMENT
    public function payFull()
    {
        $cart = session('cart', []);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'];
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $order = $api->order->create([
            'receipt' => 'order_full_' . time(),
            'amount'  => $total * 100,
            'currency'=> 'INR',
        ]);

        return response()->json([
            'order_id' => $order->id,
            'amount'   => $total * 100,
            'key'      => env('RAZORPAY_KEY'),
            'description' => "Full Payment for Booking",
        ]);
    }

    // PARTIAL PAYMENT
    public function payPartial()
    {
        $cart = session('cart', []);

        $partialTotal = 0;
        $partialLimit = date('Y-m-d', strtotime('+3 days'));

        foreach ($cart as $item) {

            $price = $item['price'];
            $date  = $item['booking']['date'] ?? null;

            $partialAmount = $item['product_id'] == 1 ? 3000 : 5000;

            if (!$date || $date <= $partialLimit) {
                $partialTotal += $price;
            } else {
                $partialTotal += $partialAmount;
            }
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $order = $api->order->create([
            'receipt' => 'order_partial_' . time(),
            'amount'  => $partialTotal * 100,
            'currency'=> 'INR',
        ]);

        return response()->json([
            'order_id' => $order->id,
            'amount'   => $partialTotal * 100,
            'key'      => env('RAZORPAY_KEY'),
            'description' => "Partial Payment for Booking",
        ]);
    }


    // PAYMENT SUCCESS
    public function success(Request $request)
    {
        // Store payment info in database here later if needed

        return redirect()->route('cart.index')->with('success', 'Payment successful!');
    }
}
