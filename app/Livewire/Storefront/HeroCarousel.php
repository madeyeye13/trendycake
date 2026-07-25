<?php

namespace App\Livewire\Storefront;

use App\Models\HeroSlide;
use Livewire\Component;

class HeroCarousel extends Component
{
    public function render()
    {
        return view('livewire.storefront.hero-carousel', [
            'slides' => HeroSlide::active()->ordered()->get(),
        ]);
    }
}