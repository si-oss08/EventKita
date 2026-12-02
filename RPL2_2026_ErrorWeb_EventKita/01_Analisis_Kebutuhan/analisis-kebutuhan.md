# Analisis Kebutuhan Sistem EventKita

**Platform Pendaftaran dan Manajemen Event Berbasis Web**

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Kelompok | ErrorWeb - Kelas 5.2 |
| Penyusun | Ozra Ferdian (20105111054), Muhammed Ferdy (20105111058) |
| Dosen Pengampu | Zikrul Khalid |
| Versi dokumen | 1.0 |
| Tanggal | 2 Desember 2026 |
| Status | Final |

---

## 1. Pendahuluan

### 1.1 Latar Belakang

Penyelenggaraan event di lingkungan kampus dan komunitas masih banyak dilakukan secara manual: informasi disebarkan melalui pesan singkat atau media sosial, pendaftaran dicatat pada formulir kertas atau spreadsheet, dan verifikasi peserta dilakukan menggunakan daftar cetak. Cara tersebut menyulitkan peserta untuk menemukan event yang tersedia, menyulitkan penyelenggara untuk memantau kuota dan pendaftar, serta membuat status pendaftaran sulit dipantau.

EventKita dirancang sebagai platform web yang menyatukan publikasi event, pendaftaran peserta, penerbitan e-tiket, pengelolaan event, dan verifikasi pendaftar dalam satu sistem. Aplikasi dibangun menggunakan Laravel 13, Blade, Tailwind CSS, dan MySQL sebagai proyek mata kuliah Rekayasa Perangkat Lunak 2.

Dokumen ini berfungsi sebagai *Software Requirements Specification* (SRS) ringkas. Setiap kebutuhan diberi identitas unik agar dapat dirujuk pada rancangan sistem, implementasi, dan pengujian.

### 1.2 Identifikasi Masalah

| No | Masalah | Dampak | Kebutuhan terkait |
| ---: | --- | --- | --- |
| 1 | Informasi event tersebar di banyak kanal | Peserta melewatkan event yang sesuai | F-01, F-02 |
| 2 | Pendaftaran dicatat manual | Data ganda, rekap lambat, kuota tidak akurat | F-07, F-08, BR-10 |
| 3 | Tidak ada bukti pendaftaran terpusat | Peserta kesulitan membuktikan pendaftaran | F-09, F-10 |
| 4 | Verifikasi pendaftar tidak terstruktur | Status peserta sulit dipantau dan dipertanggungjawabkan | F-17, F-18, F-19 |
| 5 | Penyelenggara tidak memiliki dasbor ringkas | Sulit memantau event dan pendaftaran | F-14 |
| 6 | Hak akses peserta dan admin belum dipisahkan dengan jelas | Data antarperan berpotensi saling bocor | F-12, NF-01, NF-02 |
| 7 | Dokumentasi perencanaan dan pengujian belum lengkap | Proyek sulit dievaluasi dan dipelihara | NF-07, NF-10 |

### 1.3 Tujuan

1. Membangun aplikasi web EventKita yang mendukung publikasi event, pendaftaran peserta, e-tiket, pengelolaan event, dan verifikasi pendaftar.
2. Memisahkan area publik, area peserta, dan area admin melalui autentikasi serta otorisasi yang jelas.
3. Mencegah pendaftaran ganda dan pendaftaran melebihi kuota melalui validasi di sisi server.
4. Menyediakan e-tiket digital yang hanya dapat diakses oleh pemilik pendaftaran.
5. Mendokumentasikan kebutuhan sistem dalam daftar kebutuhan fungsional, non-fungsional, aturan bisnis, dan matriks keterlacakan yang dapat diuji.
6. Menyelesaikan seluruh tahapan RPL 2 dari analisis kebutuhan hingga laporan akhir.

### 1.4 Manfaat

