<section class="bg-gray-50" data-aos="fade-up">
    <div class="max-w-screen-xl mx-auto px-4 lg:px-10 py-8">

        <div class="flex justify-between items-center mb-3">
            <h2 class="text-lg md:text-xl font-bold uppercase">Blog yody</h2>
            <a href="#" class="text-xs md:text-sm text-blue-600 hover:underline">Xem tất cả</a>
        </div>

        @if ($blogs->count() > 3)
            <div class="swiper myBlogSwiper">
                <div class="swiper-wrapper">
                    @foreach ($blogs as $blog)
                        <div class="swiper-slide">
                            <article class="bg-white rounded-xl border overflow-hidden">
                                <a href="#">
                                    <img src="{{ asset($blog->thumbnail) }}" class="w-full h-44 object-cover">
                                    <div class="p-4 space-y-2">
                                        <h3 class="text-base font-semibold line-clamp-2">{{ $blog->title }}</h3>
                                        <p class="text-xs text-gray-400">{{ $blog->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <div class="grid md:grid-cols-3 gap-4">
                @foreach ($blogs as $blog)
                    <article class="bg-white rounded-xl border overflow-hidden">
                        <a href="#">
                            <img src="{{ asset($blog->thumbnail) }}" class="w-full h-44 object-cover">
                            <div class="p-4">
                                <h3 class="text-base font-semibold">{{ $blog->title }}</h3>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
        @endif

    </div>
</section>
