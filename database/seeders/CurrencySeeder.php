<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['code' => 'NGN', 'symbol' => '₦', 'name' => 'Nigerian Naira', 'exchange_rate' => 1, 'is_default' => true, 'sort_order' => 1],
            ['code' => 'USD', 'symbol' => '$', 'name' => 'US Dollar', 'exchange_rate' => 0.00062, 'sort_order' => 2],
            ['code' => 'GBP', 'symbol' => '£', 'name' => 'British Pound', 'exchange_rate' => 0.00049, 'sort_order' => 3],
            ['code' => 'CAD', 'symbol' => 'CA$', 'name' => 'Canadian Dollar', 'exchange_rate' => 0.00086, 'sort_order' => 4],
            ['code' => 'GHS', 'symbol' => 'GH₵', 'name' => 'Ghanaian Cedi', 'exchange_rate' => 0.0095, 'sort_order' => 5],
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(['code' => $currency['code']], $currency);
        }
    }
}