{{-- BANNER LỚN --}}
<section class="bg-white pb-8">
    <div id="indicators-carousel" class="relative w-full" data-carousel="static">
        <!-- Carousel wrapper -->
        <div class="relative h-56 overflow-hidden rounded-base md:h-96">
            @forelse($items as $index => $bn)
                <div class="hiden duration-700 ease-in-out" data-carousel-item="{{ $index === 0 ? 'active' : '' }}">
                    <img src="{{ asset($bn->image) }}"
                        class="absolute block w-full -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2"
                        alt="Banner {{ $index + 1 }}">
                </div>
            @empty
                <p>No banners</p>
            @endforelse
        </div>

        <button type="button"
            class="absolute left-4 top-1/2 -translate-y-1/2 z-30 flex items-center justify-center 
                w-12 h-12 rounded-full bg-white/40 backdrop-blur-md shadow-lg
                hover:bg-white/70 transition-all duration-300 cursor-pointer"
            data-carousel-prev>
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <!-- Nút Next -->
        <button type="button"
            class="absolute right-4 top-1/2 -translate-y-1/2 z-30 flex items-center justify-center 
                w-12 h-12 rounded-full bg-white/40 backdrop-blur-md shadow-lg
                hover:bg-white/70 transition-all duration-300 cursor-pointer"
            data-carousel-next>
            <svg class="w-6 h-6 text-gray-800" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M9 5l7 7-7 7" />
            </svg>
        </button>

    </div>
</section>
