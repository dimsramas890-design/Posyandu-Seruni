<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IbuHamil extends Model
{
    protected $table = 'ibu_hamils';

    protected $primaryKey = 'id_ibu_hamil';

    public $timestamps = false;

    protected $fillable = [
        'id_pemeriksaan',
        'lingkar_lengan_atas',
        'usia_kehamilan',
        'tinggi_fundus_uteri',
        'denyut_jantung_janin',
        'HPHT',
        'HPL',
    ];

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }
}
