# Laporan Akhir - EventKita

**Platform Pendaftaran dan Manajemen Event Berbasis Web**

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Kelompok | ErrorWeb - Kelas 5.2 |
| Penyusun | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058) |
| Dosen Pengampu | Zikrul Khalid |
| Teknologi | Laravel 13.38.0, PHP 8.4.28, MySQL, Tailwind CSS 4, Vite |
| Aplikasi publik | <https://eventkita.infinityfreeapp.com/> |
| Aplikasi lokal | <http://eventkita.test/> |
| Repositori | <https://github.com/si-oss08/EventKita>, <https://github.com/ferdimuhammed777-ux/EventKita>|
| Tanggal | 2 Desember 2026 |

---

## 1. Pendahuluan

### 1.1 Latar Belakang

Pendaftaran event secara manual menimbulkan duplikasi data, rekap yang lambat, kuota yang tidak akurat, dan status peserta yang sulit dipantau. EventKita menyatukan publikasi event, pendaftaran peserta, penerbitan e-tiket, pengelolaan event, dan verifikasi pendaftar dalam satu aplikasi web.

### 1.2 Tujuan Proyek

1. Membangun platform pendaftaran event berbasis web yang dapat dipakai pengunjung, peserta, dan admin.
2. Menerapkan autentikasi dan otorisasi terpisah untuk peserta dan admin.
3. Menegakkan aturan bisnis pendaftaran: status event, kuota, tanggal, dan pencegahan duplikasi.
4. Menyediakan e-tiket digital dengan kode registrasi unik.
5. Menyusun dokumentasi lengkap dari analisis kebutuhan hingga laporan akhir.

### 1.3 Ruang Lingkup

| Termasuk | Tidak termasuk |
| --- | --- |
| Beranda dan detail event publik | Pembayaran online |
| Registrasi, login, logout, dan profil peserta | Notifikasi email/SMS dan verifikasi email |
| Dasbor peserta, pendaftaran event, dan e-tiket | Reset kata sandi dan *rate limiting* |
| Login admin dengan guard terpisah | Verifikasi kehadiran dan pemindaian QR |
| Dasbor admin, pembuatan, dan pembaruan event | Aplikasi mobile native |
| Verifikasi pendaftar | Ekspor laporan dan uji beban |
| Dokumentasi 01-07 dan hosting InfinityFree | Video demonstrasi |

### 1.4 Struktur Dokumentasi

| Folder | Isi |
| --- | --- |
| [`01_Analisis_Kebutuhan`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) | Kebutuhan fungsional, non-fungsional, aturan bisnis, entitas, dan prioritas |
| [`02_Rancangan_Sistem`](../02_Rancangan_Sistem/rancangan-sistem.md) | Arsitektur, modul, basis data, proses, keamanan, deployment, dan diagram |
| [`03_Desain_UI_UX`](../03_Desain_UI_UX/README.md) | Prinsip desain, style guide, wireframe, dan screenshot |
| [`04_Pengembangan_Aplikasi`](../04_Pengembangan_Aplikasi/README.md) | Teknologi, struktur kode, modul, dan cara menjalankan |
| [`05_Pengujian_Sistem`](../05_Pengujian_Sistem/laporan-pengujian.md) | Strategi, hasil test, black-box, UAT, dan temuan |
| [`06_Aplikasi_Final`](../06_Aplikasi_Final/README.md) | Tautan aplikasi, akun demo, dan checklist final |
| [`07_Laporan_Akhir`](panduan-penggunaan-aplikasi.md) | Panduan penggunaan dan laporan akhir |

## 2. Analisis Kebutuhan

### 2.1 Aktor

| Aktor | Peran utama |
| --- | --- |
| Pengunjung | Melihat event `publish` dan detail event |
| Peserta | Mendaftar event, memperoleh e-tiket, dan memantau status |
| Admin | Mengelola event miliknya dan memverifikasi pendaftar |

### 2.2 Kebutuhan Utama

| Kelompok | Ringkasan |
| --- | --- |
| Katalog publik | Daftar dan detail event hanya untuk status `publish` |
| Akun peserta | Registrasi, login, logout, dan pembaruan profil |
| Pendaftaran | Validasi status, tanggal, kuota, dan duplikasi; status awal `pending` |
| E-tiket | Kode `EVT-XXXXXXXX`, hanya dapat dibuka pemiliknya |
| Admin | Login guard terpisah, dasbor statistik, kelola event, verifikasi pendaftar |
| Non-fungsional | Keamanan, otorisasi, konsistensi data, usability, maintainability |

Rincian 20 kebutuhan fungsional (F-01-F-20), 10 kebutuhan non-fungsional (NF-01-NF-10), dan 10 aturan bisnis (BR-01-BR-10) tersedia pada [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md).

