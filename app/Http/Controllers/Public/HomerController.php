<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pengaturan = [
            'nama_koperasi' => Pengaturan::getValue('nama_koperasi', 'Koperasi Kita'),
            'tagline' => Pengaturan::getValue('tagline', 'Membangun Ekonomi Bersama'),
            'alamat' => Pengaturan::getValue('alamat_koperasi', 'Jl. Contoh No. 123'),
            'telepon' => Pengaturan::getValue('telepon_koperasi', '+62 812-3456-7890'),
            'email' => Pengaturan::getValue('email_koperasi', 'info@koperasi.kita'),
            'deskripsi' => Pengaturan::getValue('deskripsi_koperasi', 'Koperasi yang berfokus pada kesejahteraan anggota'),
        ];

        $statistik = [
            'total_anggota' => \App\Models\Anggota::aktif()->count(),
            'total_simpanan' => \App\Models\Simpanan::disetujui()->sum('jumlah'),
            'total_pinjaman' => \App\Models\Pinjaman::aktif()->sum('jumlah_pinjaman'),
        ];

        return view('public.home', compact('pengaturan', 'statistik'));
    }

    public function tentang()
    {
        $pengaturan = [
            'nama_koperasi' => Pengaturan::getValue('nama_koperasi', 'Koperasi Kita'),
            'sejarah' => Pengaturan::getValue('sejarah_koperasi', 'Sejarah koperasi kami dimulai dari...'),
            'visi' => Pengaturan::getValue('visi_koperasi', 'Visi koperasi kami'),
            'misi' => Pengaturan::getValue('misi_koperasi', 'Misi koperasi kami'),
            'struktur_organisasi' => Pengaturan::getValue('struktur_organisasi', 'Struktur organisasi koperasi'),
        ];

        return view('public.tentang', compact('pengaturan'));
    }

    public function berita()
    {
        $berita = [
            [
                'judul' => 'Program Simpanan Berjangka',
                'isi' => 'Koperasi meluncurkan program simpanan berjangka dengan bunga menarik...',
                'tanggal' => '2024-01-15',
                'gambar' => 'berita1.jpg'
            ],
            [
                'judul' => 'Pelatihan Kewirausahaan',
                'isi' => 'Koperasi menyelenggarakan pelatihan kewirausahaan untuk anggota...',
                'tanggal' => '2024-01-10',
                'gambar' => 'berita2.jpg'
            ],
        ];

        return view('public.berita', compact('berita'));
    }

    public function kontak()
    {
        $kontak = [
            'alamat' => Pengaturan::getValue('alamat_koperasi', 'Jl. Contoh No. 123'),
            'telepon' => Pengaturan::getValue('telepon_koperasi', '+62 812-3456-7890'),
            'email' => Pengaturan::getValue('email_koperasi', 'info@koperasi.kita'),
            'jam_operasional' => Pengaturan::getValue('jam_operasional', 'Senin - Jumat: 08:00 - 16:00'),
            'maps_embed' => Pengaturan::getValue('maps_embed', 'https://maps.google.com'),
        ];

        return view('public.kontak', compact('kontak'));
    }

    public function faq()
    {
        $faqs = [
            [
                'pertanyaan' => 'Bagaimana cara menjadi anggota koperasi?',
                'jawaban' => 'Untuk menjadi anggota, silakan datang ke kantor koperasi dengan membawa KTP dan mengisi formulir pendaftaran.'
            ],
            [
                'pertanyaan' => 'Apa saja jenis simpanan yang tersedia?',
                'jawaban' => 'Kami menyediakan simpanan pokok, simpanan wajib, dan simpanan sukarela dengan ketentuan yang berbeda.'
            ],
            [
                'pertanyaan' => 'Berapa maksimal pinjaman yang bisa diajukan?',
                'jawaban' => 'Maksimal pinjaman adalah 3x total simpanan Anda di koperasi.'
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengajukan pinjaman?',
                'jawaban' => 'Pinjaman dapat diajukan melalui sistem online dengan login terlebih dahulu, atau datang langsung ke kantor koperasi.'
            ],
        ];

        return view('public.faq', compact('faqs'));
    }

    public function submitKontak(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email',
            'subjek' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);
        return back()->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan merespons secepatnya.');
    }
}