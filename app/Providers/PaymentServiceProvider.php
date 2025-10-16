<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Payment\OrderPaymentService;
use App\Repositories\OrderRepository;

class PaymentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(OrderPaymentService::class, function ($app) {
            return new OrderPaymentService($app->make(OrderRepository::class));
        });
    }

    public function boot(): void
    {
        //
    }
}
