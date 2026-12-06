<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    // Pilihan ini bisa Anda ubah sesuai kebutuhan
    public const KATEGORI = ['Fiksi', 'Non-Fiksi', 'Pelajaran', 'Teknologi', 'Sejarah', 'Agama', 'Lainnya'];

    protected $fillable = [
        'judul', 'penulis', 'penerbit', 'tahun_terbit', 'kategori', 'stok', 'deskripsi', 'sampul',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }

    // Pencarian berdasarkan judul atau penulis
    public function scopeCari($query, $kata = null)
    {
        if (is_string($kata) && $kata !== '') {
            $query->where(function ($q) use ($kata) {
                $q->where('judul', 'like', "%{$kata}%")
                  ->orWhere('penulis', 'like', "%{$kata}%");
            });
        }

        return $query;
    }

    // Hapus file sampul dari public/uploads
    public function hapusSampul(): void
    {
        if ($this->sampul && file_exists(public_path('uploads/'.$this->sampul))) {
            unlink(public_path('uploads/'.$this->sampul));
        }
    }
}