| Aktor | Manfaat |
| --- | --- |
| Pengunjung | Melihat daftar event yang dipublikasikan dan membaca detail event tanpa harus membuat akun |
| Peserta | Mendaftar event secara online, memperoleh e-tiket, dan memantau status pendaftaran |
| Admin/Penyelenggara | Membuat dan mengubah event, memantau statistik, serta memverifikasi pendaftar |
| Akademik | Menjadi studi kasus penerapan SDLC, perancangan basis data, dan pengujian perangkat lunak |

### 1.5 Ruang Lingkup

| Termasuk | Tidak termasuk |
| --- | --- |
| Landing page dan detail event publik | Pembayaran online dan status pembayaran |
| Registrasi, login, logout, dan profil peserta | Notifikasi email/SMS dan verifikasi email |
| Dasbor peserta dan riwayat pendaftaran | Reset kata sandi dan pembatasan laju login |
| Pendaftaran event, pencegahan duplikasi, dan e-tiket | Pemindaian QR fisik dan verifikasi kehadiran |
| Login admin dengan guard terpisah | Aplikasi mobile native |
| Dasbor admin, pembuatan, dan pembaruan event | Moderasi multi-admin dan pengelolaan kategori |
| Verifikasi pendaftar dan keputusan terima/tolak | Ekspor laporan CSV/PDF dan uji beban |
| Dokumentasi analisis, rancangan, desain, pengujian, dan laporan akhir | Video demonstrasi |

### 1.6 Gambaran Umum Sistem

EventKita adalah aplikasi web *server-side rendered* yang menghubungkan pengunjung, peserta, dan admin penyelenggara. Pengunjung dapat melihat event yang berstatus `publish`; peserta yang sudah login dapat mendaftar dan membuka e-tiket; admin mengelola event miliknya dan memverifikasi pendaftar.

| Aspek | Keterangan |
| --- | --- |
| Nama sistem | EventKita |
| Jenis aplikasi | Web application (server-side rendered) |
| Framework | Laravel 13.38.0, PHP 8.4 |
| Tampilan | Blade + Tailwind CSS 4 + Vite |
| Basis data | MySQL `event_kita` (Eloquent ORM) |
| Autentikasi | Session-based; guard `web` untuk peserta dan guard `admin` untuk admin |
| Bahasa antarmuka | Bahasa Indonesia |
| Lingkungan lokal | Laravel Herd, `http://eventkita.test/` |

Sistem memiliki tiga kelompok pengguna: pengunjung publik yang belum login, peserta terdaftar, dan admin penyelenggara. Tidak ada peran administrator global terpisah; setiap admin hanya mengelola event yang dibuatnya sendiri.

### 1.7 Pernyataan Kebutuhan (SRS)

| Kelompok | Rentang ID | Jumlah | Bagian |
| --- | --- | ---: | --- |
| Kebutuhan fungsional | F-01 s.d. F-20 | 20 | Bagian 3 |
| Kebutuhan non-fungsional | NF-01 s.d. NF-10 | 10 | Bagian 4 |
| Aturan bisnis | BR-01 s.d. BR-10 | 10 | Bagian 5 |

Keterlacakan kebutuhan fungsional terhadap pengujian tersedia pada [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md) bagian 7. Rancangan teknis yang memenuhi kebutuhan ini dijelaskan pada [`../02_Rancangan_Sistem/rancangan-sistem.md`](../02_Rancangan_Sistem/rancangan-sistem.md).

## 2. Aktor dan Hak Akses

| Aktor | Deskripsi | Hak akses utama |
| --- | --- | --- |
| Pengunjung | Pengguna yang belum login | Melihat beranda, daftar event `publish`, detail event, registrasi akun, dan login peserta/admin |
| Peserta | Pengguna terdaftar dengan guard `web` | Semua akses pengunjung, mendaftar event, melihat riwayat, membuka e-tiket miliknya, memperbarui profil, dan logout |
| Admin | Penyelenggara dengan guard `admin` | Login/logout admin, melihat dasbor, membuat event, mengubah event miliknya, melihat pendaftar event miliknya, dan memverifikasi pendaftaran |

