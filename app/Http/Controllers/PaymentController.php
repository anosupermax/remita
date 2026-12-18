<?php

namespace App\Http\Controllers;

use App\Services\RemitaBillerApi;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function index(RemitaBillerApi $remita): View
    {
        return view('payment', [
            'paystackPublicKey' => config('services.paystack.public_key'),
            'turnstileSiteKey' => config('services.turnstile.site_key'),
            'turnstileTestMode' => config('services.turnstile.test_mode'),
            'billers' => $remita->billers(),
        ]);
    }

    public function services(string $billerId, RemitaBillerApi $remita): JsonResponse
    {
        return response()->json([
            'services' => $remita->services($billerId),
        ]);
    }
}
