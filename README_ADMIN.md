# Tambahan Bagian Admin (Laravel 12)

## Cara pasang
1. Salin isi folder ini ke folder proyek `reglogin` (timpa jika diminta).
   - File BARU : Admin.php, controller Admin/*, routes/admin.php, migration admins, views/admin/*
   - File DIUBAH (basis: file asli Anda + tambahan kecil): routes/web.php, bootstrap/app.php, config/auth.php
2. Tambahkan di `.env` (dan `.env.example`):
       ADMIN_REGISTER_CODE=ganti-dengan-kode-rahasia-anda
3. Jalankan:
       php artisan migrate
       php artisan config:clear
       php artisan route:clear
4. Buka:
       /admin/register  -> daftar admin (butuh kode di atas)
       /admin/login     -> login admin
       /admin/dashboard -> dashboard admin

## Catatan
- Admin memakai tabel & guard terpisah (`admins` / `admin`), tidak bercampur dengan user biasa.
- Jika ADMIN_REGISTER_CODE kosong, pendaftaran admin otomatis ditutup.
- Untuk "Daftar Hari Ini" yang akurat dalam WIB, ubah 'timezone' => 'Asia/Jakarta' di config/app.php.
