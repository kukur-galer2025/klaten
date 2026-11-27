@php
    $messages = collect([
        'success' => ['text' => session('success'), 'icon' => 'check-circle', 'class' => 'border-sage-200 bg-white text-navy-800', 'iconClass' => 'text-sage-500'],
        'error' => ['text' => session('error'), 'icon' => 'x-circle', 'class' => 'border-brick-200 bg-white text-navy-800', 'iconClass' => 'text-brick-500'],
        'info' => ['text' => session('info'), 'icon' => 'info', 'class' => 'border-navy-200 bg-white text-navy-800', 'iconClass' => 'text-navy-500'],
    ])->filter(fn ($message) => filled($message['text']) && is_string($message['text']));
@endphp

@if ($messages->isNotEmpty())
    <div class="pointer-events-none fixed inset-x-4 top-4 z-[60] flex flex-col items-end gap-3 sm:left-auto sm:right-6 sm:top-6">
        @foreach ($messages as $type => $message)
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 6000)" x-show="show"
                 x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-2 opacity-0"
                 x-transition:leave="transition duration-200 ease-in" x-transition:leave-end="opacity-0"
                 class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border px-4 py-3.5 shadow-lift {{ $message['class'] }}"
                 role="{{ $type === 'error' ? 'alert' : 'status' }}">
                <x-icon :name="$message['icon']" class="mt-0.5 h-5 w-5 flex-shrink-0 {{ $message['iconClass'] }}" />
                <p class="flex-1 text-sm font-medium leading-relaxed">{{ $message['text'] }}</p>
                <button type="button" @click="show = false" class="text-navy-300 hover:text-navy-600" aria-label="Tutup">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endforeach
    </div>
@endif
