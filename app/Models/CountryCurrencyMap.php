<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryCurrencyMap extends Model
{
    protected $table = 'country_currency_map';

    protected $fillable = ['country_code', 'currency_id'];

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }
}