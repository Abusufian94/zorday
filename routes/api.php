<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\PaymentController;


Route::prefix('v1')->group(function () {


        Route::post('/register', [AuthController::class,'register']);
        Route::post('/login', [AuthController::class,'login']);
        
         Route::get('/items',function(){
           
            return response()->json([
                'status' => 'success',
                'data' => []
            ]);
         });
         

         //Payment Controller
    // Protected routes (requires Sanctum authentication)
    Route::middleware(['auth:sanctum'])->group(function () {
        Route::post('/logout', [AuthController::class,'logout']);
        
       
        Route::post('/checkout', [CheckoutController::class, 'checkout']);

        //Payment API
        Route::post('/payment', [PaymentController::class, 'pay']);
        Route::post('/payment/callback', [PaymentController::class, 'razorpayCallback']);
        Route::post('/payment/cancel', [PaymentController::class, 'cancel']);


    });

});