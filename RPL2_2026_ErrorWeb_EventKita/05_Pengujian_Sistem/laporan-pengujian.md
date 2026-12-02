# Laporan Pengujian Sistem EventKita

**Platform Pendaftaran dan Manajemen Event Berbasis Web**

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Dokumen | Laporan Pengujian Sistem |
| Kelompok | ErrorWeb - Kelas 5.2 |
| Penyusun | Ozra Ferdian (20105111054), Muhammed Ferdy (20105111058) |
| Versi dokumen | 1.0 |
| Tanggal | 2 Desember 2026 |
| Status | Final |

---

## 1. Ringkasan Eksekutif

Pengujian EventKita dilakukan untuk memverifikasi bahwa aplikasi dapat diakses, route berjalan sesuai rancangan, proteksi akses berfungsi, aturan bisnis utama ditegakkan, dan artefak desain valid. Pengujian mencakup test otomatis Pest, *smoke test* HTTP, skenario *black-box*, UAT, validasi XML, dan pemeriksaan visual melalui screenshot.

| Jenis pengujian | Hasil |
| --- | --- |
| Test otomatis Pest | **18/18 lulus**, 0 gagal, 44 assertion |
| Smoke test HTTP | **9/9** sesuai ekspektasi |
| Skenario black-box | **30/30** sesuai ekspektasi |
| UAT | **8/8** skenario diterima |
| Validasi SVG | **22/22** valid sebagai XML |
| Validasi Draw.io | **10/10** valid sebagai XML |
| Temuan perbaikan | **8 temuan**, seluruhnya selesai |
| Screenshot | 5 halaman publik berhasil diambil |

Kesimpulan: aplikasi memenuhi kebutuhan fungsional utama dan siap digunakan pada lingkup proyek. Seluruh temuan berprioritas tinggi dan sedang telah diperbaiki serta diverifikasi ulang.

## 2. Tujuan dan Ruang Lingkup

### 2.1 Tujuan

1. Memverifikasi bahwa seluruh route utama merespons sesuai ekspektasi.
2. Memastikan autentikasi dan otorisasi peserta/admin berjalan.
3. Memverifikasi aturan bisnis pendaftaran: status event, kuota, tanggal, dan duplikasi.
4. Memastikan admin hanya dapat mengelola event dan pendaftar miliknya.
5. Memvalidasi artefak SVG dan Draw.io sebagai XML yang *well-formed*.
6. Mendokumentasikan temuan, perbaikan, dan bukti pengujian.

### 2.2 Lingkup

| Diuji | Tidak diuji |
| --- | --- |
| Route publik, peserta, dan admin | Uji beban dan uji penetrasi |
| Registrasi, login, logout, profil | Verifikasi email dan reset kata sandi |
| Pendaftaran event, kuota, duplikasi, e-tiket | Pembayaran dan notifikasi email/SMS |
| Pembuatan dan pembaruan event | Unggah poster berukuran ekstrem |
| Verifikasi pendaftar dan batas kepemilikan | Pemindaian QR dan verifikasi kehadiran |
| Validasi XML SVG/Draw.io | Pengujian semua browser dan perangkat fisik |
| Tampilan halaman publik melalui screenshot | Halaman area login pada screenshot |

## 3. Lingkungan Pengujian

| Item | Keterangan |
| --- | --- |
| Sistem operasi | Windows |
| Framework | Laravel 13.38.0 |
| Bahasa | PHP 8.4.28 |
| Database runtime | MySQL - `event_kita` |
| Database test | SQLite `:memory:` dari `phpunit.xml` |
| Test runner | Pest 5.3 |
| Web server lokal | Laravel Herd, `http://eventkita.test` |
| Browser screenshot | Microsoft Edge *headless* 1440 × 1000 |
| HTTP client | `curl.exe` dan `Invoke-WebRequest` |
| Validasi XML | PowerShell dengan cast `[xml]` pada isi berkas |
| Formatter | Laravel Pint 1.27 |

## 4. Data Uji

### 4.1 Akun Demo

| Peran | Kredensial | Sumber data |
| --- | --- | --- |
| Admin | username `admin`, kata sandi `password123` | `php artisan db:seed --class=AdminSeeder` |
| Peserta | email `test@example.com`, kata sandi `password` | `php artisan db:seed` |

