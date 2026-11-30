<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    public const TYPE_PEMDA = 'pemda';

    public const TYPE_VERTIKAL = 'vertikal';

    public const TYPE_MITRA = 'mitra';

    /**
     * Daftar nilai tipe lama & baru yang termasuk Pemerintah Daerah Kab. Konawe.
     */
    public const PEMDA_TYPES = [
        self::TYPE_PEMDA,
        'dinas',
        'badan',
        'kecamatan',
        'sekretariat',
        'satpol_pp',
        'inspektorat',
        'puskesmas',
        'kelurahan',
        'opd',
    ];

    public const TYPE_OPTIONS = [
        self::TYPE_PEMDA => 'Pemerintah Daerah Kab. Konawe (Dinas / Badan / Kecamatan)',
        self::TYPE_VERTIKAL => 'Instansi Vertikal (Kemenag, Pengadilan, Kepolisian)',
        self::TYPE_MITRA => 'Organisasi / Lembaga Masyarakat Mitra KLA',
    ];

    protected $fillable = [
        'type',
        'code',
        'name',
        'address',
        'phone',
        'email',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function isPemdaType(?string $type): bool
    {
        if ($type === null || $type === '') {
            return true;
        }

        return in_array(strtolower($type), self::PEMDA_TYPES, true);
    }

    public static function normalizeType(?string $type): string
    {
        if (self::isPemdaType($type)) {
            return self::TYPE_PEMDA;
        }

        $lower = strtolower((string) $type);

        if ($lower === self::TYPE_VERTIKAL) {
            return self::TYPE_VERTIKAL;
        }

        if ($lower === self::TYPE_MITRA || $lower === 'lsm') {
            return self::TYPE_MITRA;
        }

        return self::TYPE_MITRA;
    }

    public static function getTypeLabel(?string $type): string
    {
        return match (self::normalizeType($type)) {
            self::TYPE_PEMDA => 'Pemda Konawe',
            self::TYPE_VERTIKAL => 'Instansi Vertikal',
            self::TYPE_MITRA => 'Mitra KLA',
        };
    }

    /**
     * Get users belonging to this organization.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get services provided by this organization.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    /**
     * Get facilities managed by this organization.
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class);
    }
}
