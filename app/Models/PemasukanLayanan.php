<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PemasukanLayanan extends Model
{
    use HasFactory;

    protected $table = 'pemasukan_layanan';

    protected $fillable = [
        'pemasukan_id',
        'layanan_id',
        'jumlah_koin',
    ];

    protected $casts = [
        'jumlah_koin' => 'integer',
    ];

    public function pemasukan()
    {
        return $this->belongsTo(Pemasukan::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
}

