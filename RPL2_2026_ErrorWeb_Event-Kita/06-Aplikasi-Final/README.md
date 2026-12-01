# Aplikasi Final — EventKita

Folder ini berisi catatan aplikasi final. Kode sumber tetap berada di root repository Laravel; folder ini tidak menyimpan salinan kode atau arsip build.

## Status

| Keterangan | Isi |
| --- | --- |
| Sumber aplikasi | Root repository Laravel (`app/`, `routes/`, `resources/`, `database/`) |
| Repositori GitHub | [OzraFerdian/EventKita](https://github.com/OzraFerdian/EventKita) |
| Akses lokal | [eventkita.test](http://eventkita.test/) |
| Isi folder | Catatan ini saja |
| Video demo | Tidak dibuat |
| Perubahan kode pada dokumentasi ini | Tidak ada |

## Tautan Aplikasi

- Aplikasi lokal: [http://eventkita.test/](http://eventkita.test/)
- Kode sumber: [https://github.com/OzraFerdian/EventKita](https://github.com/OzraFerdian/EventKita)

## Catatan Deployment / Akses

Saat aplikasi dijalankan di server atau lingkungan lokal, langkah umum yang perlu dilakukan:

1. Sesuaikan `.env` dengan kredensial database produksi.
2. Jalankan `composer install --optimize-autoloader --no-dev`.
3. Generate application key dengan `php artisan key:generate`.
4. Jalankan migrasi dengan `php artisan migrate --force`.
5. Hubungkan storage dengan `php artisan storage:link` agar poster event dapat diakses.
6. Build aset frontend dengan `npm install && npm run build`.
7. Buat akun admin minimal satu sebagai penyelenggara.
8. Pastikan direktori `storage/` dan `bootstrap/cache/` dapat ditulis oleh server.

## Route yang Perlu Diuji Setelah Hosting

- `GET /` — halaman utama.
- `GET /event/{slug}` — detail event.
- `GET /login` dan `GET /register` — autentikasi peserta.
- `GET /dashboard`, `GET /tiket/{kode}`, `GET /profile` — area peserta.
- `GET /admin/login` — autentikasi admin.
- `GET /admin/dashboard`, `GET /admin/events/create`, `GET /admin/pendaftar` — area admin.

## Catatan Sebelum Produksi

Sebelum dinyatakan final, pastikan konfigurasi `.env`, migrasi, storage link, akun admin, dan hasil pengujian terbaru sudah diverifikasi ulang sesuai kondisi project saat ini.
