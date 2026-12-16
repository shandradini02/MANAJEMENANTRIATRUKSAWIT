<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModelSopir extends Model
{
    use HasFactory;

    protected $table = 'sopirs';

    protected $fillable = [
        'nik',
        'nama',
        'no_hp',
        'alamat',
        'foto',
        'status',
    ];

    /**
     * Relasi ke truk.
     */
    public function truks()
    {
        return $this->hasMany(ModelTruk::class, 'sopir_id');
    }

    /**
     * Relasi ke antrian.
     */
    public function antrians()
    {
        return $this->hasMany(ModelAntrian::class, 'sopir_id');
    }
}
