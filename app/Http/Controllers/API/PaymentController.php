<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\OrderRepository;
use Razorpay\Api\Api;
use App\Http\Requests\CheckoutRequest;
use Exception;
use App\Http\Requests\PaymentRequest;

class PaymentController extends Controller
{
    protected OrderRepository $orderRepo;

    public function __construct(OrderRepository $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    /**
     * Handle payment API for COD or Razorpay
     */
    public function pay(PaymentRequest $request)
    {
       
        $order = $this->orderRepo->find($request->order_id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($request->payment_method === 'cod') {
            // COD payment (no online transaction)
            $this->orderRepo->update($order, [
                'payment_method' => 'cod',
                'status' => 'unpaid',
            ]);

            return response()->json([
                'data' => $order->fresh(),
                'message' => 'Order placed with Cash on Delivery.',
            ]);
        }

        if ($request->payment_method === 'razorpay') {
            try {
                $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

                // Create Razorpay order
                $razorOrder = $api->order->create([
                    'receipt' => 'order_' . $order->id,
                    'amount' => $order->total * 100, // amount in paisa
                    'currency' => 'INR'
                ]);

                // Save Razorpay order ID
                $this->orderRepo->update($order, [
                    'payment_method' => 'razorpay',
                    'razorpay_order_id' => $razorOrder['id'],
                    'status' => 'paid',
                ]);

                return response()->json([
                    'data' => [
                        'razorpay_order_id' => $razorOrder['id'],
                        'amount' => $order->total,
                        'currency' => 'INR',
                        'order_id' => $order->id,
                        'key' => config('services.razorpay.key'),
                    ],
                    'message' => 'Razorpay order created successfully.',
                ]);

            } catch (Exception $e) {
                return response()->json([
                    'message' => 'Razorpay Error: ' . $e->getMessage(),
                ], 500);
            }
        }

        return response()->json(['message' => 'Invalid payment method'], 400);
    }

    
    
}
