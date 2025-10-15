<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriTransaksi extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_kategori',
        'nama_kategori',
        'jenis',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    // Scopes
    public function scopePemasukan($query)
    {
        return $query->where('jenis', 'pemasukan');
    }

    public function scopePengeluaran($query)
    {
        return $query->where('jenis', 'pengeluaran');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    // Events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($kategori) {
            if (empty($kategori->kode_kategori)) {
                $prefix = $kategori->jenis === 'pemasukan' ? 'IN-' : 'OUT-';
                $kategori->kode_kategori = $prefix . strtoupper(substr($kategori->nama_kategori, 0, 3)) . '-' . str_pad(static::count() + 1, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}