Pembatasan akses diterapkan berlapis:

1. Middleware `auth` melindungi route peserta; middleware `auth:admin` melindungi route admin.
2. Guard `admin` memakai provider `admins`, terpisah dari provider `users`.
3. Pemeriksaan kepemilikan `admin_id` pada edit/update event dan verifikasi pendaftar.
4. Pemeriksaan `user_id` pada halaman e-tiket.
5. Validasi server pada seluruh form.

## 3. Kebutuhan Fungsional

### 3.1 Katalog Publik

| ID | Kebutuhan | Aktor | Deskripsi |
| --- | --- | --- | --- |
| F-01 | Menampilkan daftar event | Pengunjung | Beranda menampilkan event berstatus `publish`, diurutkan dari yang terbaru. Event `draft`, `selesai`, dan `batal` tidak ditampilkan. |
| F-02 | Menampilkan detail event | Pengunjung | Detail event diakses melalui `slug`; hanya event `publish` yang dapat dibuka. Halaman menampilkan jadwal, lokasi, harga, sisa kuota, dan status pendaftaran pengguna. |

### 3.2 Autentikasi dan Profil Peserta

| ID | Kebutuhan | Aktor | Deskripsi |
| --- | --- | --- | --- |
| F-03 | Registrasi akun peserta | Pengunjung | Mendaftar dengan nama, email unik, kata sandi minimal 8 karakter, dan konfirmasi kata sandi. Setelah berhasil, peserta otomatis login dan diarahkan ke dasbor. |
| F-04 | Login peserta | Peserta | Autentikasi menggunakan email dan kata sandi melalui guard `web`. Sesi diregenerasi setelah login dan pengguna diarahkan ke halaman yang diminta atau dasbor. |
| F-05 | Logout peserta | Peserta | Mengakhiri sesi, membatalkan sesi, dan meregenerasi token CSRF, lalu kembali ke beranda. |
| F-11 | Memperbarui profil | Peserta | Mengubah nama dan/atau kata sandi. Kata sandi bersifat opsional, minimal 8 karakter, dan wajib dikonfirmasi. |

### 3.3 Pendaftaran Event dan E-Tiket

| ID | Kebutuhan | Aktor | Deskripsi |
| --- | --- | --- | --- |
| F-06 | Melihat riwayat pendaftaran | Peserta | Dasbor peserta menampilkan seluruh pendaftaran milik pengguna beserta data event dan statusnya, diurutkan dari yang terbaru. |
| F-07 | Mendaftar event | Peserta | Mendaftar pada event `publish` yang belum melewati `tanggal_selesai` dan masih memiliki kuota. |
| F-08 | Mencegah pendaftaran ganda | Sistem | Sistem menolak pendaftaran jika pengguna sudah memiliki registrasi pada event yang sama. Pemeriksaan dilakukan dua kali, termasuk di dalam transaksi. |
| F-09 | Membuat kode registrasi unik | Sistem | Sistem membuat kode `EVT-XXXXXXXX` secara otomatis dan memastikan kode tidak dipakai, termasuk oleh data yang sudah di-*soft delete*. |
| F-10 | Menampilkan e-tiket | Peserta | E-tiket dibuka berdasarkan `kode_registrasi` dan hanya dapat diakses oleh `user_id` pemiliknya. Kode milik pengguna lain menghasilkan 404. |

### 3.4 Autentikasi dan Dasbor Admin

| ID | Kebutuhan | Aktor | Deskripsi |
| --- | --- | --- | --- |
| F-12 | Login admin | Admin | Autentikasi menggunakan `username` dan `password` melalui guard `admin`; akun dengan `is_active = false` ditolak. |
| F-13 | Logout admin | Admin | Mengakhiri sesi guard `admin`, membatalkan sesi, dan meregenerasi token, lalu kembali ke halaman login admin. |
| F-14 | Dasbor admin | Admin | Menampilkan total event milik admin, total pendaftaran pada event tersebut, jumlah approval berstatus `pending`, dan lima event terbaru. |
| F-20 | Mencatat waktu login terakhir | Sistem | Setiap login admin yang berhasil memperbarui kolom `last_login_at`. |

