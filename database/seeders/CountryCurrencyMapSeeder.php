<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\CountryCurrencyMap;
use Illuminate\Database\Seeder;

class CountryCurrencyMapSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'NG' => 'NGN',
            'US' => 'USD',
            'GB' => 'GBP',
            'CA' => 'CAD',
            'GH' => 'GHS',
        ];

        foreach ($map as $countryCode => $currencyCode) {
            $currency = Currency::where('code', $currencyCode)->first();

            if (! $currency) {
                continue;
            }

            CountryCurrencyMap::updateOrCreate(
                ['country_code' => $countryCode],
                ['currency_id' => $currency->id]
            );
        }
    }
}