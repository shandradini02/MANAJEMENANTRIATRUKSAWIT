<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Antrian extends Model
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

    // Relasi ke Sopir
    public function sopir()
    {
        return $this->belongsTo(ModelSopir::class, 'sopir_id');
    }

    // Relasi ke Truk
    public function truk()
    {
        return $this->belongsTo(ModelTruk::class, 'truk_id');
    }

    // Relasi ke Lokasi
    public function lokasi()
    {
        return $this->belongsTo(ModelLokasi::class, 'lokasi_id');
    }

    // Relasi ke Timbangan
    public function timbangan()
    {
        return $this->hasOne(ModelTimbangan::class, 'antrian_id', 'id');
    }

    // Relasi ke Bongkar
    public function bongkar()
    {
        return $this->hasOne(ModelBongkar::class, 'antrian_id', 'id');
    }
}