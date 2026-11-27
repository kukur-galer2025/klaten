@props([
    'action',
    'label' => 'Tolak',
    'title' => 'Berikan alasan',
    'description' => 'Alasan akan ditampilkan kepada pengguna.',
    'submit' => 'Kirim',
    'method' => 'PATCH',
    'buttonClass' => 'btn btn-danger',
    'icon' => 'x',
])

<div x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" class="{{ $buttonClass }}">
        <x-icon :name="$icon" class="h-4 w-4" />
        {{ $label }}
    </button>

    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-[70] flex items-center justify-center p-4" @keydown.escape.window="open = false">
            <div x-show="open" x-transition.opacity class="absolute inset-0 bg-navy-950/60 backdrop-blur-sm" @click="open = false"></div>
            <form x-show="open" x-transition method="POST" action="{{ $action }}" class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-lift">
                @csrf
                @method($method)
                <h3 class="text-lg font-bold text-navy-900">{{ $title }}</h3>
                <p class="mt-1 text-sm text-navy-400">{{ $description }}</p>
                <textarea name="reason" rows="4" required maxlength="500" class="input mt-4" placeholder="Tulis alasan secara jelas dan sopan…"></textarea>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="open = false" class="btn btn-outline">Batal</button>
                    <button type="submit" class="btn btn-accent">{{ $submit }}</button>
                </div>
            </form>
        </div>
    </template>
</div>
