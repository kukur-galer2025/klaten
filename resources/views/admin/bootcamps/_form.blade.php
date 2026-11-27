<div class="grid gap-6 lg:grid-cols-12" x-data="{ format: '{{ old('format', $bootcamp->format) }}', free: {{ old('is_free', $bootcamp->is_free) ? 'true' : 'false' }} }">
    <div class="space-y-6 lg:col-span-8">
        <div class="card">
            <div class="card-header"><h2 class="card-title">Informasi utama</h2></div>
            <div class="card-body grid gap-5 sm:grid-cols-2">
                <x-field name="title" label="Judul bootcamp" required class="sm:col-span-2">
                    <input id="title" type="text" name="title" value="{{ old('title', $bootcamp->title) }}" required class="input">
                </x-field>
                <x-field name="category" label="Kategori" required>
                    <select id="category" name="category" class="input">
                        @foreach (\App\Models\Bootcamp::CATEGORIES as $value => $label)
                            <option value="{{ $value }}" @selected(old('category', $bootcamp->category) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field name="max_participants" label="Kuota peserta" required>
                    <input id="max_participants" type="number" name="max_participants" value="{{ old('max_participants', $bootcamp->max_participants) }}" min="1" required class="input">
                </x-field>
                <x-field name="description" label="Deskripsi" class="sm:col-span-2">
                    <textarea id="description" name="description" rows="4" class="input">{{ old('description', $bootcamp->description) }}</textarea>
                </x-field>
                <x-field name="syllabus" label="Materi / silabus" help="Satu materi per baris." class="sm:col-span-2">
                    <textarea id="syllabus" name="syllabus" rows="5" class="input">{{ old('syllabus', $bootcamp->syllabus) }}</textarea>
                </x-field>
                <x-field name="requirements" label="Persyaratan peserta" class="sm:col-span-2">
                    <textarea id="requirements" name="requirements" rows="2" class="input">{{ old('requirements', $bootcamp->requirements) }}</textarea>
                </x-field>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2 class="card-title">Jadwal & lokasi</h2></div>
            <div class="card-body grid gap-5 sm:grid-cols-2">
                <x-field name="start_date" label="Tanggal mulai" required>
                    <input id="start_date" type="date" name="start_date" value="{{ old('start_date', $bootcamp->start_date?->toDateString()) }}" required class="input">
                </x-field>
                <x-field name="end_date" label="Tanggal selesai" required>
                    <input id="end_date" type="date" name="end_date" value="{{ old('end_date', $bootcamp->end_date?->toDateString()) }}" required class="input">
                </x-field>
                <x-field name="start_time" label="Jam mulai">
                    <input id="start_time" type="time" name="start_time" value="{{ old('start_time', $bootcamp->start_time ? substr($bootcamp->start_time, 0, 5) : '') }}" class="input">
                </x-field>
                <x-field name="end_time" label="Jam selesai">
                    <input id="end_time" type="time" name="end_time" value="{{ old('end_time', $bootcamp->end_time ? substr($bootcamp->end_time, 0, 5) : '') }}" class="input">
                </x-field>
                <x-field name="format" label="Format" required class="sm:col-span-2">
                    <div class="grid grid-cols-3 gap-2">
                        @foreach (\App\Models\Bootcamp::FORMATS as $value => $label)
                            <label class="flex cursor-pointer items-center justify-center rounded-xl border border-navy-200 bg-white px-3 py-2.5 text-sm font-semibold text-navy-600 has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:text-navy-900">
                                <input type="radio" name="format" value="{{ $value }}" x-model="format" class="sr-only">{{ $label }}
                            </label>
                        @endforeach
                    </div>
                </x-field>
                <x-field name="location" label="Lokasi" x-show="format !== 'online'">
                    <input id="location" type="text" name="location" value="{{ old('location', $bootcamp->location ?? 'Klaten Shelter 89, Jakarta') }}" class="input">
                </x-field>
                <x-field name="meeting_link" label="Tautan meeting" x-show="format !== 'offline'">
                    <input id="meeting_link" type="url" name="meeting_link" value="{{ old('meeting_link', $bootcamp->meeting_link) }}" class="input" placeholder="https://…">
                </x-field>
            </div>
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card card-body space-y-5">
            <x-field name="status" label="Status publikasi" required>
                <select id="status" name="status" class="input">
                    @foreach (\App\Models\Bootcamp::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $bootcamp->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-field>
            <label class="flex items-center gap-3 text-sm font-medium text-navy-700">
                <input type="checkbox" name="is_free" value="1" x-model="free" class="checkbox"> Bootcamp gratis
            </label>
            <x-field name="fee" label="Biaya peserta (Rp)" x-show="!free">
                <input id="fee" type="number" name="fee" value="{{ old('fee', (int) $bootcamp->fee) }}" min="0" step="1000" class="input">
            </x-field>
        </div>
        <div class="card card-body space-y-5">
            <x-field name="mentor_name" label="Nama mentor">
                <input id="mentor_name" type="text" name="mentor_name" value="{{ old('mentor_name', $bootcamp->mentor_name) }}" class="input">
            </x-field>
            <x-field name="mentor_bio" label="Profil singkat mentor">
                <input id="mentor_bio" type="text" name="mentor_bio" value="{{ old('mentor_bio', $bootcamp->mentor_bio) }}" maxlength="255" class="input">
            </x-field>
            <x-field name="thumbnail" label="Gambar sampul" help="JPG/PNG maks. 2 MB">
                @if ($bootcamp->thumbnail)
                    <img src="{{ Storage::url($bootcamp->thumbnail) }}" alt="" class="mb-3 h-28 w-full rounded-xl object-cover">
                @endif
                <input id="thumbnail" type="file" name="thumbnail" accept="image/*" class="input-file">
            </x-field>
        </div>
        <button class="btn btn-primary w-full">Simpan Bootcamp</button>
    </div>
</div>
