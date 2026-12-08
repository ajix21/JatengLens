<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountAdmin extends Model
{
    protected $fillable = [
        'social_account_id',
        'full_name',
        'photo',
        'alias',
        'nik',
        'no_kk',
        'status',
        'agama',
        'ttl',
        'jenis_kelamin',
        'occupation',
        'alamat',
        'phone',
        'email',
        'affiliation',
        'notes',
    ];

    public function getPhotoUrlAttribute(): ?string
    {
        if (! $this->photo) {
            return null;
        }
        if (preg_match('#^https?://#i', $this->photo) || str_starts_with($this->photo, '/storage/')) {
            return $this->photo;
        }

        return '/storage/' . ltrim($this->photo, '/');
    }

    public function socialAccount(): BelongsTo
    {
        return $this->belongsTo(SocialAccount::class);
    }

    /**
     * Kembalikan jenis kelamin tersimpan, atau deteksi otomatis dari digit tanggal lahir NIK (16 digit).
     */
    public function getResolvedJenisKelaminAttribute(): ?string
    {
        if (! empty($this->jenis_kelamin)) {
            return $this->jenis_kelamin;
        }

        $nik = preg_replace('/\D/', '', (string) ($this->nik ?? ''));
        if (strlen($nik) === 16) {
            $day = (int) substr($nik, 6, 2);
            if ($day >= 41 && $day <= 71) {
                return 'Perempuan';
            }
            if ($day >= 1 && $day <= 31) {
                return 'Laki-laki';
            }
        }

        return null;
    }

    /**
     * Format ringkas data admin untuk kemudahan pelaporan WhatsApp.
     */
    public function toWhatsAppText(): string
    {
        $nama = $this->full_name . ($this->alias ? " (Alias: {$this->alias})" : '');
        $jenisKelamin = $this->resolved_jenis_kelamin;

        $lines = [
            '== Data Admin ==',
            '* NIK: ' . ($this->nik ?: '-'),
            '* No. KK: ' . ($this->no_kk ?: '-'),
            '* Nama: ' . ($nama ?: '-'),
            '* TTL: ' . ($this->ttl ?: '-'),
            '* Jenis Kelamin: ' . ($jenisKelamin ?: '-'),
            '* Agama: ' . ($this->agama ?: '-'),
            '* Status Perkawinan: ' . ($this->status ?: '-'),
            '* Pekerjaan: ' . ($this->occupation ?: '-'),
            '* Alamat: ' . ($this->alamat ?: '-'),
        ];

        return implode("\n", $lines);
    }
}
