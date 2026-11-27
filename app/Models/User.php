<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    /**
     * Roles that may enter the admin panel.
     *
     * @var list<string>
     */
    public const ADMIN_ROLES = [
        'super_admin',
        'eksekutif',
        'pembina',
        'staff_singgah',
        'staff_vo_coworking',
        'staff_bootcamp',
        'staff_keuangan',
    ];

    /**
     * Human readable role names, following the organisation chart in the proposal.
     *
     * @var array<string, string>
     */
    public const ROLE_LABELS = [
        'super_admin' => 'Super Admin',
        'eksekutif' => 'Eksekutif',
        'pembina' => 'Pembina',
        'staff_singgah' => 'Rumah Singgah & Pelayanan Anggota',
        'staff_vo_coworking' => 'Virtual Office & Coworking',
        'staff_bootcamp' => 'Business Development & Innovation',
        'staff_keuangan' => 'Keuangan, Fundraising & Partnership',
        'member' => 'Member',
    ];

    /**
     * Which roles may work in each division of the admin panel.
     *
     * @var array<string, list<string>>
     */
    public const DIVISION_ROLES = [
        'singgah' => ['super_admin', 'eksekutif', 'staff_singgah'],
        'produktif' => ['super_admin', 'eksekutif', 'staff_vo_coworking'],
        'bootcamp' => ['super_admin', 'eksekutif', 'staff_bootcamp'],
        'keuangan' => ['super_admin', 'eksekutif', 'staff_keuangan'],
        'jejaring' => ['super_admin', 'eksekutif', 'staff_bootcamp', 'staff_keuangan'],
        'pengawasan' => ['super_admin', 'eksekutif', 'pembina', 'staff_keuangan'],
        'pelayanan' => ['super_admin', 'eksekutif', 'staff_singgah', 'staff_vo_coworking', 'staff_bootcamp', 'staff_keuangan'],
        'approver' => ['super_admin', 'eksekutif'],
    ];

    /**
     * Mirror the column default so freshly created instances count as active.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_active' => true,
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Pipe-separated role list for the `role:` route middleware.
     */
    public static function rolesFor(string $division): string
    {
        return implode('|', self::DIVISION_ROLES[$division]);
    }

    public function member(): HasOne
    {
        return $this->hasOne(Member::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function virtualOffices(): HasMany
    {
        return $this->hasMany(VirtualOffice::class);
    }

    public function coworkingReservations(): HasMany
    {
        return $this->hasMany(CoworkingReservation::class);
    }

    public function bootcampRegistrations(): HasMany
    {
        return $this->hasMany(BootcampRegistration::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function networkProfiles(): HasMany
    {
        return $this->hasMany(NetworkProfile::class);
    }

    public function mentoringSessions(): HasMany
    {
        return $this->hasMany(MentoringSession::class);
    }

    public function isMember(): bool
    {
        return $this->member()->where('status', 'active')->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(self::ADMIN_ROLES);
    }

    public function canAccess(string $division): bool
    {
        return $this->hasAnyRole(self::DIVISION_ROLES[$division] ?? []);
    }

    public function roleLabel(): string
    {
        $role = $this->getRoleNames()->first();

        return self::ROLE_LABELS[$role] ?? 'Pengguna';
    }

    public function initials(): string
    {
        return collect(explode(' ', trim($this->name)))
            ->filter()
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }
}
