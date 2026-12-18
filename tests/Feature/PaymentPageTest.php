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
        $response->assertSeeInOrder(['Payment For Fresh Application', 'Certificate of Occupancy (C of O)']);
        $response->assertSee('9652097089');
        $response->assertSee('LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA');
        $response->assertSee('PAYSTACK_PUBLIC_KEY');
        $response->assertSee('remita-site-header');
        $response->assertSee('remita-site-footer');
        $response->assertSee('Pay a biller');
        $response->assertSee('FEDERAL CAPITAL TERRITORY ADMIN');
        $response->assertSee('PAYMENT SUMMARY');
        $response->assertSee('assets/remita/css/onepage-bundle.min.css');
        $response->assertSee('assets/remita/css/remita-site-chrome.css');
    }
}
