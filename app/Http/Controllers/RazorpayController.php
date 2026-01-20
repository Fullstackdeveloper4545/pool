<?php

namespace App\Http\Controllers;

use Razorpay\Api\Api;
use App\Models\PricingPlan;
use App\Models\Order;

class RazorpayController extends Controller
{
    public function createOrder(PricingPlan $plan)
    {
        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $order = $api->order->create([
            'amount' => $plan->price * 100,
            'currency' => 'INR',
            'receipt' => 'order_' . uniqid(),
        ]);

        Order::create([
            'user_id' => auth()->id(),
            'pricing_plan_id' => $plan->id,
            'razorpay_order_id' => $order['id'],
        ]);

        return response()->json([
            'order_id' => $order['id'],
            'amount' => $plan->price,
            'key' => config('services.razorpay.key'),
            'plan' => $plan
        ]);
    }
}
