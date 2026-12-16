<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ModelLokasi extends Model
{
    use HasFactory;

    protected $table = 'lokasis';

    protected $fillable = [
        'nama_lokasi',
        'alamat',
        'keterangan',
        'status',
    ];

    public function bongkars()
    {
        return $this->hasMany(
            ModelBongkar::class,
            'lokasi_id'
        );
    }

    public function antrians()
    {
        return $this->hasMany(
            ModelAntrian::class,
            'lokasi_id'
        );
    }
}
