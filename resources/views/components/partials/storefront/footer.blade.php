@php
    $general = app(\App\Settings\GeneralSettings::class);
    $today = strtolower(now()->format('l'));
@endphp

<footer class="bg-[var(--color-brand-emerald)] text-white mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-10">

        {{-- Brand --}}
        <div>
            <img
                src="{{ $general->logo_path ? asset($general->logo_path) : asset('images/logo.png') }}"
                alt="{{ $general->site_name }}"
                class="h-10 w-auto mb-4"
            >
            <p class="text-sm text-white/80">{{ $general->tagline }}</p>

            <div class="flex items-center gap-3 mt-4">
                @if($general->instagram_url)
                    <a href="{{ $general->instagram_url }}" target="_blank" rel="noopener" aria-label="Instagram" class="text-white/80 hover:text-white transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073z"/></svg>
                    </a>
                @endif
                @if($general->facebook_url)
                    <a href="{{ $general->facebook_url }}" target="_blank" rel="noopener" aria-label="Facebook" class="text-white/80 hover:text-white transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.988h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.989C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
                @endif
                @if($general->tiktok_url)
                    <a href="{{ $general->tiktok_url }}" target="_blank" rel="noopener" aria-label="TikTok" class="text-white/80 hover:text-white transition">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12.75.02c1.2-.02 2.4-.01 3.59-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.58.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                    </a>
                @endif
            </div>
        </div>

        {{-- Quick links --}}
        <div>
            <h3 class="font-semibold mb-4">Quick Links</h3>
            <ul class="space-y-2 text-sm text-white/80">
                <li><a href="{{ url('/') }}" class="hover:text-white transition">Home</a></li>
                <li><a href="{{ url('/shop') }}" class="hover:text-white transition">Shop</a></li>
                <li><a href="{{ url('/custom-cakes') }}" class="hover:text-white transition">Custom Cakes</a></li>
                <li><a href="{{ url('/about') }}" class="hover:text-white transition">About Us</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:text-white transition">Contact</a></li>
            </ul>
        </div>

        {{-- Contact --}}
        <div>
            <h3 class="font-semibold mb-4">Visit Us</h3>
            <p class="text-sm text-white/80 leading-relaxed">{{ $general->office_address }}</p>
            <p class="text-sm text-white/80 mt-2">
                <a href="tel:{{ $general->phone }}" class="hover:text-white transition">{{ $general->phone }}</a>
            </p>
            <p class="text-sm text-white/80">
                <a href="mailto:{{ $general->email }}" class="hover:text-white transition">{{ $general->email }}</a>
            </p>
        </div>

        {{-- Business hours --}}
        <div>
            <h3 class="font-semibold mb-4">Opening Hours</h3>
            <ul class="space-y-1.5 text-sm text-white/80">
                @foreach($general->business_hours as $day => $hours)
                    <li class="flex justify-between gap-4 {{ $day === $today ? 'text-white font-medium' : '' }}">
                        <span class="capitalize">{{ $day }}</span>
                        <span>
                            @if($hours['closed'])
                                Closed
                            @else
                                {{ \Carbon\Carbon::createFromFormat('H:i', $hours['open'])->format('g:i A') }}
                                –
                                {{ \Carbon\Carbon::createFromFormat('H:i', $hours['close'])->format('g:i A') }}
                            @endif
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10 py-4 text-center text-xs text-white/60">
        &copy; {{ now()->year }} {{ $general->site_name }}. All rights reserved.
    </div>
</footer>