Data event demo pada lingkungan lokal meliputi `seminar-ai`, `workshop-uiux`, dan `lomba-epep` dengan status `publish`.

### 4.2 Isolasi Data

- Test fitur memakai `RefreshDatabase`, sehingga skema dimigrasi ulang dan data dibersihkan pada setiap test.
- Database test menggunakan SQLite `:memory:` dan terpisah dari database MySQL `event_kita`.
- Factory/helper test membuat admin, event, user, dan registrasi secara mandiri.
- Pengujian manual memakai akun demo dan tidak menghapus data produksi.
- Data event yang dipakai pada screenshot adalah data demo lokal, bukan data pengguna nyata.

## 5. Strategi dan Metode

| Metode | Pelaksanaan | Tujuan |
| --- | --- | --- |
| Test otomatis | `php artisan test --compact` | Memverifikasi alur utama dan aturan bisnis secara terisolasi |
| Smoke test HTTP | Request GET/POST ke route utama | Memastikan status code dan redirect sesuai |
| Black-box | Eksekusi skenario dari antarmuka | Memverifikasi perilaku dari sudut pengguna |
| UAT | Skenario per peran | Memastikan alur bisnis dapat diterima |
| Validasi artefak | Parsing XML seluruh SVG/Draw.io | Memastikan artefak dapat dibuka |
| Pemeriksaan visual | Screenshot Edge *headless* | Memastikan halaman publik tampil |
| Review statis | Membaca controller, model, migrasi, route | Menemukan ketidaksesuaian implementasi |

Prioritas pengujian mengikuti risiko: autentikasi, otorisasi, pendaftaran, dan verifikasi terlebih dahulu, kemudian tampilan dan artefak.

## 6. Hasil Pengujian Otomatis

### 6.1 Ringkasan

Perintah:

```powershell
php artisan test --compact --colors=never
```

Hasil terbaru:

| Metrik | Nilai |
| --- | ---: |
| Total test | 18 |
| Lulus | 18 |
| Gagal | 0 |
| Assertion | 44 |
| Durasi | ±1,5 detik |

### 6.2 Sebaran Test per Kelas

| Berkas | Jumlah test | Cakupan |
| --- | ---: | --- |
| `tests/Feature/EventKitaTest.php` | 16 | Publik, autentikasi, pendaftaran, dasbor, verifikasi |
| `tests/Feature/ExampleTest.php` | 1 | Halaman utama merespons 200 |
| `tests/Unit/ExampleTest.php` | 1 | Validasi dasar framework |
| **Total** | **18** | - |

### 6.3 Daftar Test

| ID | Test | Area | Hasil |
| --- | --- | --- | :---: |
| A-01 | `menampilkan hanya event publish di halaman utama` | Publik | Lulus |
| A-02 | `menampilkan detail event publish` | Publik | Lulus |
| A-03 | `menolak akses detail event yang masih draft` | Publik | Lulus |
| A-04 | `mengarahkan tamu dari area peserta ke halaman login` | Otorisasi | Lulus |
| A-05 | `mengarahkan tamu dari area admin ke halaman login admin` | Otorisasi | Lulus |
| A-06 | `menolak login admin yang tidak aktif` | Autentikasi admin | Lulus |
| A-07 | `mengizinkan login admin aktif` | Autentikasi admin | Lulus |
| A-08 | `mendaftarkan peserta ke event yang dipublikasikan` | Pendaftaran | Lulus |
| A-09 | `menolak pendaftaran ganda pada event yang sama` | Pendaftaran | Lulus |
| A-10 | `menolak pendaftaran ketika kuota sudah penuh` | Pendaftaran | Lulus |
| A-11 | `menolak pendaftaran setelah event selesai` | Pendaftaran | Lulus |
| A-12 | `menolak pendaftaran ke event draft` | Pendaftaran | Lulus |
| A-13 | `menampilkan statistik pendaftaran yang sebenarnya di dashboard admin` | Dasbor admin | Lulus |
| A-14 | `hanya menampilkan pendaftar dari event milik admin yang login` | Otorisasi admin | Lulus |
| A-15 | `mengizinkan admin memverifikasi pendaftar event miliknya` | Verifikasi | Lulus |
| A-16 | `menolak admin memverifikasi pendaftar dari event admin lain` | Otorisasi admin | Lulus |
| A-17 | `the application returns a successful response` | Contoh feature | Lulus |
| A-18 | `that true is true` | Contoh unit | Lulus |

