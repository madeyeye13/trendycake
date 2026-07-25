<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        HeroSlide::updateOrCreate(
            ['sort_order' => 1],
            [
                'title' => 'Cakes made to celebrate your moments',
                'highlight_text' => 'your',
                'subtitle' => 'Custom Cakes & Confectionery',
                'description' => 'From birthday cakes to wedding centerpieces, every order is baked fresh and finished by hand in Ikeja, Lagos — designed around your taste, your theme, your occasion.',
                'image_path' => 'images/logo.png',
                'layout_type' => 'standard',
                'text_color' => 'dark',
                'primary_cta_label' => 'Shop Cakes',
                'primary_cta_url' => '/shop',
                'primary_cta_new_tab' => false,
                'secondary_cta_label' => 'Design a Custom Cake',
                'secondary_cta_url' => '/custom-cakes',
                'secondary_cta_new_tab' => false,
                'is_active' => true,
            ]
        );

        HeroSlide::updateOrCreate(
            ['sort_order' => 2],
            [
                'title' => 'Lagos\' Trusted Custom Cake Bakery',
                'subtitle' => 'Serving Ikeja, Allen Avenue & Beyond',
                'description' => 'Handcrafted birthday, wedding and celebration cakes delivered fresh across Lagos. Visit our Ikeja studio or order online for same-week delivery.',
                'image_path' => null, // admin uploads via panel — placeholder until then
                'layout_type' => 'overlay',
                'overlay_opacity' => 55,
                'text_color' => 'light',
                'primary_cta_label' => 'Order Now',
                'primary_cta_url' => '/shop',
                'primary_cta_new_tab' => false,
                'secondary_cta_label' => null,
                'secondary_cta_url' => null,
                'secondary_cta_new_tab' => false,
                'is_active' => true,
            ]
        );

        HeroSlide::updateOrCreate(
            ['sort_order' => 3],
            [
                'title' => 'Learn to Bake & Decorate Like a Pro',
                'subtitle' => 'Trendy Cake Affairs Academy',
                'description' => 'Turn your passion for baking into a skill. Join our cake decorating course and learn the techniques behind every Trendy Cake Affairs creation.',
                'image_path' => null, // admin uploads via panel — placeholder until then
                'layout_type' => 'overlay',
                'overlay_opacity' => 60,
                'text_color' => 'light',
                'primary_cta_label' => 'Enroll Now',
                'primary_cta_url' => '#', // replace with real Selar checkout URL once client provides it
                'primary_cta_new_tab' => true,
                'secondary_cta_label' => null,
                'secondary_cta_url' => null,
                'secondary_cta_new_tab' => false,
                'is_active' => true,
            ]
        );
    }
}