<div class="grid gap-5 sm:grid-cols-2">
    <x-field name="category" label="Kategori" required>
        <select id="category" name="category" class="input">
            @foreach (\App\Models\Complaint::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>
    <x-field name="priority" label="Tingkat urgensi" required>
        <select id="priority" name="priority" class="input">
            @foreach (\App\Models\Complaint::PRIORITIES as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', 'medium') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </x-field>
</div>

<x-field name="subject" label="Judul" required>
    <input id="subject" type="text" name="subject" value="{{ old('subject') }}" required maxlength="255" class="input" placeholder="Ringkasan singkat masalah">
</x-field>

<x-field name="description" label="Uraian" required>
    <textarea id="description" name="description" rows="6" required class="input" placeholder="Jelaskan apa yang terjadi, kapan, dan di mana…">{{ old('description') }}</textarea>
</x-field>

<x-field name="attachment" label="Lampiran" help="Foto atau dokumen pendukung (opsional). JPG/PNG/PDF maks. 2 MB.">
    <input id="attachment" type="file" name="attachment" accept=".jpg,.jpeg,.png,.pdf" class="input-file">
</x-field>
