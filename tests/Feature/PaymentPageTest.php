<?php

namespace Tests\Feature;

use Tests\TestCase;

class PaymentPageTest extends TestCase
{
    public function test_payment_page_is_displayed(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Payment for fresh application');
        $response->assertSee('9652097089');
        $response->assertSee('LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA');
        $response->assertSee('PAYSTACK_PUBLIC_KEY');
    }
}
