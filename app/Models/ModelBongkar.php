<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModelBongkar extends Model
{
    use HasFactory;

    protected $table = 'bongkars';

    protected $fillable = [
        'antrian_id',
        'lokasi_id',
        'tanggal_bongkar',
        'jam_mulai',
        'jam_selesai',
        'status',
        'keterangan',
        'petugas_id',
    ];

    protected $casts = [
        'tanggal_bongkar' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI ANTRIAN
    |--------------------------------------------------------------------------
    */

    public function antrian()
    {
        return $this->belongsTo(
            ModelAntrian::class,
            'antrian_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI LOKASI
    |--------------------------------------------------------------------------
    */

    public function lokasi()
    {
        return $this->belongsTo(
            ModelLokasi::class,
            'lokasi_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI PETUGAS
    |--------------------------------------------------------------------------
    */

    public function petugas()
    {
        return $this->belongsTo(
            User::class,
            'petugas_id'
        );
    }
}