<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Anggota extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kode_anggota',
        'user_id',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'status_perkawinan',
        'pekerjaan',
        'alamat_ktp',
        'alamat_domisili',
        'nama_ibu_kandung',
        'referensi',
        'status_anggota',
        'tanggal_daftar',
        'catatan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_daftar' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function simpanan()
    {
        return $this->hasMany(Simpanan::class);
    }

    public function pinjaman()
    {
        return $this->hasMany(Pinjaman::class);
    }

    public function transaksi()
    {
        return $this->hasManyThrough(Transaksi::class, User::class);
    }

    // Scopes
    public function scopeAktif($query)
    {
        return $query->where('status_anggota', 'aktif');
    }

    public function scopeNonAktif($query)
    {
        return $query->where('status_anggota', 'non-aktif');
    }

    // Helper Methods
    public function totalSimpanan()
    {
        return $this->simpanan()->where('status', 'disetujui')->sum('jumlah');
    }

    public function totalPinjamanAktif()
    {
        return $this->pinjaman()->where('status', 'aktif')->sum('jumlah_pinjaman');
    }

    public function getUmurAttribute()
    {
        return $this->tanggal_lahir()->age;
    }

}