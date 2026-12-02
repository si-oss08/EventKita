# Hasil Pengujian EventKita

Dokumen ini merupakan rekap ringkas dari [`laporan-pengujian.md`](laporan-pengujian.md). Gunakan halaman ini untuk melihat hasil akhir tanpa membaca seluruh detail laporan.

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Dokumen | Rekap Hasil Pengujian |
| Versi | 1.0 |
| Tanggal | 2 Desember 2026 |
| Sumber | [`laporan-pengujian.md`](laporan-pengujian.md) |

## 1. Ringkasan

| Pengujian | Hasil |
| --- | --- |
| Test otomatis Pest | 18/18 lulus, 0 gagal, 44 assertion |
| Smoke test HTTP | 9/9 sesuai ekspektasi |
| Skenario black-box | 30/30 sesuai ekspektasi |
| UAT internal | 8/8 skenario diterima |
| Validasi SVG | 22/22 valid |
| Validasi Draw.io | 10/10 valid |
| Temuan perbaikan | 8 temuan, seluruhnya selesai |

## 2. Smoke Test HTTP

| Route | Status | Redirect | Hasil |
| --- | ---: | --- | :---: |
| `GET /` | 200 | - | Lulus |
| `GET /login` | 200 | - | Lulus |
| `GET /register` | 200 | - | Lulus |
| `GET /admin/login` | 200 | - | Lulus |
| `GET /dashboard` | 302 | `/login` | Lulus |
| `GET /profile` | 302 | `/login` | Lulus |
| `GET /admin/dashboard` | 302 | `/admin/login` | Lulus |
| `GET /admin/pendaftar` | 302 | `/admin/login` | Lulus |
| `GET /event/tidak-ada` | 404 | - | Lulus |

## 3. Test Otomatis

```text
Tests:      18 passed (44 assertions)
Duration:   ±1,2 detik
```

| Berkas | Jumlah test | Cakupan |
| --- | ---: | --- |
| `tests/Feature/EventKitaTest.php` | 16 | Publik, autentikasi, pendaftaran, dasbor, verifikasi |
| `tests/Feature/ExampleTest.php` | 1 | Halaman utama merespons 200 |
| `tests/Unit/ExampleTest.php` | 1 | Validasi dasar framework |
| **Total** | **18** | - |

Cakupan test fitur:

- Halaman utama hanya menampilkan event `publish`.
- Detail event draft dan slug tidak dikenal menghasilkan 404.
- Guest area peserta diarahkan ke `/login`; guest area admin ke `/admin/login`.
- Admin aktif dapat login, admin nonaktif ditolak.
- Pendaftaran berhasil, duplikasi ditolak, kuota penuh ditolak, event selesai ditolak, event draft ditolak.
- Statistik dasbor admin sesuai data aktual.
- Admin hanya melihat dan memverifikasi pendaftar dari event miliknya.

## 4. Temuan yang Sudah Diperbaiki

| ID | Temuan | Status |
| --- | --- | :---: |
| DEF-01 | Guest admin diarahkan ke `/login`, bukan `/admin/login` | Selesai |
| DEF-02 | Statistik registrasi dan approval bernilai tetap 0 | Selesai |
| DEF-03 | Pendaftaran belum memeriksa status, kuota, tanggal, dan duplikasi | Selesai |
| DEF-04 | Verifikasi belum dibatasi pada event milik admin | Selesai |
| DEF-05 | `is_active` belum diperiksa saat login admin | Selesai |
| DEF-06 | Detail publik belum memfilter status `publish` | Selesai |
| DEF-07 | Pilihan status event lebih sempit dari enum database | Selesai |
| DEF-08 | Test fitur gagal karena skema database test belum dimigrasi | Selesai |

## 5. Catatan

- Angka pada halaman ini berasal dari pengujian terakhir yang terdokumentasi.
- Bila kode, dependensi, atau konfigurasi berubah, jalankan ulang `php artisan test --compact` dan perbarui laporan utama.
- Detail skenario dan bukti tersedia pada [`laporan-pengujian.md`](laporan-pengujian.md).
