<div class="grid gap-6 lg:grid-cols-12" x-data="{ type: '{{ old('type', $profile->type) }}' }">
    <div class="card lg:col-span-8">
        <div class="card-body grid gap-5 sm:grid-cols-2">
            <x-field name="type" label="Jenis" required class="sm:col-span-2">
                <div class="grid grid-cols-3 gap-2">
                    @foreach (\App\Models\NetworkProfile::TYPES as $key => $type)
                        <label class="flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-navy-200 bg-white px-3 py-3 text-sm font-semibold text-navy-600 has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:text-navy-900">
                            <input type="radio" name="type" value="{{ $key }}" x-model="type" class="sr-only">
                            <x-icon :name="$type['icon']" class="h-4 w-4" /> {{ $type['label'] }}
                        </label>
                    @endforeach
                </div>
            </x-field>
            <x-field name="name" label="Nama / nama lembaga" required class="sm:col-span-2">
                <input id="name" type="text" name="name" value="{{ old('name', $profile->name) }}" required class="input">
            </x-field>
            <x-field name="email" label="Email">
                <input id="email" type="email" name="email" value="{{ old('email', $profile->email) }}" class="input">
            </x-field>
            <x-field name="phone" label="Telepon / WhatsApp">
                <input id="phone" type="text" name="phone" value="{{ old('phone', $profile->phone) }}" class="input">
            </x-field>
            <x-field name="organization" label="Instansi / perusahaan" x-show="type !== 'mitra'">
                <input id="organization" type="text" name="organization" value="{{ old('organization', $profile->organization) }}" class="input">
            </x-field>
            <x-field name="position" label="Jabatan / profesi" x-show="type !== 'mitra'">
                <input id="position" type="text" name="position" value="{{ old('position', $profile->position) }}" class="input">
            </x-field>
            <x-field name="contact_person" label="Narahubung" x-show="type === 'mitra'">
                <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person', $profile->contact_person) }}" class="input">
            </x-field>
            <x-field name="partner_category" label="Bentuk kemitraan" x-show="type === 'mitra'">
                <select id="partner_category" name="partner_category" class="input">
                    <option value="">Pilih…</option>
                    @foreach (\App\Models\NetworkProfile::PARTNER_CATEGORIES as $value => $label)
                        <option value="{{ $value }}" @selected(old('partner_category', $profile->partner_category) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </x-field>
            <x-field name="expertise" label="Keahlian / keterampilan" help="Pisahkan dengan koma" x-show="type !== 'mitra'" class="sm:col-span-2">
                <input id="expertise" type="text" name="expertise" value="{{ old('expertise', $profile->expertise) }}" class="input">
            </x-field>
            <x-field name="website" label="Situs web" x-show="type === 'mitra'" class="sm:col-span-2">
                <input id="website" type="url" name="website" value="{{ old('website', $profile->website) }}" class="input" placeholder="https://">
            </x-field>
            <x-field name="contribution_offer" label="Bentuk kontribusi / dukungan" class="sm:col-span-2">
                <textarea id="contribution_offer" name="contribution_offer" rows="2" class="input">{{ old('contribution_offer', $profile->contribution_offer) }}</textarea>
            </x-field>
            <x-field name="availability" label="Ketersediaan" x-show="type !== 'mitra'">
                <input id="availability" type="text" name="availability" value="{{ old('availability', $profile->availability) }}" class="input">
            </x-field>
            <x-field name="bio" label="Profil singkat" class="sm:col-span-2">
                <textarea id="bio" name="bio" rows="3" class="input">{{ old('bio', $profile->bio) }}</textarea>
            </x-field>
        </div>
    </div>

    <div class="space-y-6 lg:col-span-4">
        <div class="card card-body space-y-4">
            <x-field name="photo" label="Foto / logo" help="JPG/PNG maks. 2 MB">
                @if ($profile->photo)
                    <x-network-avatar :profile="$profile" size="mb-3 h-20 w-20 text-lg" />
                @endif
                <input id="photo" type="file" name="photo" accept="image/*" class="input-file">
            </x-field>
            <label class="flex items-start gap-3 text-sm text-navy-700">
                <input type="checkbox" name="is_public" value="1" class="checkbox mt-0.5" @checked(old('is_public', $profile->is_public))>
                Tampilkan di halaman Jejaring website (atas persetujuan yang bersangkutan)
            </label>
            <label class="flex items-start gap-3 text-sm text-navy-700" x-show="type === 'mentor'">
                <input type="checkbox" name="share_contact" value="1" class="checkbox mt-0.5" @checked(old('share_contact', $profile->share_contact))>
                Kontak boleh dilihat member terverifikasi
            </label>
            <x-field name="notes" label="Catatan internal">
                <textarea id="notes" name="notes" rows="3" class="input">{{ old('notes', $profile->notes) }}</textarea>
            </x-field>
        </div>
        <button class="btn btn-primary w-full">Simpan</button>
    </div>
</div>
