<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Angsuran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'pinjaman_id',
        'angsuran_ke',
        'jumlah_angsuran',
        'denda',
        'total_bayar',
        'tanggal_jatuh_tempo',
        'tanggal_bayar',
        'status',
        'kode_transaksi',
        'keterangan',
        'metode_bayar',
        'bukti_bayar',
        'diterima_oleh',
    ];

    protected $casts = [
        'jumlah_angsuran' => 'decimal:2',
        'denda' => 'decimal:2',
        'total_bayar' => 'decimal:2',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_bayar' => 'date',
    ];

    // Relationships
    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class);
    }

    public function diterimaOleh()
    {
        return $this->belongsTo(User::class, 'diterima_oleh');
    }

    // Scopes
    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    public function scopeBelumBayar($query)
    {
        return $query->where('status', 'belum_bayar');
    }

    public function scopeTelat($query)
    {
        return $query->where('status', 'telat');
    }

    public function scopeJatuhTempo($query, $date = null)
    {
        $date = $date ?? now();
        return $query->where('tanggal_jatuh_tempo', '<=', $date)
                    ->whereIn('status', ['belum_bayar', 'telat']);
    }

    // Helper Methods
    public function isTerlambat()
    {
        return $this->tanggal_jatuh_tempo < now() && $this->status === 'belum_bayar';
    }

    public function hitungDenda()
    {
        if ($this->isTerlambat()) {
            $hari_terlambat = now()->diffInDays($this->tanggal_jatuh_tempo);
            // Contoh: denda 1% per hari
            return $this->jumlah_angsuran * 0.01 * $hari_terlambat;
        }
        return 0;
    }

    // Events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($angsuran) {
            if (empty($angsuran->kode_transaksi)) {
                $angsuran->kode_transaksi = 'ANG-' . date('Ymd') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });

        static::updating(function ($angsuran) {
            if ($angsuran->isDirty('status') && $angsuran->status === 'lunas' && !$angsuran->tanggal_bayar) {
                $angsuran->tanggal_bayar = now();
            }
        });
    }
}