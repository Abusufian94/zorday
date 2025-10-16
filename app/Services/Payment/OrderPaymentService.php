<?php

namespace App\Services\Payment;

use App\Repositories\OrderRepository;
use App\Models\Order;
use App\Models\Item;
use Razorpay\Api\Api;

class OrderPaymentService
{
    protected OrderRepository $orderRepo;
    protected ?Api $razorpayApi = null;

    public function __construct(OrderRepository $orderRepo)
    {
        $this->orderRepo = $orderRepo;
        $this->razorpayApi = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
    }

    // Calculate totals
    public function calculateTotal(array $itemsData): array
    {
        $subtotal = 0;
        $items = [];
        foreach ($itemsData as $data) {
            $item = Item::findOrFail($data['id']);
            $quantity = $data['quantity'] ?? 1;
            $total = $item->price * $quantity;
            $subtotal += $total;
            $items[] = [
                'id' => $item->id,
                'price' => $item->price,
                'quantity' => $quantity,
                'total' => $total
            ];
        }
        $tax = round($subtotal * 0.18, 2);
        $total = $subtotal + $tax;

        return compact('items','subtotal','tax','total');
    }

    // Process payment
    public function processPayment(Order $order, string $method): array
    {
        if ($method === 'cod') {
            $this->orderRepo->updateStatus($order, 'unpaid');
            return ['status' => 'unpaid', 'message' => 'Order placed with COD'];
        }

        if ($method === 'razorpay') {
            $razorpayOrder = $this->razorpayApi->order->create([
                'amount' => round($order->total * 100),
                'currency' => 'INR',
                'receipt' => 'order_'.$order->id,
                'payment_capture' => 1
            ]);

            // Assume payment success in sandbox
            $this->orderRepo->updateStatus($order, 'paid');
            $this->orderRepo->updatePaymentDetails($order, [
                'razorpay_order_id' => $razorpayOrder['id'],
                'razorpay_payment_id' => null
            ]);

            return [
                'status' => 'paid',
                'razorpay_order_id' => $razorpayOrder['id'],
                'message' => 'Online payment completed'
            ];
        }

        return ['status' => 'failed','message' => 'Invalid payment method'];
    }
}