## 3. Rancangan Sistem

### 3.1 Arsitektur

Aplikasi memakai pola MVC Laravel dengan *server-side rendering*. Route mengarahkan request ke controller, controller memvalidasi input dan memanggil model Eloquent, lalu view Blade dirender. Dua guard autentikasi digunakan: `web` untuk peserta dan `admin` untuk penyelenggara.

### 3.2 Basis Data

| Tabel | Fungsi | Relasi |
| --- | --- | --- |
| `users` | Akun peserta | 1 : N ke `registrasis` |
| `admins` | Akun admin | 1 : N ke `events` |
| `events` | Data event | Milik 1 admin; 1 : N ke `registrasis` |
| `registrasis` | Pendaftaran peserta | Milik 1 peserta dan 1 event |

Model `Admin`, `Event`, dan `Registrasi` memakai `SoftDeletes`. Foreign key memakai `onDelete('cascade')`.

### 3.3 Diagram

Sembilan diagram tersedia dalam format SVG dan Draw.io:

1. DFD konteks
2. DFD level 0
3. ERD
4. Use case
5. Class diagram
6. Activity pendaftaran event
7. Activity verifikasi pendaftar
8. Activity kelola event
9. Activity registrasi akun

Berkas gabungan: [`../02_Rancangan_Sistem/Diagram/EventKita-semua-diagram.drawio`](../02_Rancangan_Sistem/Diagram/EventKita-semua-diagram.drawio). Versi Mermaid tersedia pada [`../02_Rancangan_Sistem/diagram-mermaid.md`](../02_Rancangan_Sistem/diagram-mermaid.md).

### 3.4 Keamanan

Password di-*hash*, sesi diregenerasi setelah login, form memakai CSRF, output Blade di-*escape*, kepemilikan event dan tiket diperiksa, dan berkas poster divalidasi tipe serta ukurannya. Area admin dilindungi guard `admin` dan pemeriksaan `is_active`.

## 4. Desain UI/UX

Desain dibuat sebagai 13 wireframe SVG monokrom berukuran 1280 × 900 px: style guide, beranda, login peserta, registrasi peserta, detail event, dasbor peserta, e-tiket, profil, login admin, dasbor admin, form event, verifikasi pendaftar, dan alur navigasi.

Implementasi memakai Tailwind CSS dengan aksen indigo-violet serta dukungan mode gelap. Perbedaan palet antara wireframe monokrom dan aplikasi berwarna dicatat sebagai keputusan desain: wireframe berfokus pada struktur, sedangkan aplikasi menambahkan identitas visual.

Lima screenshot aplikasi lokal tersedia pada [`../03_Desain_UI_UX/Screenshot`](../03_Desain_UI_UX/Screenshot):

| Halaman | Berkas |
| --- | --- |
| Beranda | [`01-beranda.png`](../03_Desain_UI_UX/Screenshot/01-beranda.png) |
| Detail event | [`02-detail-event.png`](../03_Desain_UI_UX/Screenshot/02-detail-event.png) |
| Login peserta | [`03-login.png`](../03_Desain_UI_UX/Screenshot/03-login.png) |
| Registrasi peserta | [`04-register.png`](../03_Desain_UI_UX/Screenshot/04-register.png) |
| Login admin | [`05-admin-login.png`](../03_Desain_UI_UX/Screenshot/05-admin-login.png) |

## 5. Pengembangan Aplikasi

| Lapisan | Teknologi |
| --- | --- |
| Framework | Laravel 13.38.0 |
| Bahasa | PHP 8.4.28 |
| Basis data | MySQL `event_kita` |
| Tampilan | Blade, Tailwind CSS 4, Vite 8 |
| Pengujian | Pest 5.3 |
| Formatter | Laravel Pint 1.27 |

Struktur utama:

| Path | Isi |
| --- | --- |
| `app/Http/Controllers/` | `AuthController`, `EventController`, `RegistrasiController` |
| `app/Models/` | `User`, `Admin`, `Event`, `Registrasi` |
| `routes/web.php` | 22 route publik, peserta, dan admin |
| `resources/views/` | Layout dan halaman publik, peserta, admin |
| `database/migrations/` | Skema tabel dan foreign key |
| `database/seeders/` | `DatabaseSeeder` dan `AdminSeeder` |
| `tests/Feature/` | Test alur utama EventKita |

Panduan menjalankan aplikasi tersedia pada [`../04_Pengembangan_Aplikasi/README.md`](../04_Pengembangan_Aplikasi/README.md).

## 6. Pengujian Sistem

### 6.1 Ringkasan Hasil

