<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
     use HasFactory;

    // Pilihan ini bisa Anda ubah sesuai kebutuhan
    public const KATEGORI = ['Pembelian', 'Pembayaran', 'Pengembalian', 'Lainnya'];
    public const STATUS   = ['menunggu', 'diproses', 'selesai', 'ditolak'];

    protected $fillable = [
        'user_id', 'transaksi', 'kategori', 'deskripsi', 'foto', 'status', 'respon',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Hapus file foto dari public/uploads (dipakai admin dan pengguna)
    public function hapusFoto(): void
    {
        if ($this->foto && file_exists(public_path('uploads/'.$this->foto))) {
            unlink(public_path('uploads/'.$this->foto));
        }
    }
}
