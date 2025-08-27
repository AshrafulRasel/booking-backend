<?php

namespace App\Services;

class PaymentService
{
    protected $apiKey;
    
    public function __construct(string $apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function processPayment($amount)
    {
        return "Payment of $amount BDT has been processed. The API key used here:  $this->apiKey ";
    }
}
