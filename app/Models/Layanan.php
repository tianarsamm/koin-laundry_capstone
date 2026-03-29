<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'harga_per_kg',
    ];

    protected $casts = [
        'harga_per_kg' => 'decimal:2',
    ];

    public function pemasukans()
    {
        return $this->hasMany(Pemasukan::class, 'layanan_id');
    }

}

