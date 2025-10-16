# Penjelasan Struktur Folder Laravel

Struktur folder yang Anda berikan adalah ekstensi dari struktur proyek Laravel standar, dengan fokus pada organisasi *frontend assets* (JavaScript, CSS) dan *view templates* (Blade files) untuk berbagai bagian aplikasi (admin, user, public, auth).

Berikut adalah penjelasan fungsi dari setiap folder:

## `resources/`
Ini adalah direktori standar Laravel yang digunakan untuk menyimpan aset mentah dan tidak terkompilasi seperti *Blade templates*, *SASS files*, atau *JavaScript*. Aset-aset ini biasanya akan diproses oleh *build tools* seperti Vite atau Laravel Mix.

### `resources/views/`
Direktori ini menampung semua *template UI* aplikasi Anda. Dalam Laravel, *view files* biasanya menggunakan ekstensi `.blade.php`.

#### `resources/views/layouts/`
Folder ini berisi *layout* utama atau *master templates* yang akan digunakan oleh berbagai halaman. Ini membantu dalam menjaga konsistensi desain dan menghindari duplikasi kode.

*   `app.blade.php`: *Layout* umum untuk aplikasi.
*   `admin.blade.php`: *Layout* khusus untuk halaman administrasi.
*   `user.blade.php`: *Layout* khusus untuk halaman pengguna.
*   `public.blade.php`: *Layout* untuk halaman yang dapat diakses publik (tanpa otentikasi).
*   `auth.blade.php`: *Layout* untuk halaman otentikasi (login, register, dll.).

#### `resources/views/components/`
Direktori ini digunakan untuk menyimpan *reusable UI components* (komponen UI yang dapat digunakan kembali) yang dapat disertakan dalam *view* lain. Ini adalah praktik yang baik untuk modularitas dan pemeliharaan kode.

*   **`admin/`**: Komponen khusus untuk bagian admin, seperti `sidebar.blade.php`, `navbar.blade.php`, `card-stats.blade.php`, dan `modal.blade.php`.
*   **`user/`**: Komponen khusus untuk bagian pengguna, seperti `sidebar.blade.php` dan `navbar.blade.php`.
*   **`shared/`**: Komponen yang dapat digunakan di seluruh bagian aplikasi (admin, user, public), seperti `alert.blade.php`, `pagination.blade.php`, `datatable.blade.php`, dan `form-input.blade.php`.
*   **`public/`**: Komponen khusus untuk bagian publik, seperti `header.blade.php`, `footer.blade.php`, dan `navigation.blade.php`.

#### `resources/views/admin/`
Folder ini berisi *view files* khusus untuk antarmuka administrasi. Setiap sub-folder di dalamnya mewakili modul atau fitur tertentu dalam panel admin.

*   **`dashboard/`**: *View* untuk halaman *dashboard* admin.
*   **`anggota/`**: *View* untuk manajemen anggota (daftar, tambah, edit, lihat detail). Sub-folder `partials/` berisi bagian-bagian kecil dari *view* anggota, seperti tab informasi, simpanan, dan pinjaman.
*   **`simpanan/`**: *View* untuk manajemen simpanan (daftar, tambah, jenis simpanan, verifikasi, laporan).
*   **`pinjaman/`**: *View* untuk manajemen pinjaman (daftar, pengajuan, persetujuan, angsuran, pembayaran, menunggak, laporan).
*   **`transaksi/`**: *View* untuk manajemen transaksi (daftar, pemasukan, pengeluaran, buku kas, rekap harian).
*   **`laporan/`**: *View* untuk berbagai laporan (umum, simpanan, pinjaman, kas, laba rugi, neraca). Sub-folder `cetak/` berisi *layout* dan *view* khusus untuk format cetak laporan.
*   **`pengaturan/`**: *View* untuk pengaturan aplikasi (profil, tahun buku, bunga, manajemen user, role, activity log, backup, restore).

#### `resources/views/user/`
Folder ini berisi *view files* khusus untuk antarmuka pengguna (anggota). Setiap sub-folder mewakili modul atau fitur yang dapat diakses oleh pengguna.

*   **`dashboard/`**: *View* untuk halaman *dashboard* pengguna.
*   **`simpanan/`**: *View* untuk melihat riwayat simpanan, detail, dan opsi cetak.
*   **`pinjaman/`**: *View* untuk mengajukan pinjaman, melihat detail, jadwal, pembayaran, riwayat, dan opsi cetak.
*   **`profile/`**: *View* untuk mengelola profil pengguna (lihat, edit, ganti password).

#### `resources/views/public/`
Folder ini berisi *view files* untuk halaman-halaman yang dapat diakses oleh publik tanpa perlu *login*.

*   `home.blade.php`, `tentang.blade.php`, `berita.blade.php`, `kontak.blade.php`, `faq.blade.php`: Halaman-halaman informasi umum.
*   `login.blade.php`, `register.blade.php`: Halaman *login* dan *registrasi* untuk pengguna publik (jika tidak ditangani di `auth/`).
*   **`partials/`**: Bagian-bagian kecil dari *view* publik, seperti *hero section*, *features*, dan *testimonials*.

#### `resources/views/auth/`
Folder ini secara khusus menangani *view* terkait otentikasi, seperti *login* dan *registrasi*. Ini adalah praktik umum di Laravel untuk memisahkan *view* otentikasi.

