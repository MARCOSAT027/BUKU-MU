<?php

namespace Database\Seeders;

use App\Models\Buku;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['Laskar Pelangi', 'Andrea Hirata', 'Fiksi', 5, 'Novel tentang perjuangan anak-anak sekolah di Belitung.'],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 'Sejarah', 3, 'Novel sejarah berlatar masa kolonial Hindia Belanda.'],
            ['Negeri 5 Menara', 'Ahmad Fuadi', 'Fiksi', 4, 'Novel tentang kehidupan santri dan semangat meraih mimpi.'],
            ['Filosofi Teras', 'Henry Manampiring', 'Non-Fiksi', 3, 'Pengantar filsafat Stoa untuk kehidupan sehari-hari.'],
            ['Atomic Habits', 'James Clear', 'Non-Fiksi', 2, 'Buku tentang membangun kebiasaan baik lewat perubahan kecil.'],
            ['Sapiens', 'Yuval Noah Harari', 'Sejarah', 2, 'Ringkasan sejarah umat manusia dari masa purba hingga modern.'],
            ['Dilan 1990', 'Pidi Baiq', 'Fiksi', 4, 'Novel kisah remaja yang berlatar kota Bandung.'],
        ];

        foreach ($daftar as [$judul, $penulis, $kategori, $stok, $deskripsi]) {
            // updateOrCreate: aman dijalankan berulang kali (tidak dobel)
            Buku::updateOrCreate(
                ['judul' => $judul],
                ['penulis' => $penulis, 'kategori' => $kategori, 'stok' => $stok, 'deskripsi' => $deskripsi]
            );
        }
    }
}
