{{-- Lingkaran konsentris dekoratif seperti pada sampul proposal. --}}
<svg {{ $attributes->merge(['class' => 'pointer-events-none absolute']) }} viewBox="0 0 600 600" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    @foreach (range(1, 8) as $ring)
        <circle cx="300" cy="300" r="{{ 40 + $ring * 32 }}" stroke="currentColor" stroke-opacity="{{ 0.22 - $ring * 0.018 }}" />
    @endforeach
</svg>
