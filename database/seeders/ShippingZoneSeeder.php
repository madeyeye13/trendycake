<?php

namespace Database\Seeders;

use App\Models\ShippingZone;
use Illuminate\Database\Seeder;

class ShippingZoneSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Lagos' => [
                'fallback' => 2000,
                'cities' => [
                    'Ikeja' => 1000, 'Lekki' => 2000, 'Victoria Island' => 1800, 'Ikoyi' => 1800,
                    'Surulere' => 1200, 'Yaba' => 1200, 'Ajah' => 2500, 'Apapa' => 1500,
                    'Festac' => 1800, 'Ikorodu' => 2500, 'Epe' => 3500, 'Badagry' => 4000,
                    'Alimosho' => 1500, 'Agege' => 1300, 'Ojo' => 2000, 'Mushin' => 1300,
                    'Oshodi' => 1400, 'Ketu' => 1600, 'Magodo' => 1500, 'Ojota' => 1400,
                ],
            ],
            'Ogun' => [
                'fallback' => 3500,
                'cities' => [
                    'Ota' => 2500, 'Abeokuta' => 3500, 'Sagamu' => 3000, 'Ijebu Ode' => 3800,
                    'Ifo' => 2800, 'Mowe' => 2500, 'Ijebu Igbo' => 4000,
                ],
            ],
            'Oyo' => [
                'fallback' => 4000,
                'cities' => ['Ibadan' => 3500, 'Ogbomosho' => 4200, 'Oyo Town' => 4000, 'Iseyin' => 4300],
            ],
            'Abuja (FCT)' => [
                'fallback' => 4000,
                'cities' => ['Abuja' => 3500, 'Gwagwalada' => 4200, 'Kubwa' => 3800, 'Lugbe' => 3800],
            ],
            'Rivers' => [
                'fallback' => 4500,
                'cities' => ['Port Harcourt' => 4000, 'Obio-Akpor' => 4200, 'Bonny' => 5500],
            ],
            'Kano' => [
                'fallback' => 5000,
                'cities' => ['Kano' => 4500, 'Fagge' => 4700, 'Nassarawa' => 4700],
            ],
            'Kaduna' => [
                'fallback' => 4500,
                'cities' => ['Kaduna' => 4000, 'Zaria' => 4300],
            ],
            'Enugu' => [
                'fallback' => 4000,
                'cities' => ['Enugu' => 3500, 'Nsukka' => 4000],
            ],
            'Delta' => [
                'fallback' => 4000,
                'cities' => ['Asaba' => 3500, 'Warri' => 3800, 'Sapele' => 4000],
            ],
            'Edo' => [
                'fallback' => 4000,
                'cities' => ['Benin City' => 3500, 'Auchi' => 4300],
            ],
            'Anambra' => [
                'fallback' => 4000,
                'cities' => ['Awka' => 3500, 'Onitsha' => 3800, 'Nnewi' => 3900],
            ],
            'Imo' => [
                'fallback' => 4000,
                'cities' => ['Owerri' => 3500, 'Orlu' => 4200],
            ],
            'Abia' => [
                'fallback' => 4000,
                'cities' => ['Umuahia' => 3500, 'Aba' => 3700],
            ],
            'Akwa Ibom' => [
                'fallback' => 4500,
                'cities' => ['Uyo' => 4000, 'Eket' => 4700],
            ],
            'Cross River' => [
                'fallback' => 4500,
                'cities' => ['Calabar' => 4000, 'Ikom' => 5000],
            ],
            'Bayelsa' => [
                'fallback' => 4700,
                'cities' => ['Yenagoa' => 4200],
            ],
            'Ekiti' => [
                'fallback' => 3800,
                'cities' => ['Ado Ekiti' => 3300],
            ],
            'Osun' => [
                'fallback' => 3800,
                'cities' => ['Osogbo' => 3300, 'Ile-Ife' => 3500, 'Ilesa' => 3600],
            ],
            'Ondo' => [
                'fallback' => 3800,
                'cities' => ['Akure' => 3300, 'Ondo Town' => 3600],
            ],
            'Kwara' => [
                'fallback' => 4000,
                'cities' => ['Ilorin' => 3500],
            ],
            'Niger' => [
                'fallback' => 4200,
                'cities' => ['Minna' => 3700, 'Bida' => 4300],
            ],
            'Kogi' => [
                'fallback' => 4000,
                'cities' => ['Lokoja' => 3500],
            ],
            'Benue' => [
                'fallback' => 4200,
                'cities' => ['Makurdi' => 3700],
            ],
            'Plateau' => [
                'fallback' => 4500,
                'cities' => ['Jos' => 4000],
            ],
            'Nasarawa' => [
                'fallback' => 4000,
                'cities' => ['Lafia' => 3500],
            ],
            'Taraba' => [
                'fallback' => 5000,
                'cities' => ['Jalingo' => 4500],
            ],
            'Adamawa' => [
                'fallback' => 5000,
                'cities' => ['Yola' => 4500],
            ],
            'Bauchi' => [
                'fallback' => 4700,
                'cities' => ['Bauchi' => 4200],
            ],
            'Gombe' => [
                'fallback' => 4700,
                'cities' => ['Gombe' => 4200],
            ],
            'Borno' => [
                'fallback' => 5500,
                'cities' => ['Maiduguri' => 5000],
            ],
            'Yobe' => [
                'fallback' => 5500,
                'cities' => ['Damaturu' => 5000],
            ],
            'Jigawa' => [
                'fallback' => 5000,
                'cities' => ['Dutse' => 4500],
            ],
            'Katsina' => [
                'fallback' => 5000,
                'cities' => ['Katsina' => 4500],
            ],
            'Sokoto' => [
                'fallback' => 5500,
                'cities' => ['Sokoto' => 5000],
            ],
            'Zamfara' => [
                'fallback' => 5000,
                'cities' => ['Gusau' => 4500],
            ],
            'Kebbi' => [
                'fallback' => 5000,
                'cities' => ['Birnin Kebbi' => 4500],
            ],
            'Ebonyi' => [
                'fallback' => 4000,
                'cities' => ['Abakaliki' => 3500],
            ],
        ];

        foreach ($data as $state => $config) {
            // State-wide fallback row (city = null) — catches any unlisted city in this state
            ShippingZone::updateOrCreate(
                ['state' => $state, 'city' => null],
                ['base_fee' => $config['fallback'], 'is_active' => true]
            );

            foreach ($config['cities'] as $city => $fee) {
                ShippingZone::updateOrCreate(
                    ['state' => $state, 'city' => $city],
                    ['base_fee' => $fee, 'is_active' => true]
                );
            }
        }
    }
}