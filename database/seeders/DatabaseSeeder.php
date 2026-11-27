<?php

namespace Database\Seeders;

use App\Models\Bootcamp;
use App\Models\NetworkProfile;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([...User::ADMIN_ROLES, 'member'] as $role) {
            Role::findOrCreate($role, 'web');
        }

        $accounts = [
            ['admin@klaten89.com', 'Super Admin', 'super_admin'],
            ['pembina@klaten89.com', 'Dewan Pembina', 'pembina'],
            ['eksekutif@klaten89.com', 'Direktur Eksekutif', 'eksekutif'],
            ['singgah@klaten89.com', 'Staf Rumah Singgah', 'staff_singgah'],
            ['vo@klaten89.com', 'Staf Virtual Office & Coworking', 'staff_vo_coworking'],
            ['bootcamp@klaten89.com', 'Staf Business Development', 'staff_bootcamp'],
            ['keuangan@klaten89.com', 'Staf Keuangan', 'staff_keuangan'],
        ];

        foreach ($accounts as [$email, $name, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password'), 'is_active' => true, 'email_verified_at' => now()],
            );
            $user->syncRoles([$role]);
        }

        $member = User::firstOrCreate(
            ['email' => 'member@klaten89.com'],
            ['name' => 'Budi Santoso', 'phone' => '081234567890', 'password' => Hash::make('password'), 'is_active' => true, 'email_verified_at' => now()],
        );
        $member->syncRoles(['member']);
        $member->member()->firstOrCreate([], [
            'nik' => '3310010101900001',
            'full_name' => 'Budi Santoso',
            'phone' => '081234567890',
            'origin_city' => 'Klaten',
            'current_city' => 'Jakarta Selatan',
            'occupation' => 'Pelaku UMKM',
            'member_type' => 'umkm',
            'status' => 'active',
            'joined_at' => today(),
            'data_consent_at' => now(),
        ]);

        $rooms = [
            ['room_number' => 'A-01', 'name' => 'Kamar Single A1', 'type' => 'single', 'capacity' => 1, 'price_per_night' => 100000, 'price_per_month' => 1500000, 'floor' => 1, 'facilities' => 'AC, Wifi, Lemari, Kasur Single'],
            ['room_number' => 'A-02', 'name' => 'Kamar Single A2', 'type' => 'single', 'capacity' => 1, 'price_per_night' => 100000, 'price_per_month' => 1500000, 'floor' => 1, 'facilities' => 'AC, Wifi, Lemari, Kasur Single'],
            ['room_number' => 'B-01', 'name' => 'Kamar Double B1', 'type' => 'double', 'capacity' => 2, 'price_per_night' => 150000, 'price_per_month' => 2500000, 'floor' => 2, 'facilities' => 'AC, Wifi, Lemari, Kasur Double'],
            ['room_number' => 'C-01', 'name' => 'Asrama Putra C1', 'type' => 'shared', 'capacity' => 6, 'price_per_night' => 60000, 'price_per_month' => 800000, 'floor' => 1, 'facilities' => 'Kipas Angin, Wifi, Loker, Kasur Susun'],
            ['room_number' => 'C-02', 'name' => 'Asrama Putri C2', 'type' => 'shared', 'capacity' => 6, 'price_per_night' => 60000, 'price_per_month' => 800000, 'floor' => 2, 'facilities' => 'Kipas Angin, Wifi, Loker, Kasur Susun'],
            ['room_number' => 'D-01', 'name' => 'Kamar Keluarga D1', 'type' => 'family', 'capacity' => 4, 'price_per_night' => 200000, 'price_per_month' => 3500000, 'floor' => 2, 'facilities' => 'AC, Wifi, 2 Kasur, Kamar Mandi Dalam'],
        ];

        foreach ($rooms as $room) {
            Room::firstOrCreate(['room_number' => $room['room_number']], [...$room, 'status' => 'available', 'is_active' => true]);
        }

        Bootcamp::firstOrCreate(
            ['slug' => 'bisnis-digital-untuk-umkm'],
            [
                'title' => 'Bisnis Digital untuk UMKM',
                'description' => 'Pelatihan praktis membangun bisnis digital untuk pelaku UMKM warga Klaten di Jakarta: dari foto produk, marketplace, hingga pencatatan keuangan sederhana.',
                'category' => 'bisnis',
                'mentor_name' => 'Hendra Wijaya',
                'mentor_bio' => 'Praktisi e-commerce & pendamping UMKM sejak 2015',
                'start_date' => now()->addMonth()->startOfMonth(),
                'end_date' => now()->addMonth()->startOfMonth()->addDays(2),
                'start_time' => '08:00:00',
                'end_time' => '17:00:00',
                'format' => 'offline',
                'location' => 'Klaten Shelter 89, Jakarta',
                'max_participants' => 30,
                'is_free' => true,
                'fee' => 0,
                'status' => 'open',
                'syllabus' => "Memetakan model bisnis\nFoto produk dengan ponsel\nBerjualan di marketplace\nPencatatan keuangan sederhana",
                'requirements' => 'Membawa laptop atau ponsel, punya usaha/ide usaha.',
            ]
        );

        $networkSamples = [
            ['type' => 'mentor', 'name' => 'Hendra Wijaya', 'organization' => 'Praktisi e-commerce', 'position' => 'Pendamping UMKM', 'expertise' => 'Marketplace, Foto produk, Pemasaran digital', 'availability' => 'Sabtu pagi / online malam', 'contribution_offer' => 'Mengisi bootcamp bisnis digital & 2 sesi mentoring per bulan.', 'share_contact' => true],
            ['type' => 'relawan', 'name' => 'Sri Lestari', 'organization' => 'Perawat', 'expertise' => 'Pendampingan pasien, Pertolongan pertama', 'availability' => 'Akhir pekan', 'contribution_offer' => 'Mendampingi penghuni yang berobat ke rumah sakit rujukan.'],
            ['type' => 'mitra', 'name' => 'Paguyuban Warga Klaten Jakarta (contoh)', 'contact_person' => 'Bapak Sekretaris', 'partner_category' => 'komunitas', 'contribution_offer' => 'Jejaring anggota paguyuban & kegiatan sosial bersama.'],
        ];

        foreach ($networkSamples as $sample) {
            NetworkProfile::firstOrCreate(
                ['type' => $sample['type'], 'name' => $sample['name']],
                [...$sample, 'status' => 'active', 'is_public' => true, 'joined_at' => today(), 'notes' => 'Data contoh dari seeder — ganti dengan data sebenarnya.'],
            );
        }

        $this->command->info('Database seeder selesai. Semua akun demo memakai kata sandi: password');
        $this->command->table(['Email', 'Peran'], [
            ...array_map(fn (array $account): array => [$account[0], User::ROLE_LABELS[$account[2]]], $accounts),
            ['member@klaten89.com', 'Member (terverifikasi)'],
        ]);
    }
}
