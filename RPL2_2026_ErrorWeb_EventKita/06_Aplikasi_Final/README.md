# Aplikasi Final - EventKita

Folder ini berisi catatan aplikasi final EventKita. Kode sumber tetap berada di root repository Laravel; folder ini tidak menyimpan salinan kode atau arsip build.

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Sumber aplikasi | Root repository Laravel (`app/`, `routes/`, `resources/`, `database/`) |
| Repositori | <https://github.com/si-oss08/EventKita>,<https://github.com/ferdimuhammed777-ux/EventKita> |
| Aplikasi publik | <https://eventkita.infinityfreeapp.com/> |
| Aplikasi lokal | <http://eventkita.test/> |
| Hosting | InfinityFree (PHP 8.3+) |
| Video demo | Tidak dibuat |

## 1. Tautan Aplikasi

| Lingkungan | URL | Keterangan |
| --- | --- | --- |
| Publik | <https://eventkita.infinityfreeapp.com/> | Dapat diakses siapa saja melalui browser |
| Lokal | <http://eventkita.test/> | Laravel Herd di komputer pengembang |
| Repositori | <https://github.com/si-oss08/EventKita>, <https://github.com/ferdimuhammed777-ux/EventKita> | Kode sumber aplikasi |

Aplikasi publik menggunakan hosting gratis InfinityFree. Halaman pertama dapat menampilkan pemeriksaan cookie dari penyedia hosting sebelum aplikasi dimuat; muat ulang halaman bila perlu.

## 2. Akun Demo

| Peran | URL login | Kredensial |
| --- | --- | --- |
| Peserta | `/login` | email `test@example.com`, kata sandi `password` |
| Admin | `/admin/login` | username `admin`, kata sandi `password123` |

Akun peserta dibuat oleh `DatabaseSeeder` melalui factory. Akun admin dibuat oleh `AdminSeeder` yang harus dijalankan terpisah:

```bash
php artisan db:seed
php artisan db:seed --class=AdminSeeder
```

Pada hosting, akun mengikuti data yang diimpor dari `deploy/infinityfree/eventkita.sql`. Jika akun demo tidak tersedia, buat akun baru melalui halaman registrasi (peserta) atau jalankan seeder admin pada database hosting.

## 3. Verifikasi Hosting

| Pemeriksaan | Cara | Ekspektasi |
| --- | --- | --- |
| Halaman utama | Buka `/` | Daftar event `publish` tampil |
| Detail event | Buka salah satu kartu event | Halaman detail tampil |
| Login peserta | Buka `/login`, masuk dengan akun demo | Diarahkan ke `/dashboard` |
| Login admin | Buka `/admin/login`, masuk dengan akun admin | Diarahkan ke `/admin/dashboard` |
| Aset CSS/JS | Periksa tab Network | Berkas dari `public/build/` termuat tanpa error |
| Poster | Buka event yang memiliki poster | Gambar tampil melalui `/storage/...` |
| Favicon | Periksa tab browser | Ikon EventKita tampil |
| Splash | Buka jendela privat | Splash tampil sekitar dua detik |

## 4. Checklist Final

- [x] Kode aplikasi tersedia di repositori.
- [x] Aplikasi lokal berjalan melalui Laravel Herd.
- [x] Aplikasi publik dapat diakses melalui InfinityFree.
- [x] Route publik, peserta, dan admin terdaftar.
- [x] Akun demo peserta dan admin tersedia pada lingkungan pengembangan.
- [x] Test otomatis lulus (18 test, 44 assertion).
- [x] Aset Vite ikut ter-build dan terunggah.
- [x] Favicon dan splash terpasang pada layout aplikasi.
- [x] Dokumentasi 01-07 lengkap.
- [ ] Video demonstrasi (tidak termasuk lingkup).

## 5. Batasan Aplikasi Final

- Pembayaran online belum tersedia; kolom `harga` hanya informatif.
- Notifikasi email/SMS, verifikasi email, dan reset kata sandi belum tersedia.
- Daftar pendaftar belum memakai paginasi atau pencarian.
- Status `hadir` sudah ada pada enum, tetapi belum diekspos pada form verifikasi.
- Status event belum berubah otomatis setelah tanggal selesai.
- Poster disimpan pada filesystem hosting; filesystem gratis dapat dibersihkan saat pemeliharaan.
- Hosting gratis membatasi resource, sehingga aplikasi tidak ditujukan untuk beban produksi besar.

## 6. Tautan Terkait

- [Panduan penggunaan](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md)
- [Laporan pengujian](../05_Pengujian_Sistem/laporan-pengujian.md)
- [Catatan pengembangan](../04_Pengembangan_Aplikasi/README.md)
- [Panduan favicon dan splash](../panduan-favicon-splash.md)