| Pengujian | Hasil |
| --- | --- |
| Test otomatis Pest | 18/18 lulus, 44 assertion |
| Smoke test HTTP | 9/9 sesuai ekspektasi |
| Black-box | 30/30 skenario sesuai ekspektasi |
| UAT internal | 8/8 skenario diterima |
| Validasi SVG | 22/22 valid |
| Validasi Draw.io | 10/10 valid |
| Temuan perbaikan | 8 temuan, seluruhnya selesai |

### 6.2 Cakupan

Test mencakup halaman publik, autentikasi peserta dan admin, pendaftaran event, pencegahan duplikasi, kuota, tanggal selesai, statistik dasbor admin, serta batas kepemilikan event dan verifikasi. Test fitur memakai `RefreshDatabase` dengan SQLite `:memory:` sehingga terisolasi dari database pengembangan.

### 6.3 Temuan yang Diperbaiki

| Temuan | Perbaikan |
| --- | --- |
| `RefreshDatabase` belum aktif | Diaktifkan dan 16 test fitur ditambahkan |
| Statistik dasbor bernilai tetap 0 | Dihitung dari data aktual |
| Pendaftaran belum memvalidasi status, kuota, tanggal, dan duplikasi | Validasi dan transaksi ditambahkan |
| Verifikasi belum dibatasi pada event milik admin | `whereHas('event')` pada daftar dan verifikasi |
| `is_active` belum diperiksa | Login memakai kredensial + `is_active = true` |
| Guest admin diarahkan ke `/login` | `redirectGuestsTo()` membedakan area admin |
| Detail publik belum memfilter `publish` | Query detail menambahkan filter status |
| Pilihan status event lebih sempit dari enum | Form mendukung empat status |

Laporan lengkap: [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md). Rekap: [`../05_Pengujian_Sistem/hasil-pengujian.md`](../05_Pengujian_Sistem/hasil-pengujian.md).

## 7. Kesimpulan dan Saran

### 7.1 Kesimpulan

1. EventKita memenuhi kebutuhan utama publikasi event, pendaftaran peserta, e-tiket, pengelolaan event, dan verifikasi pendaftar.
2. Pemisahan akses peserta dan admin berjalan melalui dua guard autentikasi dan pemeriksaan kepemilikan data.
3. Aturan bisnis pendaftaran ditegakkan di sisi server dan diverifikasi melalui test otomatis.
4. Seluruh test otomatis lulus: 18 test dengan 44 assertion.
5. Aplikasi dapat diakses secara lokal melalui Herd dan publik melalui InfinityFree.
6. Dokumentasi mencakup analisis, rancangan, desain, pengembangan, pengujian, aplikasi final, dan panduan penggunaan.

### 7.2 Saran

1. Tambahkan paginasi dan pencarian pada daftar pendaftar.
2. Tambahkan input catatan verifikasi pada antarmuka agar kolom `catatan` dapat diisi langsung oleh admin.
3. Tambahkan notifikasi email untuk pendaftaran dan hasil verifikasi.
4. Tambahkan verifikasi kehadiran memakai status `hadir` dan pemindaian QR.
5. Tambahkan *rate limiting* pada login serta alur reset kata sandi.
6. Pertimbangkan object storage untuk poster pada hosting dengan filesystem sementara.
7. Lakukan uji beban sebelum dipakai pada event berskala besar.

## 8. Lampiran

### 8.1 Daftar Artefak

| Artefak | Jumlah | Lokasi |
| --- | ---: | --- |
| Dokumen Markdown | 12 | Folder `RPL2_2026_ErrorWeb_EventKita` |
| PDF utama | 4 | 01, 02, 05, dan 07 |
| Wireframe SVG | 13 | [`../03_Desain_UI_UX/Wireframe`](../03_Desain_UI_UX/Wireframe) |
| Diagram SVG | 9 | [`../02_Rancangan_Sistem/Diagram`](../02_Rancangan_Sistem/Diagram) |
| Diagram Draw.io | 10 | [`../02_Rancangan_Sistem/Diagram`](../02_Rancangan_Sistem/Diagram) |
| Screenshot | 5 | [`../03_Desain_UI_UX/Screenshot`](../03_Desain_UI_UX/Screenshot) |

### 8.2 Perintah Verifikasi

```powershell
php artisan test --compact
php artisan route:list --except-vendor
vendor/bin/pint --test
npm run build
```

### 8.3 Tautan

- [README utama](../README.md)
- [Panduan penggunaan](panduan-penggunaan-aplikasi.md)
- [Panduan favicon dan splash](../panduan-favicon-splash.md)
- [Repositori GitHub Ozra](https://github.com/si-oss08/EventKita),[Repositori GitHub Ferdy](https://github.com/ferdimuhammed777-ux/EventKita)
- [Aplikasi publik](https://eventkita.infinityfreeapp.com/)
- [Aplikasi lokal](http://eventkita.test/)
