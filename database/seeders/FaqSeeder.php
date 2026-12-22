<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Akun' => [
                [
                    'question' => 'Bagaimana cara mengubah informasi akun?',
                    'answer' => 'Anda dapat mengubah informasi data diri melalui menu Profil di bagian pojok kanan bawah aplikasi.'
                ],
                [
                    'question' => 'Bagaimana jika lupa kata sandi?',
                    'answer' => 'Silakan hubungi staf admin perpustakaan instansi untuk melakukan reset kata sandi akun Anda.'
                ],
                [
                    'question' => 'Bagaimana cara melihat profil peminjam?',
                    'answer' => 'Buka aplikasi Mobile Bulkloan, pilih tab Profil pada menu navigasi bawah untuk melihat rincian akun Anda.'
                ]
            ],
            'Peminjaman Buku' => [
                [
                    'question' => 'Bagaimana cara meminjam buku?',
                    'answer' => 'Pilih tombol "+ Mulai Pengajuan Baru" di Dashboard, isi formulir data instansi, tentukan durasi, dan unggah surat permohonan resmi.'
                ],
                [
                    'question' => 'Bagaimana cara mengetahui status peminjaman?',
                    'answer' => 'Status pengajuan dapat dipantau langsung di halaman Dashboard utama atau melalui tab Riwayat.'
                ],
                [
                    'question' => 'Mengapa pengajuan peminjaman ditolak?',
                    'answer' => 'Pengajuan dapat ditolak jika surat permohonan belum resmi/tidak lengkap, atau kuota eksemplar buku tidak mencukupi.'
                ]
            ],
            'Pengembalian Buku' => [
                [
                    'question' => 'Bagaimana alur pengembalian buku?',
                    'answer' => 'Pengembalian buku dilakukan secara fisik langsung ke perpustakaan oleh perwakilan instansi untuk dilakukan pengecekan kondisi buku oleh admin.'
                ]
            ],
            'Denda dan Keterlambatan' => [
                [
                    'question' => 'Bagaimana jika terjadi keterlambatan pengembalian?',
                    'answer' => 'Keterlambatan pengembalian akan dicatat oleh sistem admin dan dapat memengaruhi persetujuan pengajuan peminjaman berikutnya.'
                ]
            ],
            'Informasi Buku' => [
                [
                    'question' => 'Berapa maksimal jumlah buku yang dapat dipinjam?',
                    'answer' => 'Jumlah maksimal eksemplar buku disesuaikan dengan kuota peminjaman massal instansi yang disetujui oleh admin.'
                ]
            ]
        ];

        foreach ($data as $categoryName => $faqs) {
            $category = FaqCategory::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName)
            ]);

            foreach ($faqs as $faq) {
                Faq::create([
                    'category_id' => $category->id,
                    'question' => $faq['question'],
                    'answer' => $faq['answer']
                ]);
            }
        }
    }
}