<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaans';

    protected $primaryKey = 'id_pemeriksaan';

    protected $fillable = [
        'id_kunjungan',
        'tgl_pemeriksaan',
        'subjektif',
        'objek',
        'assessment',
        'planning',
        'tinggi_badan',
        'berat_badan',
        'diastolik',
        'sistolik',
        'suhu_tubuh',
        'denyut_nadi',
    ];

    public function kunjungan(): BelongsTo
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan', 'id_kunjungan');
    }

    public function balita(): HasOne
    {
        return $this->hasOne(Balita::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function ibuHamil(): HasOne
    {
        return $this->hasOne(IbuHamil::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }

    public function lansia(): HasOne
    {
        return $this->hasOne(Lansia::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }
}
