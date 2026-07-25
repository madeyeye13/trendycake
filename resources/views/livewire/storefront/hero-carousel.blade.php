<div>
    @if($slides->isNotEmpty())
        <section
            x-data="{
                active: 0,
                total: {{ $slides->count() }},
                autoplay: true,
                timer: null,
                start() {
                    if (this.total <= 1) return;
                    this.timer = setInterval(() => this.next(), 6000);
                },
                stop() {
                    clearInterval(this.timer);
                },
                next() {
                    this.active = (this.active + 1) % this.total;
                },
                prev() {
                    this.active = (this.active - 1 + this.total) % this.total;
                },
                goTo(i) {
                    this.active = i;
                },
            }"
            x-init="start()"
            @mouseenter="stop()"
            @mouseleave="start()"
            class="relative overflow-hidden"
        >
            @foreach($slides as $index => $slide)
                <div
                    x-show="active === {{ $index }}"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-cloak
                    @if($index > 0) style="display: none;" @endif
                >
                    @if($slide->layout_type === 'overlay')
                        <div
                            class="relative bg-[var(--color-brand-emerald)] bg-cover bg-center"
                            @if($slide->image_path)
                                style="background-image: url('{{ asset($slide->image_path) }}');"
                            @endif
                        >
                            <div
                                class="absolute inset-0 bg-black"
                                style="opacity: {{ $slide->overlay_opacity / 100 }};"
                            ></div>

                            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-24 lg:py-32 text-center">
                                @if($slide->subtitle)
                                    <span class="inline-block px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-sm text-white text-xs font-semibold tracking-wide uppercase mb-5">
                                        {{ $slide->subtitle }}
                                    </span>
                                @endif
                                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-white">
                                    {!! $slide->renderedTitle() !!}
                                </h2>
                                @if($slide->description)
                                    <p class="mt-5 text-base lg:text-lg text-white/85 max-w-2xl mx-auto">
                                        {{ $slide->description }}
                                    </p>
                                @endif
                                <div class="mt-8 flex flex-wrap justify-center gap-4">
                                    @if($slide->primary_cta_label && $slide->primary_cta_url)
                                        <a href="{{ $slide->primary_cta_url }}" @if($slide->primary_cta_new_tab) target="_blank" rel="noopener" @endif class="px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">{{ $slide->primary_cta_label }}</a>
                                    @endif
                                    @if($slide->secondary_cta_label && $slide->secondary_cta_url)
                                        <a href="{{ $slide->secondary_cta_url }}" @if($slide->secondary_cta_new_tab) target="_blank" rel="noopener" @endif class="px-6 py-3 rounded-lg border border-white text-white font-semibold hover:bg-white hover:text-[var(--color-brand-emerald)] transition">{{ $slide->secondary_cta_label }}</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- standard layout — image beside text, matches original hero --}}
                        <div class="bg-[var(--color-brand-rose-white)]">
                            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
                                <div>
                                    @if($slide->subtitle)
                                        <span class="inline-block px-4 py-1.5 rounded-full bg-[var(--color-brand-candy-pink)] text-[var(--color-brand-emerald)] text-xs font-semibold tracking-wide uppercase mb-5">
                                            {{ $slide->subtitle }}
                                        </span>
                                    @endif
                                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight text-[var(--color-ink)]">
                                        {!! $slide->renderedTitle() !!}
                                    </h1>
                                    @if($slide->description)
                                        <p class="mt-5 text-base lg:text-lg text-[var(--color-ink-muted)] max-w-xl">
                                            {{ $slide->description }}
                                        </p>
                                    @endif
                                    <div class="mt-8 flex flex-wrap gap-4">
                                        @if($slide->primary_cta_label && $slide->primary_cta_url)
                                            <a href="{{ $slide->primary_cta_url }}" @if($slide->primary_cta_new_tab) target="_blank" rel="noopener" @endif class="px-6 py-3 rounded-lg bg-[var(--color-primary)] text-white font-semibold hover:bg-[var(--color-primary-hover)] transition">{{ $slide->primary_cta_label }}</a>
                                        @endif
                                        @if($slide->secondary_cta_label && $slide->secondary_cta_url)
                                            <a href="{{ $slide->secondary_cta_url }}" @if($slide->secondary_cta_new_tab) target="_blank" rel="noopener" @endif class="px-6 py-3 rounded-lg border border-[var(--color-secondary)] text-[var(--color-secondary)] font-semibold hover:bg-[var(--color-secondary)] hover:text-white transition">{{ $slide->secondary_cta_label }}</a>
                                        @endif
                                    </div>
                                </div>
                                <div class="relative">
                                    <img
                                        src="{{ $slide->image_path ? asset($slide->image_path) : asset('images/logo.png') }}"
                                        alt="{{ $slide->title }}"
                                        class="w-full max-w-md mx-auto"
                                    >
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach

            @if($slides->count() > 1)
                {{-- Arrows --}}
                <button
                    @click="prev()"
                    type="button"
                    aria-label="Previous slide"
                    class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 items-center justify-center rounded-full bg-white/80 hover:bg-white transition"
                >
                    <svg class="w-5 h-5 text-[var(--color-ink)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button
                    @click="next()"
                    type="button"
                    aria-label="Next slide"
                    class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 items-center justify-center rounded-full bg-white/80 hover:bg-white transition"
                >
                    <svg class="w-5 h-5 text-[var(--color-ink)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>

                {{-- Dots --}}
                <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-10 flex gap-2">
                    @foreach($slides as $index => $slide)
                        <button
                            @click="goTo({{ $index }})"
                            type="button"
                            aria-label="Go to slide {{ $index + 1 }}"
                            class="w-2.5 h-2.5 rounded-full transition"
                            :class="active === {{ $index }} ? 'bg-[var(--color-primary)] w-6' : 'bg-white/60 hover:bg-white'"
                        ></button>
                    @endforeach
                </div>
            @endif
        </section>
    @endif
</div>