### 3.5 Pengelolaan Event

| ID | Kebutuhan | Aktor | Deskripsi |
| --- | --- | --- | --- |
| F-15 | Membuat event | Admin | Mengisi judul, deskripsi, lokasi, tanggal mulai, tanggal selesai, kuota, harga, status, dan poster opsional. Sistem membuat `slug` unik dari judul. |
| F-16 | Mengubah event | Admin | Mengubah data dan poster event miliknya sendiri. Admin lain yang mencoba mengedit event tersebut menerima 403. |

### 3.6 Verifikasi Pendaftar

| ID | Kebutuhan | Aktor | Deskripsi |
| --- | --- | --- | --- |
| F-17 | Melihat daftar pendaftar | Admin | Menampilkan pendaftar beserta data user dan event, hanya untuk event yang dimiliki admin yang sedang login. |
| F-18 | Memverifikasi pendaftaran | Admin | Mengubah status pendaftaran menjadi `diterima` atau `ditolak`. Admin tidak dapat memverifikasi pendaftar dari event admin lain. |
| F-19 | Menyimpan catatan verifikasi | Admin | Validasi dan controller menerima `catatan` opsional saat verifikasi. Form antarmuka saat ini hanya mengirim `status`, sehingga catatan baru dapat diisi setelah input catatan ditambahkan pada form. |

## 4. Kebutuhan Non-Fungsional

| ID | Kategori | Kebutuhan |
| --- | --- | --- |
| NF-01 | Keamanan | Kata sandi disimpan menggunakan `Hash::make()`, form memakai proteksi CSRF, seluruh input divalidasi di server, dan output Blade di-*escape*. |
| NF-02 | Otorisasi | Area peserta dilindungi guard `web`, area admin dilindungi guard `admin`, edit event dibatasi `admin_id`, dan e-tiket dibatasi `user_id`. |
| NF-03 | Konsistensi data | Foreign key memakai `onDelete('cascade')`, kolom email/username/slug/kode registrasi bersifat unik, dan pendaftaran memakai transaksi dengan `lockForUpdate()`. |
| NF-04 | Performa | Relasi dimuat dengan *eager loading*, daftar event dibatasi pada status `publish`, dan dasbor admin hanya mengambil lima event terbaru. |
| NF-05 | Usability | Antarmuka responsif dengan Tailwind CSS, mendukung mode gelap, menampilkan pesan flash, dan menyediakan keadaan kosong pada daftar. |
| NF-06 | Kompatibilitas | PHP 8.3+, Laravel 13, MySQL, serta browser modern (Chrome, Edge, Firefox, Safari). |
| NF-07 | Maintainability | Pola MVC, controller tipis, model Eloquent, migrasi dan seeder terpisah, serta formatter Laravel Pint. |
| NF-08 | Lokalisasi | Seluruh teks antarmuka dan pesan validasi menggunakan Bahasa Indonesia. |
| NF-09 | Penyimpanan berkas | Poster disimpan pada disk `public` di folder `posters`; tipe yang diterima `jpeg`, `png`, `jpg` dengan ukuran maksimal 2 MB. |
| NF-10 | Auditabilitas | Setiap tabel memiliki `created_at` dan `updated_at`; registrasi memiliki `tanggal_daftar`; admin memiliki `last_login_at`; data tertentu memakai *soft delete*. |

## 5. Aturan Bisnis

