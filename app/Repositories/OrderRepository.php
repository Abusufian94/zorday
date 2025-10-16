<?php

namespace App\Repositories;

use App\Models\Order;

class OrderRepository
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function attachItems(Order $order, array $itemsData): void
    {
        foreach ($itemsData as $item) {
            $order->items()->attach($item['id'], [
                'quantity' => $item['quantity'] ?? 1,
                'price' => $item['price'],
                'total' => ($item['price'] * ($item['quantity'] ?? 1))
            ]);
        }
    }

    public function updateStatus(Order $order, string $status): void
    {
        $order->update(['status' => $status]);
    }

    // public function updatePaymentDetails(Order $order, array $details): void
    // {
    //     $order->update([
    //         'payment_details' => $details,
    //         'razorpay_payment_id' => $details['razorpay_payment_id'] ?? null
    //     ]);
    // }

    public function find(int $id)
    {
        return Order::find($id);
    }


    public function findByRazorpayOrderId(string $razorpayOrderId)
    {
        return Order::where('razorpay_order_id', $razorpayOrderId)->first();
    }

    public function update(Order $order, array $data)
    {
        $order->update($data);
        return $order;
    }

}
