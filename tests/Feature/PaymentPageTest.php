<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
    }

    public function test_payment_page_is_displayed(): void
    {
        $this->fakeRemitaApi();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Payment for fresh application');
        $response->assertSee('FCT DEPARTMENT OF LAND ADMINISTRATION');
        $response->assertSee('"label":"ABUJA BROADCASTING CORPORATION ( ASO RADIO \u0026 TELEVISION )"', false);
        $response->assertDontSee('737-0090-120204-01 - CERTIFIED TRUE COPY');
        $response->assertDontSee('737-0090-120204-05 - FRESH APPLICATION.');
        $response->assertSee('9652097089');
        $response->assertSee('LEGITOWNERCON/DEPARTMENT OF LAND ADMINISTRATION REMITA');
        $response->assertSee('PAYSTACK_PUBLIC_KEY');
        $response->assertSee('remita-site-header');
        $response->assertSee('remita-site-footer');
        $response->assertSee('Pay a biller');
        $response->assertSee('FEDERAL CAPITAL TERRITORY ADMIN');
        $response->assertDontSee('Additional Notes');
        $response->assertDontSee('name="notes"', false);
        $response->assertSee('challenges.cloudflare.com/turnstile/v0/api.js', false);
        $response->assertSee('id="turnstileWidget" class="cf-turnstile rm-turnstile rm-turnstile-test"', false);
        $response->assertSee('data-sitekey="1x00000000000000000000AA"', false);
        $response->assertSee('data-callback="onTurnstileSuccess"', false);
        $response->assertDontSee('PAYMENT SUMMARY');
        $response->assertDontSee('Recent Transactions');
        $response->assertDontSee('id="summaryPanel"', false);
        $response->assertDontSee('id="historySection"', false);
        $response->assertSee('assets/remita/css/onepage-bundle.min.css');
        $response->assertSee('assets/remita/css/remita-site-chrome.css');
        $response->assertSee('id="whoDoYouWantToPay" value="" placeholder="Who do you want to pay"', false);
        $response->assertSee('role="combobox"', false);
        $response->assertSee('id="billerDropdown" class="rm-autocomplete-container"', false);
        $response->assertSee('id="billerList" role="listbox"', false);
        $response->assertDontSee('list="billerOptions"', false);
        $response->assertDontSee('id="billerOptions"', false);
        $response->assertSee('id="purpose" data-errlabel="Name of service/purpose" required disabled', false);
        $response->assertSee('id="paymentStep" style="display: none;"', false);
        $response->assertSee('__BILLER_ID__');
    }

    public function test_purpose_options_are_fetched_for_the_selected_biller(): void
    {
        $this->fakeRemitaApi();

        $response = $this->getJson('/remita/billers/7303863836/services');

        $response->assertOk();
        $response->assertJsonCount(1, 'services');
        $response->assertJsonPath('services.0.id', '9001');
        $response->assertJsonPath('services.0.name', 'ADVERT RATES');
        $response->assertJsonPath('services.0.amount', 5000);
    }

    public function test_payment_page_uses_fallback_when_remita_api_is_unavailable(): void
    {
        Http::fake([
            '*' => Http::response('unavailable', 500),
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('FCT DEPARTMENT OF LAND ADMINISTRATION');
        $response->assertDontSee('737-0090-120204-05 - FRESH APPLICATION.');

        $services = $this->getJson('/remita/billers/7303863820/services');

        $services->assertOk();
        $services->assertJsonPath('services.0.name', '737-0090-120204-05 - FRESH APPLICATION.');
    }

    private function fakeRemitaApi(): void
    {
        $billers = [
            ['id' => '7303863836', 'label' => 'ABUJA BROADCASTING CORPORATION ( ASO RADIO & TELEVISION )'],
            ['id' => '7303863820', 'label' => 'FCT DEPARTMENT OF LAND ADMINISTRATION'],
        ];

        $landServices = [
            ['id' => '7307660326', 'name' => '737-0090-120204-01 - CERTIFIED TRUE COPY', 'amt' => 0, 'acceptBuyOnCredit' => 'N'],
            ['id' => '8213458878', 'name' => '737-0090-120204-05 - FRESH APPLICATION.', 'amt' => 0, 'acceptBuyOnCredit' => 'N'],
        ];

        $broadcastingServices = [
            ['id' => '9001', 'name' => 'ADVERT RATES', 'amt' => 5000, 'acceptBuyOnCredit' => 'N'],
            ['id' => '9002', 'name' => 'BUY ON CREDIT', 'amt' => 0, 'acceptBuyOnCredit' => 'Y'],
        ];

        Http::fake([
            'https://login.remita.net/remita/onepage/cloud/FCTA/subColl.json' => Http::response($this->encodedResponse($billers), 200),
            'https://login.remita.net/remita/onepage/cloud/7303863820/bills.json' => Http::response($this->encodedResponse($landServices), 200),
            'https://login.remita.net/remita/onepage/cloud/7303863836/bills.json' => Http::response($this->encodedResponse($broadcastingServices), 200),
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     */
    private function encodedResponse(array $data): string
    {
        return base64_encode(json_encode([
            'responseCode' => '00',
            'responseData' => $data,
        ], JSON_THROW_ON_ERROR));
    }
}