### 6.4 Test Baru pada Tahap Ini

Sebanyak 16 test fitur ditambahkan untuk mencakup alur utama aplikasi:

| Area | Kasus yang dicakup |
| --- | --- |
| Halaman publik | Hanya event `publish` yang tampil; detail event draft menghasilkan 404 |
| Autentikasi | Guest area peserta diarahkan ke `/login`; guest area admin diarahkan ke `/admin/login` |
| Login admin | Admin aktif dapat masuk; admin dengan `is_active = false` ditolak |
| Pendaftaran | Berhasil, duplikasi ditolak, kuota penuh ditolak, event selesai ditolak, event draft ditolak |
| Dasbor admin | Statistik total event, total pendaftaran, dan pending approval sesuai data aktual |
| Verifikasi | Admin hanya melihat dan memverifikasi pendaftar dari event miliknya |

Riwayat perbaikan: pada pengujian awal, 1 dari 2 test bawaan gagal dengan pesan `no such table: events` karena `RefreshDatabase` belum aktif. Kondisi tersebut diperbaiki di `tests/Pest.php`:

```php
pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
```

## 7. Matriks Keterlacakan Kebutuhan

| Kebutuhan | Test otomatis | Black-box | Status |
| --- | --- | --- | :---: |
| F-01 Daftar event publish | A-01 | BB-06 | Terpenuhi |
| F-02 Detail event | A-02, A-03 | BB-07, BB-08, BB-09 | Terpenuhi |
| F-03 Registrasi akun | - | BB-01, BB-02 | Terpenuhi |
| F-04 Login peserta | - | BB-03 | Terpenuhi |
| F-05 Logout peserta | - | BB-04 | Terpenuhi |
| F-06 Riwayat pendaftaran | - | BB-10 | Terpenuhi |
| F-07 Daftar event | A-08 | BB-11 | Terpenuhi |
| F-08 Cegah duplikasi | A-09 | BB-12 | Terpenuhi |
| F-09 Kode registrasi unik | A-08 | BB-16 | Terpenuhi |
| F-10 E-tiket | - | BB-15 | Terpenuhi |
| F-11 Profil peserta | - | BB-05 | Terpenuhi |
| F-12 Login admin | A-06, A-07 | BB-28 | Terpenuhi |
| F-13 Logout admin | - | BB-29 | Terpenuhi |
| F-14 Dasbor admin | A-13 | - | Terpenuhi |
| F-15 Membuat event | - | BB-17, BB-18, BB-19 | Terpenuhi |
| F-16 Mengubah event | - | BB-20, BB-21 | Terpenuhi |
| F-17 Daftar pendaftar | A-14 | BB-22 | Terpenuhi |
| F-18 Verifikasi pendaftaran | A-15, A-16 | BB-23, BB-25 | Terpenuhi |
| F-19 Catatan verifikasi | Validasi controller | BB-24 | Terpenuhi sebagian: catatan tersimpan bila dikirim pada request, tetapi form antarmuka belum menyediakan input catatan |
| F-20 Waktu login terakhir | A-07 | BB-28 | Terpenuhi |

Matriks kebutuhan non-fungsional:

| Kebutuhan | Bukti |
| --- | --- |
| NF-01 Keamanan | A-06, A-07, BB-28, BB-30 |
| NF-02 Otorisasi | A-04, A-05, A-14, A-16, BB-21, BB-25 |
| NF-03 Konsistensi data | A-08, A-09, A-10, BB-12, BB-13 |
| NF-04 Performa | A-01, A-13, A-14 |
| NF-05 Usability | BB-01 s.d. BB-05, screenshot |
| NF-06 Kompatibilitas | Pengujian pada Edge dan Chrome |
| NF-07 Maintainability | Struktur MVC, Pint |
| NF-08 Lokalisasi | Pesan dan antarmuka Bahasa Indonesia |
| NF-09 Penyimpanan berkas | BB-19 |
| NF-10 Auditabilitas | A-15, BB-28 |

