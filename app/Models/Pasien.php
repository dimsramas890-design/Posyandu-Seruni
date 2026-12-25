<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $primaryKey = 'id_pasien';

    protected $fillable = [
        'nama_pasien',
        'nik',
        'jenis_kelamin',
        'tgl_lahir',
        'alamat',
    ];

    public function kunjungans(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'id_pasien', 'id_pasien');
    }

    /**
     * Format usia pasien dalam bahasa Indonesia secara ringkas.
     */
    public function usiaLabel(): string
    {
        if (! $this->tgl_lahir) {
            return '-';
        }

        $birth = Carbon::parse($this->tgl_lahir);
        $now = Carbon::now();

        if ($birth->isFuture()) {
            return '0 bulan';
        }

        $years = (int) $birth->diffInYears($now);
        $months = (int) $birth->copy()->addYears($years)->diffInMonths($now);

        if ($years === 0) {
            return $months . ' bulan';
        }

        if ($years < 5) {
            return $months > 0 ? "{$years} tahun {$months} bulan" : "{$years} tahun";
        }

        return "{$years} tahun";
    }
}
