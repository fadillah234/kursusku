# Paket Lengkap KursusKu (Pertemuan 13 + UAS Project Akhir Login)

## Cara Pemasangan di `C:\laragon\www\kursusku`
1. Ekstrak seluruh folder (`app`, `database`, `resources`, `routes`, `docs`) ke dalam root project Laravel `C:\laragon\www\kursusku`.
2. Jalankan migrasi dan seeder melalui terminal Laragon:
   ```bash
   php artisan migrate
   php artisan db:seed
   php artisan optimize:clear
   ```
3. Seeder otomatis mengisi:
   - **24 data dummy Course** (`open`, `closed`, `draft`) agar pagination > 20 item langsung bisa diuji.
   - **2 akun pengguna** di tabel `users` (password ter-hash):
     - Admin: `admin` / `admin@kursusku.test` | Password: `admin123`
     - User: `mahasiswa` / `mahasiswa@kursusku.test` | Password: `user123`
4. Lihat file `docs/LAPORAN_PENGUJIAN_DAN_DRAFT_ARTIKEL.md` untuk format Test Matrix, daftar URL uji, dan kerangka draft artikel ilmiah.
