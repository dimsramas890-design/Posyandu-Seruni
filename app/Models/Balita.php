<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Balita extends Model
{
    protected $table = 'balitas';

    protected $primaryKey = 'id_balita';

    public $timestamps = false;

    protected $fillable = [
        'id_pemeriksaan',
        'lingkar_kepala',
        'panjang_badan',
    ];

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }
}
