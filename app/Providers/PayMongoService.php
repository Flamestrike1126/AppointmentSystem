<?php

namespace App\Providers;

use PayMongo\PayMongoClient;  // Correct namespace for PayMongo SDK

class PayMongoService
{
    protected $paymongo;

    public function __construct()
    {
        // Initialize the PayMongo client with the API keys
        $this->paymongo = new PayMongoClient(
            env('PAYMONGO_SECRET_KEY')
        );
    }

    // Example method to create a payment intent
    public function createPaymentIntent($amount, $currency = 'PHP')
    {
        return $this->paymongo->paymentIntents->create([
            'amount' => $amount,
            'currency' => $currency,
        ]);
    }
}
