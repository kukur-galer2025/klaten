<div class="grid gap-6 lg:grid-cols-12">
    <div class="card lg:col-span-8">
        <div class="card-body grid gap-5 sm:grid-cols-2">
            <x-field name="room_number" label="Nomor kamar" required>
                <input id="room_number" type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required class="input font-mono" placeholder="A-01">
            </x-field>
            <x-field name="name" label="Nama kamar" required>
                <input id="name" type="text" name="name" value="{{ old('name', $room->name) }}" required class="input">
            </x-field>
            <x-field name="type" label="Tipe" required>
                <select id="type" name="type" class="input">
                    @foreach (\App\Models\Room::TYPES as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $room->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-field>
            <div class="grid grid-cols-2 gap-4">
                <x-field name="capacity" label="Kapasitas (orang)" required>
                    <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1" required class="input">
                </x-field>
                <x-field name="floor" label="Lantai" required>
                    <input id="floor" type="number" name="floor" value="{{ old('floor', $room->floor) }}" min="1" required class="input">
                </x-field>
            </div>
            <x-field name="price_per_night" label="Tarif per malam (Rp)" required>
                <input id="price_per_night" type="number" name="price_per_night" value="{{ old('price_per_night', (int) $room->price_per_night) }}" min="0" step="1000" required class="input">
            </x-field>
            <x-field name="price_per_month" label="Tarif per bulan (Rp)" required>
                <input id="price_per_month" type="number" name="price_per_month" value="{{ old('price_per_month', (int) $room->price_per_month) }}" min="0" step="1000" required class="input">
            </x-field>
            <x-field name="facilities" label="Fasilitas" help="Pisahkan dengan koma, contoh: AC, Wifi, Lemari" class="sm:col-span-2">
                <input id="facilities" type="text" name="facilities" value="{{ old('facilities', $room->facilities) }}" class="input">
            </x-field>
            <x-field name="description" label="Deskripsi" class="sm:col-span-2">
                <textarea id="description" name="description" rows="3" class="input">{{ old('description', $room->description) }}</textarea>
            </x-field>
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card card-body space-y-5">
            <x-field name="status" label="Status operasional" required>
                <select id="status" name="status" class="input">
                    @foreach (\App\Models\Room::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $room->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-field>
            <label class="flex items-center gap-3 text-sm font-medium text-navy-700">
                <input type="checkbox" name="is_active" value="1" class="checkbox" @checked(old('is_active', $room->is_active))>
                Tampilkan & dapat dipesan
            </label>
            <x-field name="photo" label="Foto kamar" help="JPG/PNG maks. 2 MB">
                @if ($room->photo)
                    <img src="{{ Storage::url($room->photo) }}" alt="" class="mb-3 h-32 w-full rounded-xl object-cover">
                @endif
                <input id="photo" type="file" name="photo" accept="image/*" class="input-file">
            </x-field>
        </div>
        <button class="btn btn-primary w-full">Simpan Kamar</button>
    </div>
</div>
