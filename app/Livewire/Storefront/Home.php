<?php

namespace App\Livewire\Storefront;

use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $schema = '<script type="application/ld+json">' . json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Bakery',
            'name' => 'Trendy Cake Affairs',
            'image' => asset('images/logo.png'),
            'telephone' => '0806 413 9290',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '8 Majekodunmi St, off Allen Avenue, Allen',
                'addressLocality' => 'Ikeja',
                'addressRegion' => 'Lagos',
                'postalCode' => '100271',
                'addressCountry' => 'NG',
            ],
            'openingHoursSpecification' => [
                [
                    '@type' => 'OpeningHoursSpecification',
                    'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                    'opens' => '09:00',
                    'closes' => '18:00',
                ],
            ],
        ], JSON_UNESCAPED_SLASHES) . '</script>';

        return view('livewire.storefront.home')->layout('components.layouts.app', [
            'title' => 'Custom Cakes & Confectionery in Lagos',
            'description' => 'Order beautifully crafted birthday cakes, wedding cakes, cupcakes and confectionery in Ikeja, Lagos. Same-week delivery available.',
            'schema' => $schema,
        ]);
    }
}