<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    public const STATUS      = ['menunggu', 'dipinjam', 'dikembalikan', 'ditolak'];
    public const LAMA_PINJAM = [3, 7, 14]; // dalam hari
    public const TARIF_DENDA = 1000; // rupiah per hari keterlambatan

    protected $fillable = [
        'user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'tanggal_dikembalikan',
        'catatan', 'status', 'respon', 'denda', 'denda_lunas',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pinjam'       => 'date',
            'tanggal_kembali'      => 'date',
            'tanggal_dikembalikan' => 'date',
            'denda_lunas'          => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    // Terlambat: sedang dipinjam dan batas kembali sudah lewat
    public function terlambat(): bool
    {
        return $this->status === 'dipinjam' && $this->tanggal_kembali->lt(today());
    }

    public function hariTerlambat(): int
    {
        if ($this->status === 'dikembalikan') {
            $akhir = $this->tanggal_dikembalikan;
        } elseif ($this->status === 'dipinjam') {
            $akhir = today();
        } else {
            return 0;
        }

        if (! $akhir || $akhir->lte($this->tanggal_kembali)) {
            return 0;
        }

        return (int) $this->tanggal_kembali->diffInDays($akhir);
    }

    public function dendaBerjalan(): int
    {
        return $this->hariTerlambat() * self::TARIF_DENDA;
    }

    public function punyaDendaBelumLunas(): bool
    {
        return $this->status === 'dikembalikan' && $this->denda > 0 && ! $this->denda_lunas;
    }

    public static function rupiah($angka): string
    {
        return 'Rp '.number_format((int) $angka, 0, ',', '.');
    }
}
