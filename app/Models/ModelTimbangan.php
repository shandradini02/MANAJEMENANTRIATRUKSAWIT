<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModelTimbangan extends Model
{
    use HasFactory;

    protected $table = 'timbangans';

    protected $fillable = [
        'antrian_id',
        'berat_masuk',
        'berat_keluar',
        'berat_bersih',
        'tanggal_timbang',
        'jam_timbang',
        'petugas_id',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_timbang' => 'date',
        'berat_masuk' => 'decimal:2',
        'berat_keluar' => 'decimal:2',
        'berat_bersih' => 'decimal:2',
    ];

    /**
     * Relasi ke antrian.
     */
    public function antrian()
    {
        return $this->belongsTo(
            ModelAntrian::class,
            'antrian_id'
        );
    }

    /**
     * Relasi ke petugas/user.
     */
    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'petugas_id'
        );
    }
}
