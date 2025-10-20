<?php

namespace App\Services;

use App\Models\User;
use App\Models\Anggota;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class NotificationService
{
    /**
     * Kirim notifikasi untuk angsuran mendatang
     */
    public function notifyUpcomingAngsuran(int $daysBefore = 3): int
    {
        $dueDate = Carbon::now()->addDays($daysBefore);
        
        $upcomingAngsuran = Angsuran::with(['pinjaman.anggota.user'])
            ->where('status', 'belum_bayar')
            ->whereDate('tanggal_jatuh_tempo', $dueDate)
            ->get();

        $notificationCount = 0;

        foreach ($upcomingAngsuran as $angsuran) {
            $message = "Pengingat: Angsuran ke-{$angsuran->angsuran_ke} untuk pinjaman {$angsuran->pinjaman->kode_pinjaman} jatuh tempo pada {$angsuran->tanggal_jatuh_tempo->format('d/m/Y')}. Jumlah: Rp " . number_format($angsuran->jumlah_angsuran, 0, ',', '.');
            
            $this->createNotification(
                $angsuran->pinjaman->anggota->user_id,
                'Pengingat Angsuran',
                $message,
                'info',
                'pinjaman',
                $angsuran->pinjaman_id
            );

            $notificationCount++;
        }

        return $notificationCount;
    }

    /**
     * Kirim notifikasi untuk angsuran terlambat
     */
    public function notifyOverdueAngsuran(): int
    {
        $overdueAngsuran = Angsuran::with(['pinjaman.anggota.user'])
            ->where('status', 'belum_bayar')
            ->where('tanggal_jatuh_tempo', '<', Carbon::now())
            ->get();

        $notificationCount = 0;

        foreach ($overdueAngsuran as $angsuran) {
            $daysLate = Carbon::now()->diffInDays($angsuran->tanggal_jatuh_tempo);
            $denda = $angsuran->hitungDenda();
            
            $message = "Peringatan: Angsuran ke-{$angsuran->angsuran_ke} untuk pinjaman {$angsuran->pinjaman->kode_pinjaman} terlambat {$daysLate} hari. Denda: Rp " . number_format($denda, 0, ',', '.') . ". Total yang harus dibayar: Rp " . number_format($angsuran->jumlah_angsuran + $denda, 0, ',', '.');

            $this->createNotification(
                $angsuran->pinjaman->anggota->user_id,
                'Angsuran Terlambat',
                $message,
                'warning',
                'pinjaman',
                $angsuran->pinjaman_id
            );

            $notificationCount++;
        }

        return $notificationCount;
    }

    /**
     * Kirim notifikasi untuk pinjaman disetujui
     */
    public function notifyLoanApproval(Pinjaman $pinjaman): void
    {
        $message = "Selamat! Pinjaman Anda dengan kode {$pinjaman->kode_pinjaman} telah disetujui. Jumlah pinjaman: Rp " . number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') . ". Silakan cek detail pinjaman untuk informasi lebih lanjut.";

        $this->createNotification(
            $pinjaman->anggota->user_id,
            'Pinjaman Disetujui',
            $message,
            'success',
            'pinjaman',
            $pinjaman->id
        );
    }

    /**
     * Kirim notifikasi untuk pinjaman ditolak
     */
    public function notifyLoanRejection(Pinjaman $pinjaman, string $alasan): void
    {
        $message = "Maaf, pinjaman Anda dengan kode {$pinjaman->kode_pinjaman} tidak dapat disetujui. Alasan: {$alasan}. Silakan hubungi admin untuk informasi lebih lanjut.";

        $this->createNotification(
            $pinjaman->anggota->user_id,
            'Pinjaman Ditolak',
            $message,
            'error',
            'pinjaman',
            $pinjaman->id
        );
    }

    /**
     * Kirim notifikasi untuk simpanan disetujui
     */
    public function notifySavingsApproval($simpanan): void
    {
        $message = "Simpanan {$simpanan->jenis_simpanan} Anda sebesar Rp " . number_format($simpanan->jumlah, 0, ',', '.') . " telah disetujui dan berhasil dicatat.";

        $this->createNotification(
            $simpanan->anggota->user_id,
            'Simpanan Disetujui',
            $message,
            'success',
            'simpanan',
            $simpanan->id
        );
    }

    /**
     * Kirim notifikasi untuk simpanan ditolak
     */
    public function notifySavingsRejection($simpanan, string $alasan): void
    {
        $message = "Simpanan {$simpanan->jenis_simpanan} Anda sebesar Rp " . number_format($simpanan->jumlah, 0, ',', '.') . " tidak dapat disetujui. Alasan: {$alasan}.";

        $this->createNotification(
            $simpanan->anggota->user_id,
            'Simpanan Ditolak',
            $message,
            'error',
            'simpanan',
            $simpanan->id
        );
    }

    /**
     * Buat notifikasi di database
     */
    private function createNotification(
        int $userId, 
        string $title, 
        string $message, 
        string $type = 'info', 
        string $category = 'general', 
        ?int $referenceId = null
    ): void {
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'category' => $category,
            'reference_id' => $referenceId,
            'is_read' => false,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Get notifikasi untuk user
     */
    public function getUserNotifications(int $userId, int $limit = 10)
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Tandai notifikasi sebagai sudah dibaca
     */
    public function markAsRead(int $notificationId): bool
    {
        return DB::table('notifications')
            ->where('id', $notificationId)
            ->update(['is_read' => true, 'updated_at' => Carbon::now()]) > 0;
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca
     */
    public function markAllAsRead(int $userId): bool
    {
        return DB::table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'updated_at' => Carbon::now()]) > 0;
    }

    /**
     * Hapus notifikasi lama (lebih dari 30 hari)
     */
    public function cleanupOldNotifications(int $days = 30): int
    {
        $cutoffDate = Carbon::now()->subDays($days);

        return DB::table('notifications')
            ->where('created_at', '<', $cutoffDate)
            ->delete();
    }

    /**
     * Get statistik notifikasi
     */
    public function getNotificationStats(int $userId): array
    {
        $total = DB::table('notifications')
            ->where('user_id', $userId)
            ->count();

        $unread = DB::table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        $recent = DB::table('notifications')
            ->where('user_id', $userId)
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->count();

        return [
            'total' => $total,
            'unread' => $unread,
            'recent' => $recent,
            'read_percentage' => $total > 0 ? (($total - $unread) / $total) * 100 : 0
        ];
    }

    /**
     * Kirim notifikasi broadcast ke semua user
     */
    public function broadcastNotification(string $title, string $message, string $type = 'info'): int
    {
        $users = User::all();
        $sentCount = 0;

        foreach ($users as $user) {
            $this->createNotification(
                $user->id,
                $title,
                $message,
                $type,
                'broadcast'
            );
            $sentCount++;
        }

        return $sentCount;
    }

    /**
     * Kirim notifikasi untuk event sistem
     */
    public function systemNotification(string $message, string $type = 'info'): void
    {
        $admins = User::whereHas('roles', function($query) {
            $query->where('name', 'admin');
        })->get();

        foreach ($admins as $admin) {
            $this->createNotification(
                $admin->id,
                'System Notification',
                $message,
                $type,
                'system'
            );
        }
    }
}