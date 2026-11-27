@props(['eyebrow' => null, 'title', 'description' => null])

<section class="bg-hero relative overflow-hidden">
    <x-rings class="-right-40 top-1/2 h-[640px] w-[640px] -translate-y-1/2 text-white" />
    <div class="container-page relative py-16 lg:py-20">
        <div class="max-w-3xl">
            @if ($eyebrow)
                <p class="eyebrow !text-gold-400">{{ $eyebrow }}</p>
            @endif
            <h1 class="mt-3 text-4xl font-extrabold leading-tight tracking-tight text-white md:text-5xl">{{ $title }}</h1>
            @if ($description)
                <p class="mt-5 text-lg leading-relaxed text-navy-200">{{ $description }}</p>
            @endif
            @if (trim($slot) !== '')
                <div class="mt-8 flex flex-wrap gap-3">{{ $slot }}</div>
            @endif
        </div>
    </div>
</section>
