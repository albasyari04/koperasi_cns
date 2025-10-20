<?php

namespace App\Http\Traits;

use Illuminate\Support\Str;

trait GenerateKode
{
    /**
     * Generate kode anggota
     *
     * @return string
     */
    public function generateKodeAnggota(): string
    {
        $prefix = 'AGT';
        $date = date('Ymd');
        $lastAnggota = $this->getLastRecord('anggota', 'kode_anggota', $prefix . '-' . $date . '-');

        $number = $lastAnggota ? intval(substr($lastAnggota, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode pinjaman
     *
     * @return string
     */
    public function generateKodePinjaman(): string
    {
        $prefix = 'PNJ';
        $date = date('Ymd');
        $lastPinjaman = $this->getLastRecord('pinjaman', 'kode_pinjaman', $prefix . '-' . $date . '-');

        $number = $lastPinjaman ? intval(substr($lastPinjaman, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode simpanan
     *
     * @return string
     */
    public function generateKodeSimpanan(): string
    {
        $prefix = 'SMP';
        $date = date('Ymd');
        $lastSimpanan = $this->getLastRecord('simpanan', 'kode_transaksi', $prefix . '-' . $date . '-');

        $number = $lastSimpanan ? intval(substr($lastSimpanan, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode transaksi pemasukan
     *
     * @return string
     */
    public function generateKodeTransaksiPemasukan(): string
    {
        $prefix = 'IN';
        $date = date('Ymd');
        $lastTransaksi = $this->getLastRecord('transaksi', 'kode_transaksi', $prefix . '-' . $date . '-');

        $number = $lastTransaksi ? intval(substr($lastTransaksi, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode transaksi pengeluaran
     *
     * @return string
     */
    public function generateKodeTransaksiPengeluaran(): string
    {
        $prefix = 'OUT';
        $date = date('Ymd');
        $lastTransaksi = $this->getLastRecord('transaksi', 'kode_transaksi', $prefix . '-' . $date . '-');

        $number = $lastTransaksi ? intval(substr($lastTransaksi, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode angsuran
     *
     * @return string
     */
    public function generateKodeAngsuran(): string
    {
        $prefix = 'ANG';
        $date = date('Ymd');
        $lastAngsuran = $this->getLastRecord('angsuran', 'kode_transaksi', $prefix . '-' . $date . '-');

        $number = $lastAngsuran ? intval(substr($lastAngsuran, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode kategori transaksi
     *
     * @param string $jenis
     * @return string
     */
    public function generateKodeKategoriTransaksi(string $jenis): string
    {
        $prefix = strtoupper(substr($jenis, 0, 2));
        $lastKategori = $this->getLastRecord('kategori_transaksi', 'kode_kategori', $prefix . '-');

        $number = $lastKategori ? intval(substr($lastKategori, -3)) + 1 : 1;

        return $prefix . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode backup
     *
     * @return string
     */
    public function generateKodeBackup(): string
    {
        $prefix = 'BKP';
        $date = date('Ymd');
        $lastBackup = $this->getLastRecord('backups', 'file_name', $prefix . '-' . $date . '-');

        $number = $lastBackup ? intval(substr($lastBackup, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode activity log
     *
     * @return string
     */
    public function generateKodeActivityLog(): string
    {
        $prefix = 'LOG';
        $date = date('Ymd');
        $lastLog = $this->getLastRecord('activity_logs', 'log_name', $prefix . '-' . $date . '-');

        $number = $lastLog ? intval(substr($lastLog, -4)) + 1 : 1;

        return $prefix . '-' . $date . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate kode pengaturan
     *
     * @return string
     */
    public function generateKodePengaturan(): string
    {
        $prefix = 'SET';
        $lastSetting = $this->getLastRecord('pengaturan', 'key', $prefix . '-');

        $number = $lastSetting ? intval(substr($lastSetting, -3)) + 1 : 1;

        return $prefix . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Get last record from database
     *
     * @param string $table
     * @param string $column
     * @param string $prefix
     * @return string|null
     */
    private function getLastRecord(string $table, string $column, string $prefix): ?string
    {
        return \Illuminate\Support\Facades\DB::table($table)
            ->where($column, 'like', $prefix . '%')
            ->orderBy($column, 'desc')
            ->value($column);
    }

    /**
     * Generate random kode
     *
     * @param int $length
     * @param string $prefix
     * @return string
     */
    public function generateRandomKode(int $length = 8, string $prefix = ''): string
    {
        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';

        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $prefix . $randomString;
    }

    /**
     * Generate UUID
     *
     * @return string
     */
    public function generateUUID(): string
    {
        return (string) Str::uuid();
    }

    /**
     * Generate slug from text
     *
     * @param string $text
     * @return string
     */
    public function generateSlug(string $text): string
    {
        return Str::slug($text);
    }
}
