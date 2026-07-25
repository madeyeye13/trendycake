<?php

namespace App\Jobs;

use App\Models\Currency;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncExchangeRatesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60; // seconds between retries

    public function handle(): void
    {
        $base = Currency::default(); // NGN

        $apiKey = config('services.exchangerate_api.key');
        $baseUrl = config('services.exchangerate_api.base_url');

        if (! $apiKey) {
            Log::warning('SyncExchangeRatesJob skipped: no API key configured.');
            return;
        }

        $response = Http::timeout(15)->get("{$baseUrl}/{$apiKey}/latest/{$base->code}");

        if (! $response->successful() || $response->json('result') !== 'success') {
            Log::error('SyncExchangeRatesJob failed to fetch rates.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return;
        }

        $rates = $response->json('conversion_rates', []);

        Currency::query()
            ->where('is_default', false)
            ->get()
            ->each(function (Currency $currency) use ($rates) {
                if (! isset($rates[$currency->code])) {
                    Log::warning("SyncExchangeRatesJob: no rate returned for {$currency->code}, keeping existing rate.");
                    return;
                }

                $currency->update([
                    'exchange_rate' => $rates[$currency->code],
                ]);
            });

        Log::info('SyncExchangeRatesJob completed successfully.');
    }
}