<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lansia extends Model
{
    protected $table = 'lansias';

    protected $primaryKey = 'id_lansia';

    public $timestamps = false;

    protected $fillable = [
        'id_pemeriksaan',
        'lingkar_perut',
        'kolesterol',
        'gula_darah',
    ];

    public function pemeriksaan(): BelongsTo
    {
        return $this->belongsTo(Pemeriksaan::class, 'id_pemeriksaan', 'id_pemeriksaan');
    }
}
