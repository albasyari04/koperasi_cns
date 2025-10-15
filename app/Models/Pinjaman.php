<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pinjaman extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'anggota_id',
        'kode_pinjaman',
        'jumlah_pinjaman',
        'bunga',
        'tenor',
        'angsuran_per_bulan',
        'total_pinjaman',
        'tujuan_pinjaman',
        'status',
        'tanggal_pengajuan',
        'tanggal_disahkan',
        'tanggal_jatuh_tempo',
        'disetujui_oleh',
        'catatan_admin',
        'dokumen_pendukung',
        'penjamin',
        'kontak_penjamin',
    ];

    protected $casts = [
        'jumlah_pinjaman' => 'decimal:2',
        'bunga' => 'decimal:2',
        'angsuran_per_bulan' => 'decimal:2',
        'total_pinjaman' => 'decimal:2',
        'tanggal_pengajuan' => 'date',
        'tanggal_disahkan' => 'date',
        'tanggal_jatuh_tempo' => 'date',
    ];

    // Relationships
    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function disetujuiOleh()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function angsuran()
    {
        return $this->hasMany(Angsuran::class);
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function scopePengajuan($query)
    {
        return $query->where('status', 'pengajuan');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    public function scopeLunas($query)
    {
        return $query->where('status', 'lunas');
    }

    // Helper Methods
    public function totalSudahDibayar()
    {
        return $this->angsuran()->where('status', 'lunas')->sum('total_bayar');
    }

    public function sisaPinjaman()
    {
        return $this->total_pinjaman - $this->totalSudahDibayar();
    }

    public function angsuranTerbayar()
    {
        return $this->angsuran()->where('status', 'lunas')->count();
    }

    public function angsuranTertunggak()
    {
        return $this->angsuran()->where('status', 'telat')->count();
    }

    // Events
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($pinjaman) {
            if (empty($pinjaman->kode_pinjaman)) {
                $pinjaman->kode_pinjaman = 'PNJ-' . date('Ymd') . '-' . str_pad(static::count() + 1, 4, '0', STR_PAD_LEFT);
            }
        });

        static::created(function ($pinjaman) {
            // Generate angsuran ketika pinjaman dibuat
            if ($pinjaman->status === 'disetujui') {
                $pinjaman->generateAngsuran();
            }
        });
    }

    public function generateAngsuran()
    {
        $tanggal = $this->tanggal_disahkan ?? now();
        
        for ($i = 1; $i <= $this->tenor; $i++) {
            $this->angsuran()->create([
                'angsuran_ke' => $i,
                'jumlah_angsuran' => $this->angsuran_per_bulan,
                'denda' => 0,
                'total_bayar' => $this->angsuran_per_bulan,
                'tanggal_jatuh_tempo' => $tanggal->copy()->addMonths($i),
                'status' => 'belum_bayar',
            ]);
        }
    }
}