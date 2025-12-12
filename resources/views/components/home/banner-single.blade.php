<section class="bg-white" data-aos="fade-up">
    <div class="max-w-screen-xl mx-auto px-4 lg:px-10 pb-2">
        <div class="relative overflow-hidden rounded-2xl">
            @forelse($items as $bn)
                <img src="{{ asset($bn->image) }}" class="w-full h-full object-cover max-h-[260px]">
            @empty
                <img src="#" class="w-full h-full object-cover max-h-[260px]">
            @endforelse
        </div>
    </div>
</section>