### `resources/js/`
Direktori ini berisi semua *JavaScript files* aplikasi Anda. Seperti *views*, ini juga dibagi berdasarkan peran pengguna atau fungsionalitas.

*   `app.js`: *Main JavaScript file* yang mungkin menginisialisasi *framework* atau *library* global.
*   **`admin/`**: *JavaScript* khusus untuk fungsionalitas admin (dashboard, anggota, simpanan, pinjaman, charts).
*   **`user/`**: *JavaScript* khusus untuk fungsionalitas pengguna (dashboard, pinjaman, profil).
*   **`public/`**: *JavaScript* khusus untuk fungsionalitas halaman publik (main, contact).

### `resources/css/`
Direktori ini berisi semua *CSS files* atau *preprocessor files* (seperti SASS/LESS) aplikasi Anda. Mirip dengan `js/`, ini juga diorganisir berdasarkan peran.

*   `app.css`: *Main CSS file* yang mungkin mengimpor *stylesheet* lain atau berisi gaya global.
*   **`admin/`**: *CSS* khusus untuk bagian admin (style, sidebar, dashboard).
*   **`user/`**: *CSS* khusus untuk bagian pengguna (style, dashboard).
*   **`public/`**: *CSS* khusus untuk bagian publik (style, responsive).

### `resources/lang/`
Direktori ini berisi *language files* untuk lokalisasi aplikasi Anda. Laravel menggunakan file PHP untuk mendefinisikan *string* terjemahan.

*   **`id/`**: File terjemahan untuk bahasa Indonesia (auth, pagination, passwords, validation).
*   **`en/`**: File terjemahan untuk bahasa Inggris (auth, pagination, passwords, validation).

## Alur Pengerjaan untuk Membuat Tampilan Tersebut

Untuk membuat tampilan dengan struktur folder di atas, berikut adalah alur pengerjaan yang disarankan:

1.  **Inisialisasi Proyek Laravel**: Pastikan Anda memiliki proyek Laravel yang sudah terinstal.

2.  **Buat Struktur Folder dan File**: Gunakan *script* yang akan saya berikan di fase berikutnya untuk membuat semua folder dan *file* kosong sesuai struktur yang diinginkan. Ini akan menghemat waktu dan memastikan konsistensi.

3.  **Konfigurasi Aset (Vite/Laravel Mix)**: Konfigurasi `vite.config.js` (untuk Laravel 9+) atau `webpack.mix.js` (untuk Laravel 8) untuk mengkompilasi *JavaScript* dan *CSS* dari folder `resources/js` dan `resources/css` ke folder `public/`.

    *Contoh konfigurasi Vite (vite.config.js):*
    ```javascript
    import { defineConfig } from 'vite';
    import laravel from 'laravel-vite-plugin';

    export default defineConfig({
        plugins: [
            laravel({
                input: [
                    'resources/css/app.css',
                    'resources/js/app.js',
                    'resources/js/admin/dashboard.js',
                    // ... tambahkan semua file JS dan CSS utama di sini
                ],
                refresh: true,
            }),
        ],
    });
    ```

4.  **Buat *Layout* Utama**: Mulai dengan membuat *layout* dasar di `resources/views/layouts/` (`app.blade.php`, `admin.blade.php`, `user.blade.php`, `public.blade.php`, `auth.blade.php`). Ini akan menjadi kerangka dasar untuk semua halaman Anda.

5.  **Kembangkan Komponen UI**: Buat komponen-komponen yang dapat digunakan kembali di `resources/views/components/`. Ini termasuk *sidebar*, *navbar*, *alerts*, *pagination*, dll. Gunakan *Blade components* atau *Blade includes* untuk mengintegrasikannya ke dalam *layout* dan *view* lainnya.

6.  **Implementasi *View* per Bagian**: Secara bertahap, buat *view files* untuk setiap bagian aplikasi (admin, user, public, auth) sesuai dengan struktur yang telah ditentukan. Pastikan untuk memperluas *layout* yang sesuai (`@extends('layouts.admin')`, `@extends('layouts.user')`, dll.) dan menyertakan komponen yang relevan (`<x-admin.sidebar />` atau `@include('components.admin.sidebar')`).

7.  **Tulis *JavaScript* dan *CSS***: Kembangkan *JavaScript* dan *CSS* yang diperlukan untuk setiap bagian aplikasi di folder `resources/js/` dan `resources/css/`. Pastikan untuk mengimpor atau menyertakan *file-file* ini dengan benar di *layout* atau *view* yang relevan.

8.  **Konfigurasi Rute**: Definisikan rute-rute Laravel di `routes/web.php` atau `routes/admin.php`, `routes/api.php` (jika ada) yang mengarahkan ke *view* yang sesuai.

9.  **Implementasi Logika Bisnis**: Kembangkan *controller*, *model*, dan *migration* yang diperlukan untuk mendukung fungsionalitas setiap halaman.

10. **Lokalisasi**: Isi *language files* di `resources/lang/` dengan terjemahan yang sesuai untuk setiap *string* yang digunakan di aplikasi Anda.

11. **Pengujian**: Lakukan pengujian menyeluruh untuk memastikan semua tampilan berfungsi dengan benar dan responsif.

Alur ini memungkinkan pengembangan yang terstruktur dan modular, memudahkan pemeliharaan dan skalabilitas aplikasi Anda.
