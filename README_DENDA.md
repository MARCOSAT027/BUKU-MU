# Fitur Denda Keterlambatan

Fitur denda sudah terintegrasi dengan alur peminjaman perpustakaan yang ada.

## Aturan

- Denda sebesar Rp 1.000 per hari setelah batas pengembalian terlewati.
- Perkiraan denda ditampilkan selama buku masih dipinjam.
- Saat admin mengubah status menjadi `dikembalikan`, tanggal pengembalian dan total denda disimpan.
- Pengguna dengan denda belum lunas tidak dapat mengajukan peminjaman baru.
- Admin dapat menandai denda lunas atau membebaskannya melalui menu **Denda Anggota**.

Tarif dapat diubah pada konstanta `TARIF_DENDA` di `app/Models/Peminjaman.php`.

## Menyiapkan database

Jalankan migrasi untuk menambahkan kolom tanggal pengembalian dan denda:

```sh
php artisan migrate
```

Setelah itu, bersihkan cache route dan tampilan jika aplikasi masih menyimpan versi lama:

```sh
php artisan route:clear
php artisan view:clear
```
