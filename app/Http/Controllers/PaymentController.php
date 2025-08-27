<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function pay()
    {
        $message = $this->paymentService->processPayment(500);
        return response()->json(['message' => $message]);
    }
}
