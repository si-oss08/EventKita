# Panduan Deploy EventKita ke InfinityFree

Paket `EventKita-deploy.zip` sudah disiapkan khusus untuk InfinityFree:

- Seluruh aplikasi Laravel (termasuk `vendor/` dan aset Vite yang sudah di-build) ikut ter-upload.
- Tidak perlu Composer maupun npm di hosting.
- `public/hot` sengaja tidak disertakan agar Laravel tidak mencari Vite dev server.
- `.htaccess` di root mengarahkan semua request ke `public/`, melindungi `.env`, `vendor/`, dan folder aplikasi, serta menyediakan link `storage` tanpa `php artisan storage:link`.

## 1. Siapkan hosting

1. Buat akun hosting di InfinityFree dan catat domain gratisnya (mis. `eventkita.rf.gd`).
2. Di panel, buat database via menu **MySQL Databases**. Catat:
   - **Host**: biasanya `sqlXXX.infinityfree.com`
   - **Nama database**: biasanya `if0_XXXXXXXX_eventkita`
   - **Username**: biasanya `if0_XXXXXXXX`
   - **Password**: password database yang dibuat
3. Pastikan versi PHP di panel **8.3 atau lebih** (Laravel 13 minimum PHP 8.3).

## 2. Upload

1. Buka **File Manager**, masuk ke folder `htdocs`.
2. Upload `EventKita-deploy.zip` ke dalam `htdocs`, lalu **Extract** di tempat itu.
3. Hasil akhir harus seperti ini:

   ```text
   htdocs/.htaccess
   htdocs/.env
   htdocs/artisan
   htdocs/app/
   htdocs/public/
   htdocs/vendor/
   htdocs/eventkita.sql
   ```

   Jangan sampai menjadi `htdocs/EventKita-deploy/...`.

## 3. Konfigurasi

Edit `htdocs/.env` lewat Code Editor di File Manager:

- `APP_URL` → `https://<domain-anda>` (atau domain custom yang sudah dipasang)
- `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` → isi dengan kredensial dari langkah 1
- Biarkan `APP_KEY` apa adanya dan `APP_DEBUG=false` untuk produksi.

## 4. Database

1. Buka **phpMyAdmin**, pilih database yang sudah dibuat.
2. Import `eventkita.sql` (file ikut ter-upload di `htdocs`).
3. Akun yang tersedia:

   | Peran | Email / Username | Password |
   | --- | --- | --- |
   | Admin | `admin@eventplatform.com` (`admin`) | `password123` |
   | User demo | `test@example.com` | `password` |

## 5. Permission

Klik kanan folder berikut → **Change/Chmod Permissions** → `755` (centang *recurse*):

- `storage/`
- `bootstrap/cache/`

Jika masih muncul error 500, coba `777` sementara lalu kembalikan ke `755`.

## 6. Selesai

Buka `https://<domain-anda>`. Jika halaman tampil, deploy berhasil.

## Update berikutnya

1. Extract zip terbaru ke `htdocs` dan timpa file lama.
2. Hapus isi `bootstrap/cache/` (kecuali `.gitignore`) dan `storage/framework/views/` lewat File Manager agar cache lama tidak dipakai.
3. **Jangan** hapus `storage/app/public/` karena berisi poster event yang sudah di-upload.

## Troubleshooting

| Gejala | Penanganan |
| --- | --- |
| Error 500 / halaman kosong | Set `APP_DEBUG=true` sementara, lalu baca `storage/logs/laravel.log` |
| CSS/JS tidak muncul | Pastikan `public/build/` ikut ter-upload dan `.htaccess` di root tidak terhapus |
| Poster tidak muncul | Pastikan file ada di `storage/app/public/posters/` dan permission `storage/` sudah `755` |
| Login gagal | Pastikan `eventkita.sql` sudah di-import dan `.env` mengarah ke database yang benar |
|Muncul halaman login Vite / aset `localhost:5174` | Pastikan `public/hot` tidak ada di hosting |

File-file pendukung deploy ada di folder `deploy/infinityfree/`: `.htaccess`, `env.production.example`, dan `eventkita.sql`.
