@props(['product'])

@php
    $style = app(\App\Settings\GeneralSettings::class)->product_card_style;
@endphp

@if($style === 'flat')
    <x-storefront.product-card-flat :product="$product" />
@else
    <x-storefront.product-card :product="$product" />
@endif