| ID | Aturan |
| --- | --- |
| BR-01 | Event hanya tampil di halaman publik dan hanya dapat didaftari jika berstatus `publish`. |
| BR-02 | Peserta wajib login sebelum melakukan pendaftaran event. |
| BR-03 | Satu peserta hanya boleh memiliki satu registrasi per event. |
| BR-04 | Status awal setiap registrasi baru adalah `pending`. |
| BR-05 | Kode registrasi dibuat otomatis, berformat `EVT-XXXXXXXX`, dan tidak boleh duplikat. |
| BR-06 | E-tiket hanya dapat dibuka oleh peserta pemilik kode registrasi. |
| BR-07 | Admin hanya dapat mengedit, memperbarui, dan memverifikasi data pada event miliknya sendiri. |
| BR-08 | Status yang dapat dipilih admin saat verifikasi adalah `diterima` atau `ditolak`. |
| BR-09 | `tanggal_selesai` tidak boleh lebih awal dari `tanggal_mulai`, kuota minimal 1, dan harga minimal 0. |
| BR-10 | Pendaftaran ditolak jika jumlah registrasi berstatus `pending`, `diterima`, atau `hadir` sudah mencapai kuota, atau jika `tanggal_selesai` event sudah terlewati. |

Catatan: enum `registrasis.status` di basis data memiliki nilai `pending`, `diterima`, `ditolak`, dan `hadir`. Form verifikasi saat ini hanya mengekspos `diterima` dan `ditolak`; nilai `hadir` dipertahankan untuk pengembangan verifikasi kehadiran.

## 6. Entitas Data dan Relasi

| Entitas | Atribut kunci | Relasi |
| --- | --- | --- |
| `users` | `id`, `name`, `email` (unik), `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at` | 1 pengguna memiliki banyak registrasi |
| `admins` | `id`, `nama_admin`, `username` (unik), `email` (unik), `password`, `is_active`, `last_login_at`, `created_at`, `updated_at`, `deleted_at` | 1 admin memiliki banyak event |
| `events` | `id`, `admin_id` (FK), `judul`, `slug` (unik), `deskripsi`, `lokasi`, `tanggal_mulai`, `tanggal_selesai`, `kuota`, `harga`, `poster`, `status`, `created_at`, `updated_at`, `deleted_at` | Milik 1 admin; memiliki banyak registrasi |
| `registrasis` | `id`, `user_id` (FK), `event_id` (FK), `kode_registrasi` (unik), `status`, `catatan`, `tanggal_daftar`, `created_at`, `updated_at`, `deleted_at` | Milik 1 peserta dan 1 event |

Kardinalitas:

- Admin (1) → Event (N)
- User (1) → Registrasi (N)
- Event (1) → Registrasi (N)

Model `Admin`, `Event`, dan `Registrasi` menggunakan `SoftDeletes`. Foreign key memakai `onDelete('cascade')`, sehingga penghapusan data induk secara permanen akan menghapus data turunannya.

## 7. Alur Proses Utama

### 7.1 Registrasi dan Login

1. Pengunjung membuka halaman registrasi.
2. Pengunjung mengisi nama, email, kata sandi, dan konfirmasi kata sandi.
3. Sistem memvalidasi kelengkapan data, keunikan email, panjang kata sandi, dan kecocokan konfirmasi.
4. Sistem membuat pengguna, meng-*hash* kata sandi, lalu mengautentikasi pengguna melalui guard `web`.
5. Pengguna diarahkan ke dasbor peserta.
6. Pada login berikutnya, sistem memverifikasi kredensial, meregenerasi sesi, dan mengarahkan pengguna ke dasbor atau halaman yang diminta.

### 7.2 Pendaftaran Event

1. Peserta membuka detail event yang berstatus `publish`.
2. Sistem menampilkan sisa kuota, status pendaftaran, dan apakah pendaftaran sudah ditutup.
3. Peserta menekan tombol daftar; sistem memeriksa status event, tanggal selesai, dan duplikasi.
4. Sistem membuka transaksi, mengunci baris event, memeriksa ulang duplikasi, dan menghitung kursi terisi.
5. Jika kuota tersedia, sistem membuat kode registrasi unik dan menyimpan registrasi berstatus `pending`.
6. Peserta diarahkan ke dasbor dan dapat membuka e-tiket.

### 7.3 Pengelolaan dan Verifikasi Event

