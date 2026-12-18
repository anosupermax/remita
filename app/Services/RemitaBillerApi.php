<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class RemitaBillerApi
{
    private const DEFAULT_API_BASE = 'https://login.remita.net/remita/onepage/cloud/';

    private const DEFAULT_BILLER_CODE = 'FCTA';

    private const DEFAULT_BILLER_ID = '7303863820';

    private const DEFAULT_SERVICE_ID = '8213458878';

    /**
     * @return array<int, array{id: string, label: string}>
     */
    public function billers(): array
    {
        $cacheKey = 'remita.billers.'.$this->billerCode();
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && $cached !== []) {
            return $cached;
        }

        $rows = $this->fetch($this->billerCode().'/subColl.json');

        if ($rows === null) {
            return $this->fallbackBillers();
        }

        $billers = $this->mapBillers($rows);

        if ($billers === []) {
            return $this->fallbackBillers();
        }

        Cache::put($cacheKey, $billers, now()->addMinutes($this->cacheMinutes()));

        return $billers;
    }

    /**
     * @return array<int, array{id: string, name: string, amount: float}>
     */
    public function services(string $billerId): array
    {
        if (preg_match('/^[A-Za-z0-9_-]+$/', $billerId) !== 1) {
            return [];
        }

        $cacheKey = 'remita.services.'.$billerId;

        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);

            if (is_array($cached)) {
                return $cached;
            }
        }

        $rows = $this->fetch($billerId.'/bills.json');

        if ($rows === null) {
            return $billerId === self::DEFAULT_BILLER_ID ? $this->fallbackServices() : [];
        }

        $services = $this->mapServices($rows);
        Cache::put($cacheKey, $services, now()->addMinutes($this->cacheMinutes()));

        return $services;
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    private function fetch(string $endpoint): ?array
    {
        $base = rtrim((string) config('services.remita.api_base', self::DEFAULT_API_BASE), '/').'/';

        try {
            $response = Http::timeout(6)
                ->accept('*/*')
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->get($base.ltrim($endpoint, '/'));
        } catch (Throwable) {
            return null;
        }

        if (! $response->successful()) {
            return null;
        }

        $decoded = base64_decode(trim($response->body()), true);

        if ($decoded === false) {
            return null;
        }

        $payload = json_decode($decoded, true);

        if (! is_array($payload) || (string) ($payload['responseCode'] ?? '') !== '00' || ! is_array($payload['responseData'] ?? null)) {
            return null;
        }

        return $payload['responseData'];
    }

    /**
     * @param  array<int, mixed>  $rows
     * @return array<int, array{id: string, label: string}>
     */
    private function mapBillers(array $rows): array
    {
        $billers = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $id = trim((string) ($row['id'] ?? ''));
            $label = trim((string) ($row['label'] ?? ''));

            if ($id === '' || $label === '') {
                continue;
            }

            $billers[] = [
                'id' => $id,
                'label' => $label,
            ];
        }

        return $billers;
    }

    /**
     * @param  array<int, mixed>  $rows
     * @return array<int, array{id: string, name: string, amount: float}>
     */
    private function mapServices(array $rows): array
    {
        $services = [];

        foreach ($rows as $row) {
            if (! is_array($row) || ($row['acceptBuyOnCredit'] ?? 'N') === 'Y') {
                continue;
            }

            $id = trim((string) ($row['id'] ?? $row['value'] ?? ''));
            $name = trim((string) ($row['name'] ?? $row['disp'] ?? ''));

            if ($id === '' || $name === '') {
                continue;
            }

            $services[] = [
                'id' => $id,
                'name' => $name,
                'amount' => (float) ($row['amt'] ?? 0),
            ];
        }

        return $services;
    }

    /**
     * @return array<int, array{id: string, label: string}>
     */
    private function fallbackBillers(): array
    {
        return [
            [
                'id' => self::DEFAULT_BILLER_ID,
                'label' => 'FCT DEPARTMENT OF LAND ADMINISTRATION',
            ],
        ];
    }

    /**
     * @return array<int, array{id: string, name: string, amount: float}>
     */
    private function fallbackServices(): array
    {
        return [
            [
                'id' => self::DEFAULT_SERVICE_ID,
                'name' => '737-0090-120204-05 - FRESH APPLICATION.',
                'amount' => 0.0,
            ],
        ];
    }

    private function billerCode(): string
    {
        $code = trim((string) config('services.remita.biller_code', self::DEFAULT_BILLER_CODE));

        return $code !== '' ? $code : self::DEFAULT_BILLER_CODE;
    }

    private function cacheMinutes(): int
    {
        return max(1, (int) config('services.remita.cache_minutes', 30));
    }
}
