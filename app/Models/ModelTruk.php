<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModelTruk extends Model
{
    use HasFactory;

    protected $table = 'truks';

    protected $fillable = [
        'nomor_polisi',
        'nomor_lambung',
        'jenis_truk',
        'kapasitas',
        'sopir_id',
        'status',
    ];

    protected $casts = [
        'kapasitas' => 'decimal:2',
    ];

    /**
     * Relasi ke sopir.
     */
    public function sopir()
    {
        return $this->belongsTo(
            ModelSopir::class,
            'sopir_id'
        );
    }

    /**
     * Relasi ke antrian.
     */
    public function antrians()
    {
        return $this->hasMany(
            ModelAntrian::class,
            'truk_id'
        );
    }
}
