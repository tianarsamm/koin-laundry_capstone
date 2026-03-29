<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemasukan extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'nama_pelanggan',
        'total',
        'cuci_karyawan',
        'lipat_pakaian',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total' => 'decimal:2',
        'cuci_karyawan' => 'boolean',
        'lipat_pakaian' => 'boolean',
    ];

    public function layanan()
    {
        return $this->belongsToMany(Layanan::class, 'pemasukan_layanan')
                    ->withPivot('jumlah_koin')
                    ->withTimestamps();
    }

    public function scopeToday($query)
    {
        return $query->whereDate('tanggal', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereYear('tanggal', now()->year)
                     ->whereMonth('tanggal', now()->month);
    }

    public static function totalToday()
    {
        return self::today()->sum('total');
    }

    public static function totalThisMonth()
    {
        return self::thisMonth()->sum('total');
    }
}

