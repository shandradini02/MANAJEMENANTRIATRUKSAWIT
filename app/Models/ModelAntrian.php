<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModelAntrian extends Model
{
    use HasFactory;

    protected $table = 'antrians';

    protected $fillable = [
        'nomor_antrian',
        'sopir_id',
        'truk_id',
        'lokasi_id',
        'tanggal',
        'jam_masuk',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | SOPIR
    |--------------------------------------------------------------------------
    */

    public function sopir()
    {
        return $this->belongsTo(
            ModelSopir::class,
            'sopir_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TRUK
    |--------------------------------------------------------------------------
    */

    public function truk()
    {
        return $this->belongsTo(
            ModelTruk::class,
            'truk_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOKASI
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
    | BONGKAR
    |--------------------------------------------------------------------------
    */

    public function bongkar()
    {
        return $this->hasOne(
            ModelBongkar::class,
            'antrian_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | TIMBANGAN
    |--------------------------------------------------------------------------
    */

    public function timbangan()
    {
        return $this->hasOne(
            ModelTimbangan::class,
            'antrian_id'
        );
    }
}