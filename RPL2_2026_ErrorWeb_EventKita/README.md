# RPL2 2026 — Kelompok ErrorWeb

**Platform Pendaftaran dan Manajemen Event Berbasis Web (EventKita)**

| Atribut | Keterangan |
| --- | --- |
| Kelompok | ErrorWeb — Kelas 5.2 |
| Anggota | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058) |
| Dosen Pengampu | Zikrul Khalid |
| Teknologi | Laravel 13.38.0, PHP 8.4.28, MySQL, Tailwind CSS 4, Vite |
| Aplikasi publik | <https://eventkita.infinityfreeapp.com/> |
| Aplikasi lokal | <http://eventkita.test/> |
| Repositori | <https://github.com/si-oss08/EventKita>, <https://github.com/ferdimuhammed777-ux/EventKita> |

## Struktur Folder

| Folder | Isi | Status |
| --- | --- | --- |
| `01_Analisis_Kebutuhan` | Latar belakang, identifikasi masalah, kebutuhan fungsional/non-fungsional, aturan bisnis, SRS | Selesai (MD & PDF) |
| `02_Rancangan_Sistem` | Arsitektur, modul, basis data, DFD, ERD, UML, activity diagram, Mermaid, Draw.io | Selesai (MD & PDF) |
| `03_Desain_UI_UX` | Prinsip desain, style guide, komponen, wireframe SVG, screenshot aplikasi | Selesai |
| `04_Pengembangan_Aplikasi` | Tautan repositori, teknologi, struktur kode, modul, cara menjalankan | Selesai |
| `05_Pengujian_Sistem` | Laporan pengujian, hasil otomatis, black-box, UAT, temuan dan perbaikan | Selesai (MD & PDF) |
| `06_Aplikasi_Final` | Tautan aplikasi, akun demo, verifikasi hosting, checklist | Aktif — <https://eventkita.infinityfreeapp.com/> |
| `07_Laporan_Akhir` | Panduan penggunaan aplikasi dan laporan akhir proyek | Selesai (MD & PDF) |

## Dokumen Utama

| Tahap | Dokumen |
| --- | --- |
| Analisis kebutuhan | [analisis-kebutuhan.md](01_Analisis_Kebutuhan/analisis-kebutuhan.md) | [PDF](01_Analisis_Kebutuhan/analisis-kebutuhan.pdf) |
| Rancangan sistem | [rancangan-sistem.md](02_Rancangan_Sistem/rancangan-sistem.md) | [PDF](02_Rancangan_Sistem/rancangan-sistem.pdf) |
| Diagram sistem | [diagram-mermaid.md](02_Rancangan_Sistem/diagram-mermaid.md) | [Draw.io](02_Rancangan_Sistem/Diagram) |
| Desain UI/UX | [Wireframe](03_Desain_UI_UX/Wireframe) | [Screenshot](03_Desain_UI_UX/Screenshot) | [Panduan](03_Desain_UI_UX/README.md) |
| Pengembangan aplikasi | [README](04_Pengembangan_Aplikasi/README.md) | [GitHub](https://github.com/si-oss08/EventKita) |
| Pengujian sistem | [laporan-pengujian.md](05_Pengujian_Sistem/laporan-pengujian.md) | [PDF](05_Pengujian_Sistem/laporan-pengujian.pdf) | [Rekap](05_Pengujian_Sistem/hasil-pengujian.md) |
| Aplikasi final | [README](06_Aplikasi_Final/README.md) | [Aplikasi publik](https://eventkita.infinityfreeapp.com/) |
| Panduan penggunaan | [panduan-penggunaan-aplikasi.md](07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) | [PDF](07_Laporan_Akhir/panduan-penggunaan-aplikasi.pdf) |
| Laporan akhir | [laporan-akhir.md](07_Laporan_Akhir/laporan-akhir.md) |
| Favicon & splash | [panduan-favicon-splash.md](panduan-favicon-splash.md) |

## Ringkasan Aplikasi

EventKita adalah aplikasi web untuk mengelola siklus pendaftaran event: publikasi event, registrasi akun peserta, pendaftaran event, penerbitan e-tiket, serta verifikasi pendaftar oleh admin. Aplikasi memakai dua guard autentikasi: `web` untuk peserta dan `admin` untuk penyelenggara.

Fitur utama:

1. Halaman publik berisi daftar event berstatus `publish` dan detail event berdasarkan `slug`.
2. Registrasi, login, logout, dan pembaruan profil peserta.
3. Dasbor peserta berisi riwayat pendaftaran dan tautan e-tiket.
4. Pendaftaran event dengan pencegahan duplikasi, pemeriksaan kuota, dan validasi tanggal.
5. E-tiket dengan kode registrasi unik berformat `EVT-XXXXXXXX`.
6. Login admin memakai guard terpisah dan memeriksa status `is_active`.
7. Dasbor admin berisi statistik event, pendaftaran, dan approval.
8. Pembuatan serta pembaruan event, termasuk unggah poster.
9. Verifikasi pendaftar menjadi `diterima` atau `ditolak` disertai catatan.

## Catatan

- Kode aplikasi berada langsung di root repository Laravel; folder `04_Pengembangan_Aplikasi` hanya memuat dokumentasi dan tautan.
- Seluruh diagram pada `02_Rancangan_Sistem/Diagram` tersedia dalam format SVG (untuk dibaca/dicetak) dan `.drawio` (untuk diedit). File `EventKita-semua-diagram.drawio` memuat kesembilan diagram dalam satu berkas.
- Wireframe UI/UX berjumlah 13 SVG. Screenshot aplikasi berjumlah 5 PNG dan diambil dari aplikasi lokal `http://eventkita.test`.
- Tidak ada video demonstrasi. Aplikasi final dapat diakses pada tautan hosting di atas.
