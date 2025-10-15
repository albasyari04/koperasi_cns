<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Simpanan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'anggota_id',
        'jenis_simpanan',
        'jumlah',
        'tanggal',
        'kode_transaksi',
        'status',
        'keterangan',
        'approved_by',
        'approved_at',
        'metode_bayar',
        'bukti_bayar',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'approved_at' => 'datetime',
        'jumlah' => 'decimal:2',
    ];

    // Relationships
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopePokok($query)
    {
        return $query->where('jenis_simpanan', 'pokok');
    }

    public function scopeWajib($query)
    {
        return $query->where('jenis_simpanan', 'wajib');
    }

    public function scopeSukarela($query)
    {
        return $query->where('jenis_simpanan', 'sukarela');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($simpanan) {
            if (empty($simpanan->kode_transaksi)) {
                $simpanan->kode_transaksi = 'SMP-' . date('Ymd') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}