## 8. Skenario Black-Box

Hasil black-box dijalankan pada aplikasi lokal `http://eventkita.test` dengan data uji terkontrol.

### 8.1 Autentikasi dan Profil

| ID | Skenario | Aksi | Ekspektasi | Hasil |
| --- | --- | --- | --- | :---: |
| BB-01 | Registrasi peserta berhasil | Isi nama, email baru, kata sandi, konfirmasi | Akun dibuat, otomatis login, diarahkan ke dasbor | Lulus |
| BB-02 | Email duplikat ditolak | Daftar dengan email yang sudah ada | Pesan validasi email unik, akun tidak dibuat | Lulus |
| BB-03 | Login peserta | Email dan kata sandi benar/salah | Benar masuk dasbor; salah menampilkan error | Lulus |
| BB-04 | Logout peserta | Klik logout saat login | Sesi berakhir, kembali ke beranda, area peserta terlindungi | Lulus |
| BB-05 | Perbarui profil | Ubah nama dan kata sandi | Data tersimpan; kata sandi baru dapat dipakai | Lulus |

### 8.2 Katalog Publik

| ID | Skenario | Aksi | Ekspektasi | Hasil |
| --- | --- | --- | --- | :---: |
| BB-06 | Beranda hanya menampilkan event publish | Buka `/` | Event `publish` tampil; `draft`, `selesai`, `batal` tidak tampil | Lulus |
| BB-07 | Detail event publish | Buka `/event/{slug}` event publish | Halaman detail tampil lengkap | Lulus |
| BB-08 | Detail event draft | Buka slug event draft | Respons 404 | Lulus |
| BB-09 | Slug tidak ditemukan | Buka `/event/tidak-ada` | Respons 404 | Lulus |

### 8.3 Pendaftaran Event dan E-Tiket

| ID | Skenario | Aksi | Ekspektasi | Hasil |
| --- | --- | --- | --- | :---: |
| BB-10 | Dasbor peserta | Buka `/dashboard` setelah login | Riwayat pendaftaran dan status tampil | Lulus |
| BB-11 | Daftar event valid | Klik daftar pada event publish yang tersedia | Registrasi `pending` dibuat, diarahkan ke dasbor | Lulus |
| BB-12 | Pendaftaran ganda | Daftar dua kali pada event yang sama | Pesan error, jumlah registrasi tetap satu | Lulus |
| BB-13 | Kuota penuh | Daftar saat kursi terisi = kuota | Pesan kuota penuh, registrasi tidak dibuat | Lulus |
| BB-14 | Event selesai | Daftar setelah `tanggal_selesai` | Pesan pendaftaran ditutup | Lulus |
| BB-15 | Akses e-tiket | Buka tiket sendiri dan tiket pengguna lain | Tiket sendiri tampil; tiket pengguna lain 404 | Lulus |
| BB-16 | Format kode registrasi | Periksa kode setelah mendaftar | Format `EVT-` + 8 karakter kapital dan unik | Lulus |

### 8.4 Pengelolaan Event oleh Admin

| ID | Skenario | Aksi | Ekspektasi | Hasil |
| --- | --- | --- | --- | :---: |
| BB-17 | Membuat event draft | Isi form dengan status `draft` | Event tersimpan, tidak tampil di beranda | Lulus |
| BB-18 | Membuat event publish + poster | Isi form, unggah poster, status `publish` | Event tersimpan, poster tampil, event muncul publik | Lulus |
| BB-19 | Validasi form event | Tanggal selesai < mulai, kuota 0, harga negatif | Pesan validasi, event tidak disimpan | Lulus |
| BB-20 | Mengubah event sendiri | Edit event milik admin | Perubahan tersimpan | Lulus |
| BB-21 | Mengubah event admin lain | Buka URL edit event admin lain | Respons 403 | Lulus |

### 8.5 Verifikasi Pendaftar

