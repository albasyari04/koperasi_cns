<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function syaratKetentuan()
    {
        $content = Pengaturan::getValue('syarat_ketentuan', '
            <h3>Syarat dan Ketentuan Keanggotaan</h3>
            <p>Berikut adalah syarat dan ketentuan untuk menjadi anggota koperasi:</p>
            <ol>
                <li>Warga Negara Indonesia</li>
                <li>Berusia minimal 17 tahun</li>
                <li>Membayar simpanan pokok</li>
                <li>Menyetujui AD/ART koperasi</li>
                <li>Mengisi formulir pendaftaran dengan lengkap</li>
            </ol>
        ');

        return view('public.page', [
            'title' => 'Syarat dan Ketentuan',
            'content' => $content
        ]);
    }

    public function kebijakanPrivasi()
    {
        $content = Pengaturan::getValue('kebijakan_privasi', '
            <h3>Kebijakan Privasi</h3>
            <p>Kami berkomitmen untuk melindungi privasi data anggota:</p>
            <ul>
                <li>Data pribadi hanya digunakan untuk keperluan koperasi</li>
                <li>Data tidak akan dibagikan kepada pihak ketiga tanpa izin</li>
                <li>Keamanan data dijamin dengan sistem yang terenkripsi</li>
                <li>Anggota dapat mengakses dan memperbarui data pribadi</li>
            </ul>
        ');

        return view('public.page', [
            'title' => 'Kebijakan Privasi',
            'content' => $content
        ]);
    }

    public function caraBergabung()
    {
        $content = '
            <h3>Cara Bergabung Menjadi Anggota</h3>
            <div class="steps">
                <div class="step">
                    <h4>Step 1: Daftar Online</h4>
                    <p>Isi formulir pendaftaran online dengan data yang valid</p>
                </div>
                <div class="step">
                    <h4>Step 2: Verifikasi Admin</h4>
                    <p>Tim admin akan memverifikasi data dan dokumen Anda</p>
                </div>
                <div class="step">
                    <h4>Step 3: Bayar Simpanan Pokok</h4>
                    <p>Lakukan pembayaran simpanan pokok sesuai ketentuan</p>
                </div>
                <div class="step">
                    <h4>Step 4: Aktivasi Akun</h4>
                    <p>Akun akan diaktivasi dan Anda bisa login ke sistem</p>
                </div>
            </div>
        ';

        return view('public.page', [
            'title' => 'Cara Bergabung',
            'content' => $content
        ]);
    }

    public function produkLayanan()
    {
        $produkLayanan = [
            [
                'nama' => 'Simpanan Pokok',
                'deskripsi' => 'Simpanan wajib sekali seumur hidup dengan jumlah tetap',
                'fitur' => ['Jumlah tetap', 'Sekali bayar', 'Syarat keanggotaan']
            ],
            [
                'nama' => 'Simpanan Wajib',
                'deskripsi' => 'Simpanan rutin bulanan dengan jumlah tertentu',
                'fitur' => ['Rutin bulanan', 'Bunga kompetitif', 'Bisa ditarik']
            ],
            [
                'nama' => 'Simpanan Sukarela',
                'deskripsi' => 'Simpanan fleksibel dengan jumlah bebas',
                'fitur' => ['Fleksibel', 'Bunga menarik', 'Bisa ditarik kapan saja']
            ],
            [
                'nama' => 'Pinjaman Konsumtif',
                'deskripsi' => 'Pinjaman untuk kebutuhan konsumtif dengan bunga ringan',
                'fitur' => ['Bunga ringan', 'Proses cepat', 'Tenor fleksibel']
            ],
            [
                'nama' => 'Pinjaman Produktif',
                'deskripsi' => 'Pinjaman untuk modal usaha dengan pembinaan',
                'fitur' => ['Modal usaha', 'Pembinaan usaha', 'Bunga khusus']
            ],
        ];

        return view('public.produk-layanan', compact('produkLayanan'));
    }

    public function testimoni()
    {
        $testimoni = [
            [
                'nama' => 'Budi Santoso',
                'pekerjaan' => 'Wiraswasta',
                'testimoni' => 'Berkat pinjaman dari koperasi, usaha saya bisa berkembang pesat. Pelayanan sangat memuaskan.',
                'rating' => 5
            ],
            [
                'nama' => 'Sari Dewi',
                'pekerjaan' => 'Guru',
                'testimoni' => 'Simpanan di koperasi memberikan bunga yang lebih baik dari bank. Sangat recommended!',
                'rating' => 5
            ],
            [
                'nama' => 'Ahmad Fauzi',
                'pekerjaan' => 'Karyawan',
                'testimoni' => 'Proses pengajuan pinjaman cepat dan mudah. Bunga sangat bersaing dengan lembaga keuangan lain.',
                'rating' => 4
            ],
        ];

        return view('public.testimoni', compact('testimoni'));
    }

    public function galeri()
    {
        $galeri = [
            [
                'judul' => 'Rapat Anggota Tahunan',
                'gambar' => 'galeri1.jpg',
                'tanggal' => '2024-01-15'
            ],
            [
                'judul' => 'Pelatihan Kewirausahaan',
                'gambar' => 'galeri2.jpg',
                'tanggal' => '2024-01-10'
            ],
            [
                'judul' => 'Penyerahan Bantuan',
                'gambar' => 'galeri3.jpg',
                'tanggal' => '2024-01-05'
            ],
        ];

        return view('public.galeri', compact('galeri'));
    }

    public function downloadFormulir($type)
    {
        $formulir = [
            'pendaftaran' => [
                'nama' => 'Formulir Pendaftaran Anggota',
                'file' => 'formulir-pendaftaran.pdf',
                'deskripsi' => 'Formulir untuk mendaftar menjadi anggota koperasi'
            ],
            'pinjaman' => [
                'nama' => 'Formulir Pengajuan Pinjaman',
                'file' => 'formulir-pinjaman.pdf',
                'deskripsi' => 'Formulir untuk mengajukan pinjaman ke koperasi'
            ],
            'simpanan' => [
                'nama' => 'Formulir Penyimpanan',
                'file' => 'formulir-simpanan.pdf',
                'deskripsi' => 'Formulir untuk melakukan penyimpanan'
            ],
        ];

        if (!array_key_exists($type, $formulir)) {
            abort(404);
        }

        $filePath = storage_path('app/public/formulir/' . $formulir[$type]['file']);
        
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->download($filePath, $formulir[$type]['nama'] . '.pdf');
    }

    public function sitemap()
    {
        $pages = [
            ['url' => route('public.home'), 'priority' => '1.0'],
            ['url' => route('public.tentang'), 'priority' => '0.8'],
            ['url' => route('public.produk-layanan'), 'priority' => '0.8'],
            ['url' => route('public.berita'), 'priority' => '0.7'],
            ['url' => route('public.kontak'), 'priority' => '0.6'],
            ['url' => route('public.faq'), 'priority' => '0.7'],
            ['url' => route('public.testimoni'), 'priority' => '0.6'],
            ['url' => route('public.galeri'), 'priority' => '0.6'],
        ];

        return response()->view('public.sitemap', compact('pages'))
            ->header('Content-Type', 'application/xml');
    }
}