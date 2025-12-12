@extends('component.mainlayout')
@section('title', 'YODY Shop')
@section('content')
    {{-- BANNER LỚN - SỬ DỤNG SWIPER --}}
    <x-home.banner-main :items="$carouselBanners" />

    {{-- BANNER 1 --}}
    <x-home.banner-single :items="$banner1" />

    {{-- BLOCK SẢN PHẨM NAM --}}
    @php
        $isCarousel = count($products_nam) > 4;
    @endphp

    <section id="section-men" class="bg-white" data-aos="fade-up">
        <div class="max-w-screen-xl mx-auto px-4 lg:px-10 py-6">

            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg md:text-xl font-bold uppercase">Nam</h2>
                <a href="{{ route('product.all') }}" class="text-xs md:text-sm text-blue-600 hover:underline">
                    Xem tất cả
                </a>
            </div>

            {{-- Nếu số sản phẩm > 4 → bật chế độ kéo ngang --}}
            @php $isCarousel = count($products_nam) > 4; @endphp

            <div
                class="{{ $isCarousel
                    ? 'flex overflow-x-auto hide-scrollbar gap-4 snap-x'
                    : 'grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4' }}">

                @forelse($products_nam as $product)
                    {{-- ITEM --}}
                    <div class="{{ $isCarousel ? 'min-w-[48%] md:min-w-[32%] lg:min-w-[24%] snap-start' : '' }}">

                        <div class="bg-white rounded-xl border border-gray-100 hover:shadow-sm overflow-hidden group">
                            <a href="{{ route('productdetail', ['id' => $product->id]) }}">
                                <div class="relative">
                                    @if ($product->image)
                                        <img class="w-full aspect-[3/4] object-cover" src="{{ asset($product->image) }}"
                                            alt="Product Image">
                                    @endif

                                    <span
                                        class="absolute left-2 top-2 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded">
                                        -20%
                                    </span>
                                </div>

                                <div class="px-2 py-2">
                                    <p class="text-[11px] text-gray-500 uppercase mb-1">{{ $product->name }}</p>

                                    <h3 class="text-xs md:text-sm font-semibold line-clamp-2">
                                        {{ $product->description }}
                                    </h3>

                                    <div class="mt-1 flex items-center gap-2">
                                        <span class="text-sm md:text-base font-bold text-red-600">
                                            {{ format_price($product->discount_price) }}
                                        </span>

                                        <span class="text-[11px] text-gray-400 line-through">
                                            {{ format_price($product->price) }}
                                        </span>
                                    </div>

                                    <p class="mt-1 text-[11px] text-green-600">Freeship đơn từ 498K</p>
                                </div>
                            </a>
                        </div>

                    </div>

                @empty
                    <p class="text-sm text-gray-500 col-span-full text-center py-8">
                        Không có sản phẩm
                    </p>
                @endforelse
            </div>

        </div>
    </section>




    {{-- BANNER 2 --}}
    <x-home.banner-single :items="$banner2" />


    {{-- BLOCK SẢN PHẨM NỮ --}}
    <section id="section-women" class="bg-white" data-aos="fade-up">
        <div class="max-w-screen-xl mx-auto px-4 lg:px-10 py-6">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg md:text-xl font-bold uppercase">Nữ</h2>
                <a href="{{ route('product.all') }}" class="text-xs md:text-sm text-blue-600 hover:underline">Xem tất
                    cả</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-4">
                @forelse($products_nu as $product)
                    <div class="bg-white rounded-xl border border-gray-100 hover:shadow-sm overflow-hidden group">
                        <a href="{{ route('productdetail', ['id' => $product->id]) }}">
                            <div class="relative">
                                @if ($product->image)
                                    <img class="w-full aspect-[3/4] object-cover" src="{{ asset($product->image) }}"
                                        alt="Product Image" />
                                @endif

                                <span class="absolute left-2 top-2 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded">
                                    -20%
                                </span>
                            </div>
                            <div class="px-2 py-2">
                                <p class="text-[11px] text-gray-500 uppercase mb-1">{{ $product->name }}</p>
                                <h3 class="text-xs md:text-sm font-semibold line-clamp-2">
                                    {{ $product->description }}
                                </h3>
                                <div class="mt-1 flex items-center gap-2">
                                    <span
                                        class="text-sm md:text-base font-bold text-red-600">{{ format_price($product->discount_price) }}</span>
                                    <span
                                        class="text-[11px] text-gray-400 line-through">{{ format_price($product->price) }}</span>
                                </div>
                                <p class="mt-1 text-[11px] text-green-600">Freeship đơn từ 498K</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 col-span-full text-center py-8">Không có sản phẩm</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- BANNER 3 --}}
    <x-home.banner-single :items="$banner3" />

    {{-- BLOCK TRẺ EM --}}
    <section id="section-kids" class="bg-white" data-aos="fade-up">
        <div class="max-w-screen-xl mx-auto px-4 lg:px-10 py-6">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-lg md:text-xl font-bold uppercase">Trẻ em</h2>
                <a href="{{ route('product.all') }}" class="text-xs md:text-sm text-blue-600 hover:underline">Xem tất
                    cả</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 md:gap-4">
                @forelse($products_treem as $product)
                    <div class="bg-white rounded-xl border border-gray-100 hover:shadow-sm overflow-hidden group">
                        <a href="{{ route('productdetail', ['id' => $product->id]) }}">
                            <div class="relative">
                                @if ($product->image)
                                    <img class="w-full aspect-[3/4] object-cover" src="{{ asset($product->image) }}"
                                        alt="Product Image" />
                                @endif

                                <span class="absolute left-2 top-2 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded">
                                    -20%
                                </span>
                            </div>
                            <div class="px-2 py-2">
                                <p class="text-[11px] text-gray-500 uppercase mb-1">{{ $product->name }}</p>
                                <h3 class="text-xs md:text-sm font-semibold line-clamp-2">
                                    {{ $product->description }}
                                </h3>
                                <div class="mt-1 flex items-center gap-2">
                                    <span
                                        class="text-sm md:text-base font-bold text-red-600">{{ format_price($product->discount_price) }}</span>
                                    <span
                                        class="text-[11px] text-gray-400 line-through">{{ format_price($product->price) }}</span>
                                </div>
                                <p class="mt-1 text-[11px] text-green-600">Freeship đơn từ 498K</p>
                            </div>
                        </a>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 col-span-full text-center py-8">Không có sản phẩm</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- 6. BLOG / TIN TỨC --}}
    <!-- Blog Section -->
    <x-home.blog-block :blogs="$blogs" />



    {{-- Swiper --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log('DOM loaded - checking Swiper...');

                // Kiểm tra xem Swiper đã được load chưa
                if (typeof Swiper === 'undefined') {
                    console.error('Swiper is not loaded!');
                    return;
                }
                console.log('Swiper is loaded');


                // Swiper cho blog
                const blogSwiper = document.querySelector('.myBlogSwiper');
                if (blogSwiper) {
                    new Swiper(".myBlogSwiper", {
                        slidesPerView: 3,
                        spaceBetween: 20,
                        loop: true,
                        autoplay: {
                            delay: 2500,
                            disableOnInteraction: false,
                        },
                        breakpoints: {
                            0: {
                                slidesPerView: 1
                            },
                            640: {
                                slidesPerView: 2
                            },
                            1024: {
                                slidesPerView: 3
                            },
                        }
                    });
                }
            });
        </script>
    @endpush


@endsection
