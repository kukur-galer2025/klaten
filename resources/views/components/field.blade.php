@props(['name', 'label' => null, 'help' => null, 'required' => false])

<div {{ $attributes }}>
    @if ($label)
        <label for="{{ $name }}" class="label">
            {{ $label }}
            @if ($required)
                <span class="text-brick-500">*</span>
            @endif
        </label>
    @endif

    {{ $slot }}

    @if ($help)
        <p class="help">{{ $help }}</p>
    @endif

    @error($name)
        <p class="error">{{ $message }}</p>
    @enderror
</div>
