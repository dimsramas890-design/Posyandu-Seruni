<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kunjungan extends Model
{
    public const POLI_BALITA = 'Balita';

    public const POLI_IBU_HAMIL = 'Ibu Hamil';

    public const POLI_LANSIA = 'Lansia';

    public const STATUS_MENUNGGU_PENGUKURAN = 'Menunggu Pengukuran';

    public const STATUS_SEDANG_DIUKUR = 'Sedang Diukur';

    public const STATUS_MENUNGGU_BIDAN = 'Menunggu Bidan';

    public const STATUS_SEDANG_DITINJAU = 'Sedang Ditinjau';

    public const STATUS_SELESAI = 'Selesai';

    public const STATUS_BATAL = 'Batal';

    protected $table = 'kunjungans';

    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'id_pasien',
        'tgl_kunjungan',
        'poli',
        'no_antrian',
        'status',
    ];

    public function pasien(): BelongsTo
    {
        return $this->belongsTo(Pasien::class, 'id_pasien', 'id_pasien');
    }

    public function pemeriksaan(): HasOne
    {
        return $this->hasOne(Pemeriksaan::class, 'id_kunjungan', 'id_kunjungan');
    }
}