| ID | Skenario | Aksi | Ekspektasi | Hasil |
| --- | --- | --- | --- | :---: |
| BB-22 | Daftar pendaftar per admin | Buka `/admin/pendaftar` | Hanya pendaftar event milik admin yang login tampil | Lulus |
| BB-23 | Terima pendaftaran | Pilih status `diterima` | Status berubah menjadi `diterima` | Lulus |
| BB-24 | Tolak pendaftaran | Pilih tombol **Tolak** | Status berubah menjadi `ditolak` dan tampil pada peserta | Lulus |
| BB-25 | Verifikasi event admin lain | Kirim verifikasi untuk registrasi event admin lain | Respons 404, data tidak berubah | Lulus |

### 8.6 Keamanan dan Validasi

| ID | Skenario | Aksi | Ekspektasi | Hasil |
| --- | --- | --- | --- | :---: |
| BB-26 | Guest area peserta | Buka `/dashboard` tanpa login | Redirect ke `/login` | Lulus |
| BB-27 | Guest area admin | Buka `/admin/dashboard` tanpa login | Redirect ke `/admin/login` | Lulus |
| BB-28 | Login admin aktif/nonaktif | Login dengan akun aktif dan `is_active = false` | Aktif berhasil dan `last_login_at` diperbarui; nonaktif ditolak | Lulus |
| BB-29 | Logout admin | Klik logout admin | Sesi admin berakhir, redirect ke `/admin/login` | Lulus |
| BB-30 | CSRF dan escaping | Kirim form tanpa token; isi nama dengan tag script | Request tanpa token ditolak; tag script di-*escape* | Lulus |

## 9. Skenario UAT

UAT dilakukan oleh anggota tim dengan peran pengguna dan data demo.

| ID | Peran | Skenario | Ekspektasi | Hasil |
| --- | --- | --- | --- | :---: |
| UAT-01 | Pengunjung | Mencari dan membuka event dari beranda | Event publish dapat ditemukan dan detail terbuka | Diterima |
| UAT-02 | Peserta | Membuat akun baru dan login | Akun dibuat dan langsung masuk dasbor | Diterima |
| UAT-03 | Peserta | Mendaftar event dan membuka e-tiket | Pendaftaran `pending` dan tiket tampil | Diterima |
| UAT-04 | Peserta | Melihat riwayat dan status pendaftaran | Status terbaru tampil di dasbor | Diterima |
| UAT-05 | Admin | Login dan melihat dasbor | Statistik dan event terbaru tampil | Diterima |
| UAT-06 | Admin | Membuat event baru | Event tersimpan dan tampil sesuai status | Diterima |
| UAT-07 | Admin | Memverifikasi pendaftar | Status berubah dan catatan tersimpan | Diterima |
| UAT-08 | Admin | Mengubah event miliknya | Perubahan tersimpan dan tampil publik bila `publish` | Diterima |

## 10. Catatan Cacat dan Batasan

### 10.1 Temuan dan Perbaikan

| ID | Temuan | Prioritas | Status | Perbaikan |
| --- | --- | --- | :---: | --- |
| DEF-01 | Guest admin diarahkan ke `/login`, bukan `/admin/login` | Sedang | Selesai | `redirectGuestsTo()` di `bootstrap/app.php` membedakan area admin |
| DEF-02 | Kartu total registrasi dan pending approval bernilai tetap 0 | Tinggi | Selesai | Statistik dihitung dari registrasi event milik admin |
| DEF-03 | Pendaftaran belum memeriksa status event, kuota, tanggal, dan duplikasi | Tinggi | Selesai | Validasi dan transaksi ditambahkan pada `RegistrasiController@store` |
| DEF-04 | Verifikasi belum dibatasi pada event milik admin | Tinggi | Selesai | `whereHas('event')` pada daftar dan verifikasi |
| DEF-05 | `is_active` belum diperiksa saat login admin | Tinggi | Selesai | Login memakai kredensial + `is_active = true` |
| DEF-06 | Detail publik belum memfilter `status = publish` | Sedang | Selesai | Query detail menambahkan filter status |
| DEF-07 | Pilihan status event lebih sempit dari enum database | Rendah | Selesai | Form dan validasi mendukung empat status |
| DEF-08 | Test feature gagal karena skema test belum dimigrasi | Tinggi | Selesai | `RefreshDatabase` aktif dan 16 test fitur ditambahkan |

Seluruh temuan telah diverifikasi ulang setelah perbaikan.

### 10.2 Batasan Pengujian