1. Admin login melalui halaman login admin.
2. Admin membuka dasbor untuk melihat statistik dan event terbaru miliknya.
3. Admin membuat event baru atau mengubah event miliknya.
4. Sistem memvalidasi input, menyimpan poster bila ada, dan menyimpan event.
5. Event berstatus `publish` muncul di halaman publik dan dapat didaftari peserta.
6. Admin membuka menu verifikasi untuk melihat pendaftar dari event miliknya.
7. Admin menerima atau menolak pendaftaran melalui tombol **Terima** atau **Tolak**.
8. Sistem menyimpan status baru dan menampilkan notifikasi. Kolom `catatan` didukung oleh validasi/controller, tetapi belum memiliki input pada form antarmuka.
9. Peserta melihat status terbaru pada dasbor dan e-tiket.

## 8. Matriks Aktor terhadap Fitur

| Fitur | Pengunjung | Peserta | Admin |
| --- | :---: | :---: | :---: |
| Melihat beranda dan daftar event `publish` | ✓ | ✓ | ✓ |
| Melihat detail event `publish` | ✓ | ✓ | ✓ |
| Registrasi akun peserta | ✓ | - | - |
| Login dan logout peserta | ✓ | ✓ | - |
| Melihat riwayat pendaftaran | - | ✓ | - |
| Mendaftar event | - | ✓ | - |
| Membuka e-tiket milik sendiri | - | ✓ | - |
| Memperbarui profil peserta | - | ✓ | - |
| Login dan logout admin | - | - | ✓ |
| Melihat dasbor admin | - | - | ✓ |
| Membuat event | - | - | ✓ |
| Mengubah event milik sendiri | - | - | ✓ |
| Melihat pendaftar event milik sendiri | - | - | ✓ |
| Memverifikasi pendaftaran | - | - | ✓ |

## 9. Kesenjangan dan Rekomendasi

| Temuan | Rekomendasi |
| --- | --- |
| Belum ada pembayaran online; harga hanya informatif | Integrasikan *payment gateway* dan status pembayaran bila transaksi nyata dibutuhkan. |
| Belum ada notifikasi email/SMS | Tambahkan notifikasi pendaftaran berhasil, penerimaan, dan penolakan. |
| Daftar pendaftar belum menggunakan paginasi | Tambahkan paginasi dan pencarian agar tetap ringan saat peserta bertambah. |
| Belum ada verifikasi kehadiran | Manfaatkan status `hadir`, tambahkan pencatatan waktu check-in dan pemindaian QR. |
| Belum ada reset kata sandi | Tambahkan alur *forgot password* dan verifikasi email. |
| Belum ada pembatasan laju login | Tambahkan *rate limiting* pada route autentikasi. |
| Status event belum berubah otomatis setelah tanggal selesai | Tambahkan penjadwalan atau command untuk menetapkan status `selesai`. |
| Belum ada fitur hapus event di antarmuka | Sediakan aksi hapus dengan konfirmasi dan *soft delete* yang sudah tersedia di model. |
| Form verifikasi belum menyediakan input catatan | Tambahkan field catatan opsional agar kolom `catatan` dapat diisi langsung oleh admin. |
| Belum ada uji beban | Lakukan uji beban pada halaman publik dan proses pendaftaran saat event populer. |

## 10. Ringkasan Prioritas

| Prioritas | Kebutuhan |
| --- | --- |
| Wajib (*must have*) | F-01 s.d. F-10, F-12 s.d. F-15, F-17, F-18, serta BR-01 s.d. BR-10 |
| Sebaiknya ada (*should have*) | F-11, F-16, F-19, F-20, paginasi daftar pendaftar, dan pencarian |
| Boleh ada (*could have*) | Notifikasi email, verifikasi kehadiran, statistik lanjutan, ekspor laporan, dan pembayaran online |
| Tidak termasuk (*won't have*) | Aplikasi mobile native, video demonstrasi, dan moderasi multi-admin |
