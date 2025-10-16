<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\OrderRepository;
use Razorpay\Api\Api;
use App\Http\Requests\PaymentRequest;
use Exception;

class PaymentController extends Controller
{
    protected OrderRepository $orderRepo;

    public function __construct(OrderRepository $orderRepo)
    {
        $this->orderRepo = $orderRepo;
    }

    /**
     * Handle payment creation for COD or Razorpay
     */
    public function pay(PaymentRequest $request)
    {
        $order = $this->orderRepo->find($request->order_id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // COD Payment
        if ($request->payment_method === 'cod') {
            $this->orderRepo->update($order, [
                'payment_method' => 'cod',
                'status' => 'unpaid', // COD orders remain unpaid until delivery
            ]);

            return response()->json([
                'data' => $order->fresh(),
                'message' => 'Order placed with Cash on Delivery.',
            ]);
        }

        // Razorpay Payment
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
                    'status' => 'pending',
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

    /**
     * Handle Razorpay callback for payment verification
     */
    public function razorpayCallback(Request $request)
    {
        $order = $this->orderRepo->find($request->order_id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if (!$request->razorpay_payment_id || !$request->razorpay_order_id || !$request->razorpay_signature) {
            return response()->json(['message' => 'Invalid payment data'], 400);
        }

        $api = new Api(config('services.razorpay.key'), config('services.razorpay.secret'));

        $attributes = [
            'razorpay_order_id' => $request->razorpay_order_id,
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature' => $request->razorpay_signature,
        ];

        try {
            $api->utility->verifyPaymentSignature($attributes);

            // Payment successful
            $this->orderRepo->update($order, [
                'status' => 'paid',
                'payment_id' => $request->razorpay_payment_id,
                'payment_method' => 'razorpay',
            ]);

            return response()->json([
                'message' => 'Payment successful',
                'data' => $order->fresh(),
            ]);

        } catch (\Razorpay\Api\Errors\SignatureVerificationError $e) {
            // Payment failed
            $this->orderRepo->update($order, [
                'status' => 'failed',
            ]);

            return response()->json([
                'message' => 'Payment verification failed: ' . $e->getMessage(),
            ], 400);
        }
    }

        public function cancel(Request $request)
        {
            $order = $this->orderRepo->find($request->order_id);

            if (!$order) {
                return response()->json(['message' => 'Order not found'], 404);
            }

            $this->orderRepo->update($order, [
                'status' => $request->status
            ]);

            return response()->json(['message' => 'Order marked as '.$request->status.' due to payment cancellation.']);
        }
}