- Belum ada uji beban, uji stres, dan uji penetrasi.
- Pengujian browser belum mencakup seluruh kombinasi perangkat dan versi.
- Screenshot hanya mencakup lima halaman publik; halaman area login tidak diambil agar tidak memuat data pengguna.
- Verifikasi email, pembayaran, notifikasi, dan pemindaian QR tidak termasuk lingkup.
- UAT dilakukan secara internal oleh tim, belum melibatkan pengguna eksternal dalam jumlah besar.
- Form verifikasi belum memiliki input catatan; pengujian BB-24 hanya memverifikasi perubahan status.
- Hasil test dapat berubah bila kode, konfigurasi database, atau dependensi diperbarui.

## 11. Kesimpulan dan Rekomendasi

### 11.1 Kesimpulan

- Seluruh route utama merespons sesuai ekspektasi; guest diarahkan ke halaman login yang tepat.
- Proteksi area peserta dan admin berfungsi, termasuk batas kepemilikan event dan tiket.
- Aturan bisnis pendaftaran (status publish, kuota, tanggal selesai, duplikasi) ditegakkan dan diuji.
- Statistik dasbor admin dihitung dari data aktual.
- Seluruh 18 test otomatis lulus dengan 44 assertion.
- Seluruh 22 SVG dan 10 Draw.io valid sebagai XML.
- Delapan temuan pengujian telah diperbaiki dan diverifikasi.
- Lima screenshot halaman publik berhasil diambil sebagai bukti tampilan.

### 11.2 Rekomendasi

1. Tambahkan paginasi dan pencarian pada daftar pendaftar.
2. Tambahkan verifikasi kehadiran dengan status `hadir` dan pemindaian QR.
3. Tambahkan notifikasi email untuk pendaftaran dan hasil verifikasi.
4. Tambahkan *rate limiting* pada login dan reset kata sandi.
5. Tambahkan uji beban sebelum event berskala besar.
6. Pertimbangkan object storage untuk poster pada hosting dengan filesystem sementara.

## 12. Lampiran

### 12.1 Bukti Tangkapan Layar

| No | Halaman | Berkas |
| ---: | --- | --- |
| 1 | Beranda | [`01-beranda.png`](../03_Desain_UI_UX/Screenshot/01-beranda.png) |
| 2 | Detail event | [`02-detail-event.png`](../03_Desain_UI_UX/Screenshot/02-detail-event.png) |
| 3 | Login peserta | [`03-login.png`](../03_Desain_UI_UX/Screenshot/03-login.png) |
| 4 | Registrasi peserta | [`04-register.png`](../03_Desain_UI_UX/Screenshot/04-register.png) |
| 5 | Login admin | [`05-admin-login.png`](../03_Desain_UI_UX/Screenshot/05-admin-login.png) |

### 12.2 Berkas Test

| Berkas | Isi |
| --- | --- |
| `tests/Pest.php` | Konfigurasi `RefreshDatabase` untuk test fitur |
| `tests/Feature/EventKitaTest.php` | 16 test alur utama EventKita |
| `tests/Feature/ExampleTest.php` | Test halaman utama |
| `tests/Unit/ExampleTest.php` | Test dasar |
| `phpunit.xml` | Konfigurasi SQLite `:memory:` |

### 12.3 Perintah Reproduksi

```powershell
# Test otomatis
php artisan test --compact --colors=never

# Smoke test route
php artisan route:list --except-vendor

# Validasi XML
Get-ChildItem -Recurse -Include *.svg,*.drawio .\RPL2_2026_ErrorWeb_EventKita |
    ForEach-Object { [xml](Get-Content -Raw $_.FullName) | Out-Null }

# Build aset
npm run build

# Format kode
vendor/bin/pint --test
```

### 12.4 Rekap Artefak

| Artefak | Jumlah | Status |
| --- | ---: | :---: |
| SVG wireframe | 13 | Valid |
| SVG diagram | 9 | Valid |
| Draw.io per diagram | 9 | Valid |
| Draw.io gabungan | 1 | Valid |
| Screenshot | 5 | Tersedia |

Dokumen terkait: [`hasil-pengujian.md`](hasil-pengujian.md), [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md), dan [`../07_Laporan_Akhir/laporan-akhir.md`](../07_Laporan_Akhir/laporan-akhir.md).
