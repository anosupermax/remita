<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('payment', [
            'paystackPublicKey' => config('services.paystack.public_key'),
        ]);
    }
}
