<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Services\Payment\OrderPaymentService;
use Illuminate\Http\Request;
use App\Repositories\OrderRepository;


class CheckoutController extends Controller
{
    protected OrderPaymentService $paymentService;

    public function __construct(OrderPaymentService $paymentService, OrderRepository $orderRepo)
    {
        $this->paymentService = $paymentService;
        $this->orderRepo = $orderRepo;
    }

    public function checkout(CheckoutRequest $request)
    {
        
        $userId = $request->user()->id;
        $data = $request->validated();

       // return $data;

        $totals = $this->paymentService->calculateTotal($data['items']);
        
        $order = $this->orderRepo->create([
            'user_id' => $userId,
            'subtotal' => $totals['subtotal'],
            'tax' => $totals['tax'],
            'total' => $totals['total'],
            'status' => 'pending',
            'payment_method' => null
        ]);

        $this->orderRepo->attachItems($order, $totals['items']);

        return (new OrderResource($order))->additional([
            'message' => 'Order created. Proceed to payment.',
            'total' => $totals['total'],
            'tax' => $totals['tax'],
        ]);
    }

}
