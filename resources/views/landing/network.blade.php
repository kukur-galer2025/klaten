@extends('layouts.app')

@section('title', 'Jejaring Mentor, Relawan & Mitra')

@section('content')
    @php
        $types = \App\Models\NetworkProfile::TYPES;
        $toneClasses = [
            'sage' => ['icon' => 'bg-sage-500 text-white', 'accent' => 'accent-sage'],
            'brick' => ['icon' => 'bg-brick-500 text-white', 'accent' => 'accent-brick'],
            'gold' => ['icon' => 'bg-gold-400 text-navy-950', 'accent' => 'accent-gold'],
        ];
        $user = auth()->user();
    @endphp

    <x-page-hero eyebrow="Pusat Koneksi" title="Terhubung, berbagi, dan bertumbuh bersama" description="Klaten Shelter 89 mempertemukan warga, profesional, komunitas, dan dunia usaha. Manfaat yang diterima hari ini dapat menjadi kontribusi untuk generasi berikutnya.">
        <a href="#gabung" class="btn btn-gold btn-lg">Bergabung ke Jejaring <x-icon name="arrow-right" class="h-4 w-4" /></a>
        <a href="{{ auth()->check() ? route('member.network.index') : route('login') }}" class="btn btn-glass btn-lg">Cari Mentor</a>
    </x-page-hero>

    {{-- Angka jejaring --}}
    <section class="relative z-10 -mt-10">
        <div class="container-page">
            <div class="grid grid-cols-2 gap-px overflow-hidden rounded-2xl bg-navy-100 shadow-lift md:grid-cols-5">
                @foreach ([
                    [$counts['mentor'] ?? 0, 'Mentor aktif', 'text-sage-600'],
                    [$counts['relawan'] ?? 0, 'Relawan aktif', 'text-brick-500'],
                    [$counts['mitra'] ?? 0, 'Mitra & sponsor', 'text-gold-600'],
                    [$alumni, 'Alumni bootcamp', 'text-navy-900'],
                    [number_format($totalHours, 0, ',', '.'), 'Jam kontribusi', 'text-navy-900'],
                ] as [$value, $label, $color])
                    <div class="bg-white px-6 py-6 text-center {{ $loop->last ? 'col-span-2 md:col-span-1' : '' }}">
                        <p class="text-3xl font-extrabold {{ $color }}">{{ $value }}</p>
                        <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-navy-400">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Peran --}}
    <section class="py-20">
        <div class="container-page">
            <div class="max-w-2xl">
                <p class="eyebrow">Berkontribusi</p>
                <h2 class="heading-lg mt-3">Tiga cara menjadi bagian dari jejaring</h2>
                <p class="lead mt-3">Berbagi waktu, pengetahuan, jejaring, atau dukungan — sesuai kapasitas Anda.</p>
            </div>
            <div class="mt-10 grid gap-6 md:grid-cols-3">
                @foreach ($types as $key => $type)
                    <div class="card-accent {{ $toneClasses[$type['tone']]['accent'] }} flex flex-col">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $toneClasses[$type['tone']]['icon'] }}"><x-icon :name="$type['icon']" /></span>
                        <h3 class="mt-5 text-xl font-extrabold text-navy-900">{{ $type['label'] }}</h3>
                        <p class="mt-2 flex-1 text-navy-400">{{ $type['description'] }}</p>
                        <a href="{{ route('network', ['sebagai' => $key]) }}#gabung" class="mt-6 inline-flex items-center gap-1.5 text-sm font-bold text-brick-600 hover:text-brick-700">
                            Daftar sebagai {{ strtolower($type['label']) }} <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Mentor --}}
    @if ($mentors->isNotEmpty())
        <section class="bg-white py-20">
            <div class="container-page">
                <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                    <div>
                        <p class="eyebrow">Mentor Kami</p>
                        <h2 class="heading-lg mt-3">Belajar dari yang berpengalaman</h2>
                    </div>
                    <a href="{{ auth()->check() ? route('member.network.index') : route('register') }}" class="btn btn-outline">Ajukan sesi mentoring <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
                <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($mentors as $mentor)
                        <div class="group rounded-2xl border border-navy-100 bg-cream-50 p-6 text-center transition hover:-translate-y-1 hover:bg-white hover:shadow-lift">
                            <x-network-avatar :profile="$mentor" size="mx-auto h-20 w-20 text-xl" />
                            <h3 class="mt-4 font-bold text-navy-900">{{ $mentor->name }}</h3>
                            <p class="mt-0.5 text-xs text-navy-400">{{ $mentor->headline() }}</p>
                            <div class="mt-4 flex flex-wrap justify-center gap-1.5">
                                @foreach (array_slice($mentor->expertiseList(), 0, 3) as $skill)
                                    <span class="rounded-full bg-sage-50 px-2.5 py-1 text-[11px] font-semibold text-sage-700">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Mitra --}}
    @if ($partners->isNotEmpty())
        <section class="py-20">
            <div class="container-page">
                <div class="text-center">
                    <p class="eyebrow">Mitra & Pendukung</p>
                    <h2 class="heading-lg mt-3">Didukung oleh mereka yang peduli</h2>
                </div>
                <div class="mt-10 flex flex-wrap justify-center gap-4">
                    @foreach ($partners as $partner)
                        @php $tag = $partner->website ? 'a' : 'div'; @endphp
                        <{{ $tag }} @if ($partner->website) href="{{ $partner->website }}" target="_blank" rel="noopener" @endif class="flex w-[calc(50%-0.5rem)] flex-col items-center gap-3 rounded-2xl bg-white p-6 text-center shadow-soft transition hover:shadow-lift sm:w-52">
                            <x-network-avatar :profile="$partner" size="h-14 w-14 text-base" />
                            <div>
                                <p class="text-sm font-bold text-navy-900">{{ $partner->name }}</p>
                                <p class="text-[11px] text-navy-400">{{ $partner->partnerCategoryLabel() }}</p>
                            </div>
                        </{{ $tag }}>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Relawan --}}
    @if ($volunteers->isNotEmpty())
        <section class="pb-4">
            <div class="container-page">
                <div class="rounded-3xl bg-brick-500 p-8 text-white md:p-10">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-brick-100">Terima kasih, relawan!</p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($volunteers as $volunteer)
                            <span class="flex items-center gap-2 rounded-full bg-white/10 py-1 pl-1 pr-4 text-sm font-semibold">
                                <x-network-avatar :profile="$volunteer" size="h-8 w-8 text-[11px]" class="!bg-white !text-brick-600" />
                                {{ $volunteer->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Form gabung --}}
    <section id="gabung" class="scroll-mt-24 py-20">
        <div class="container-page grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <p class="eyebrow">Gabung Jejaring</p>
                <h2 class="heading-lg mt-3">Mari berkolaborasi</h2>
                <p class="lead mt-3">Isi formulir singkat ini. Tim Business Development & Partnership akan menghubungi Anda.</p>
                <ol class="mt-8 space-y-5">
                    @foreach (['Kirim formulir pendaftaran.', 'Pengurus menghubungi untuk perkenalan & verifikasi.', 'Profil aktif — Anda mulai berkontribusi.', 'Kontribusi tercatat & dilaporkan secara transparan.'] as $step)
                        <li class="flex items-start gap-4">
                            <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-navy-900 text-xs font-bold text-white">{{ $loop->iteration }}</span>
                            <p class="pt-1 text-sm font-medium text-navy-700">{{ $step }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>

            <form method="POST" action="{{ route('network.apply') }}" enctype="multipart/form-data" class="card lg:col-span-8" x-data="{ type: '{{ old('type', $selectedType) }}' }">
                @csrf
                <div class="card-body space-y-6">
                    <x-field name="type" label="Saya ingin bergabung sebagai" required>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ($types as $key => $type)
                                <label class="flex cursor-pointer flex-col items-center gap-2 rounded-2xl border border-navy-200 bg-white px-3 py-4 text-sm font-bold text-navy-600 transition has-[:checked]:border-gold-400 has-[:checked]:bg-gold-50 has-[:checked]:text-navy-900 has-[:checked]:ring-4 has-[:checked]:ring-gold-400/20">
                                    <input type="radio" name="type" value="{{ $key }}" x-model="type" class="sr-only">
                                    <x-icon :name="$type['icon']" class="h-6 w-6" />
                                    {{ $type['label'] }}
                                </label>
                            @endforeach
                        </div>
                    </x-field>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="name" required class="sm:col-span-2">
                            <label for="name" class="label"><span x-text="type === 'mitra' ? 'Nama perusahaan / lembaga' : 'Nama lengkap'"></span> <span class="text-brick-500">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $user?->name) }}" required class="input">
                        </x-field>
                        <x-field name="contact_person" label="Nama narahubung" required x-show="type === 'mitra'" x-cloak>
                            <input id="contact_person" type="text" name="contact_person" value="{{ old('contact_person') }}" class="input">
                        </x-field>
                        <x-field name="partner_category" label="Bentuk kemitraan" required x-show="type === 'mitra'" x-cloak>
                            <select id="partner_category" name="partner_category" class="input">
                                <option value="">Pilih…</option>
                                @foreach (\App\Models\NetworkProfile::PARTNER_CATEGORIES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('partner_category') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </x-field>
                        <x-field name="email" label="Email" required>
                            <input id="email" type="email" name="email" value="{{ old('email', $user?->email) }}" required class="input">
                        </x-field>
                        <x-field name="phone" label="No. WhatsApp" required>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone', $user?->phone) }}" required class="input">
                        </x-field>
                        <x-field name="organization" label="Instansi / perusahaan" x-show="type !== 'mitra'">
                            <input id="organization" type="text" name="organization" value="{{ old('organization') }}" class="input">
                        </x-field>
                        <x-field name="position" label="Jabatan / profesi" x-show="type !== 'mitra'">
                            <input id="position" type="text" name="position" value="{{ old('position') }}" class="input">
                        </x-field>
                        <x-field name="expertise" required x-show="type !== 'mitra'" class="sm:col-span-2" help="Pisahkan dengan koma, contoh: Pemasaran digital, Keuangan UMKM, Ekspor">
                            <label for="expertise" class="label"><span x-text="type === 'mentor' ? 'Bidang keahlian' : 'Keterampilan yang bisa dibagikan'"></span> <span class="text-brick-500">*</span></label>
                            <input id="expertise" type="text" name="expertise" value="{{ old('expertise') }}" class="input">
                        </x-field>
                        <x-field name="website" label="Situs web" x-show="type === 'mitra'" x-cloak class="sm:col-span-2">
                            <input id="website" type="url" name="website" value="{{ old('website') }}" class="input" placeholder="https://">
                        </x-field>
                        <x-field name="contribution_offer" required class="sm:col-span-2">
                            <label for="contribution_offer" class="label">
                                <span x-text="{ mentor: 'Bentuk mentoring yang bisa Anda berikan', relawan: 'Kegiatan yang ingin Anda bantu', mitra: 'Bentuk dukungan yang ditawarkan' }[type]"></span>
                                <span class="text-brick-500">*</span>
                            </label>
                            <textarea id="contribution_offer" name="contribution_offer" rows="3" required class="input" :placeholder="{ mentor: 'Contoh: 2 sesi mentoring per bulan, mengisi kelas bootcamp pemasaran', relawan: 'Contoh: piket penerimaan tamu akhir pekan, pendampingan pasien', mitra: 'Contoh: sponsor 2 kamar per tahun, pelatihan karyawan, peluang magang' }[type]">{{ old('contribution_offer') }}</textarea>
                        </x-field>
                        <x-field name="availability" label="Ketersediaan waktu" x-show="type !== 'mitra'">
                            <input id="availability" type="text" name="availability" value="{{ old('availability') }}" class="input" placeholder="Sabtu pagi, online malam hari…">
                        </x-field>
                        <x-field name="photo" help="Opsional, JPG/PNG maks. 2 MB">
                            <label for="photo" class="label" x-text="type === 'mitra' ? 'Logo' : 'Foto profil'"></label>
                            <input id="photo" type="file" name="photo" accept="image/*" class="input-file">
                        </x-field>
                        <x-field name="bio" label="Profil singkat" class="sm:col-span-2">
                            <textarea id="bio" name="bio" rows="3" class="input">{{ old('bio') }}</textarea>
                        </x-field>
                    </div>

                    <div class="space-y-3 rounded-2xl bg-cream-100 p-5">
                        <label class="flex items-start gap-3 text-sm text-navy-600">
                            <input type="checkbox" name="is_public" value="1" class="checkbox mt-0.5" @checked(old('is_public', true))>
                            <span>Tampilkan nama, <span x-text="type === 'mitra' ? 'logo' : 'foto'"></span>, dan bidang saya di halaman Jejaring website.</span>
                        </label>
                        <label class="flex items-start gap-3 text-sm text-navy-600" x-show="type === 'mentor'">
                            <input type="checkbox" name="share_contact" value="1" class="checkbox mt-0.5" @checked(old('share_contact'))>
                            <span>Izinkan member terverifikasi melihat email & WhatsApp saya.</span>
                        </label>
                        <x-field name="data_consent">
                            <label class="flex items-start gap-3 text-sm text-navy-600">
                                <input type="checkbox" name="data_consent" value="1" class="checkbox mt-0.5" @checked(old('data_consent'))>
                                <span>Saya menyetujui data ini digunakan pengurus Klaten Shelter 89 untuk keperluan koordinasi jejaring. <span class="text-brick-500">*</span></span>
                            </label>
                        </x-field>
                    </div>

                    <button type="submit" class="btn btn-accent btn-lg w-full sm:w-auto"><x-icon name="link" class="h-5 w-5" /> Kirim Pendaftaran</button>
                </div>
            </form>
        </div>
    </section>
@endsection
