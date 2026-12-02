# Panduan Penggunaan Aplikasi EventKita

**Platform Pendaftaran dan Manajemen Event Berbasis Web**

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Dokumen | Panduan Penggunaan Aplikasi |
| Kelompok | ErrorWeb - Kelas 5.2 |
| Penyusun | Ozra Ferdian (20105111054), Muhammed Ferdy (20105111058) |
| Versi dokumen | 1.0 |
| Tanggal | 2 Desember 2026 |
| Aplikasi publik | <https://eventkita.infinityfreeapp.com/> |
| Aplikasi lokal | <http://eventkita.test/> |

---

## 1. Pendahuluan

### 1.1 Tujuan

Panduan ini menjelaskan cara memakai EventKita dari sudut pandang pengunjung, peserta, dan admin. Setiap langkah disertai lokasi menu, isian yang diperlukan, dan hasil yang diharapkan.

### 1.2 Audiens

| Pembaca | Bagian yang relevan |
| --- | --- |
| Pengunjung | Bagian 3, 4, dan 5 |
| Peserta | Bagian 4 sampai 8 |
| Admin/Penyelenggara | Bagian 9 |
| Penguji atau dosen | Seluruh bagian dan lampiran |

### 1.3 Prasyarat

- Browser modern: Chrome, Edge, Firefox, atau Safari versi terbaru.
- Koneksi internet untuk aplikasi publik, atau Laravel Herd untuk aplikasi lokal.
- Akun peserta atau admin. Akun demo tersedia pada Bagian 11.

## 2. Mengakses Aplikasi

| Lingkungan | URL | Catatan |
| --- | --- | --- |
| Publik | <https://eventkita.infinityfreeapp.com/> | Hosting InfinityFree; halaman pertama dapat memuat pemeriksaan cookie hosting |
| Lokal | <http://eventkita.test/> | Laravel Herd harus aktif |

Saat halaman pertama dibuka, splash screen EventKita tampil sekitar dua detik, lalu memudar. Splash hanya tampil sekali per sesi browser. Klik splash untuk melewatinya lebih cepat.

Tema aplikasi mengikuti preferensi sistem: mode terang atau gelap. Warna aksen utama adalah indigo-violet.

## 3. Peran dan Navigasi

| Peran | Area | Cara masuk |
| --- | --- | --- |
| Pengunjung | Beranda dan detail event | Langsung membuka `/` |
| Peserta | Dasbor, e-tiket, profil | Login melalui `/login` |
| Admin | Dasbor, event, verifikasi pendaftar | Login melalui `/admin/login` |

### 3.1 Peta navigasi

```text
Beranda
├── Detail Event
│   ├── Login Peserta
│   └── Registrasi Peserta
├── Login Peserta → Dasbor Peserta
│   ├── E-Tiket
│   └── Profil
└── Login Admin → Dasbor Admin
    ├── Tambah Event
    ├── Edit Event
    └── Verifikasi Pendaftar
```

Navbar atas menampilkan tautan `Home`, `Events`, serta tombol `Log in` dan `Register` ketika pengguna belum masuk. Setelah peserta login, navbar menampilkan menu dasbor, profil, dan logout. Halaman admin memakai sidebar sendiri.

## 4. Registrasi Akun Peserta

1. Buka `/register` atau klik tombol **Register** pada navbar.
2. Isi formulir:

   | Field | Ketentuan |
   | --- | --- |
   | Name | Nama lengkap peserta |
   | Email | Alamat email unik yang belum terdaftar |
   | Password | Minimal 8 karakter |
   | Confirm Password | Harus sama dengan password |

3. Klik tombol registrasi.
4. Jika berhasil, akun dibuat, peserta otomatis login, dan diarahkan ke dasbor.
5. Jika email sudah dipakai atau konfirmasi kata sandi berbeda, pesan kesalahan tampil di bawah field terkait dan akun tidak dibuat.

> Jangan memakai email yang sama untuk dua akun. Sistem menolak email duplikat.

## 5. Login dan Logout Peserta

### 5.1 Login

1. Buka `/login`.
2. Masukkan email dan kata sandi.
3. Klik **Log in**.
4. Peserta diarahkan ke dasbor, atau kembali ke halaman yang sebelumnya diminta.
5. Jika kredensial salah, pesan kesalahan tampil dan sesi tidak dibuat.

### 5.2 Logout

Klik tombol **Logout** pada navbar. Sesi berakhir, pengguna kembali ke beranda, dan halaman peserta tidak dapat dibuka tanpa login ulang.

## 6. Menjelajah Event

### 6.1 Beranda

Beranda menampilkan:

- Hero dengan ajakan **Jelajahi Event**.
- Bagian **Upcoming Events** berisi kartu event berstatus `publish`.
- Setiap kartu memuat poster, judul, tanggal mulai, lokasi, harga, dan tombol menuju detail.

Event berstatus `draft`, `selesai`, atau `batal` tidak tampil di beranda. Jika belum ada event aktif, muncul pesan “Belum ada event yang tersedia saat ini.”

### 6.2 Detail Event

1. Klik kartu event atau tombol detail.
2. Halaman detail menampilkan poster, judul, deskripsi, jadwal, lokasi, harga, kuota, dan sisa kuota.
3. Jika peserta sudah login, halaman juga menampilkan status pendaftaran dan tombol pendaftaran yang sesuai.
4. Jika event tidak ditemukan atau belum `publish`, halaman menampilkan 404.

Contoh tampilan: [`../03_Desain_UI_UX/Screenshot/02-detail-event.png`](../03_Desain_UI_UX/Screenshot/02-detail-event.png).

## 7. Mendaftar Event

1. Login sebagai peserta.
2. Buka detail event yang diinginkan.
3. Klik tombol **Daftar Sekarang**.
4. Sistem memeriksa:
   - status event masih `publish`;
   - tanggal selesai belum terlewati;
   - kuota masih tersedia;
   - peserta belum pernah mendaftar pada event yang sama.
5. Jika lolos, sistem membuat kode registrasi berformat `EVT-XXXXXXXX` dan menyimpan pendaftaran dengan status `pending`.
6. Peserta diarahkan ke dasbor dengan pesan sukses.

Kemungkinan hasil lain:

| Kondisi | Pesan / hasil |
| --- | --- |
| Sudah terdaftar | Pendaftaran ditolak dan jumlah registrasi tidak bertambah |
| Kuota penuh | Pendaftaran ditolak |
| Event sudah lewat tanggal selesai | Pendaftaran ditutup |
| Event bukan `publish` | Pendaftaran ditolak |
| Belum login | Diarahkan ke halaman login |

## 8. Dasbor, E-Tiket, dan Profil Peserta

### 8.1 Dasbor

Dasbor menampilkan jumlah event yang didaftarkan dan tabel **My Registered Events** berisi nama event, status, dan aksi menuju e-tiket. Status yang tampil adalah `pending`, `diterima`, atau `ditolak`.

### 8.2 E-Tiket

1. Dari dasbor, klik aksi e-tiket pada baris pendaftaran.
2. Halaman e-tiket menampilkan nama peserta, judul event, tanggal, lokasi, harga, status, dan kode registrasi.
3. Tunjukkan kode registrasi kepada panitia saat hari acara.
4. E-tiket hanya dapat dibuka oleh pemilik pendaftaran. Kode milik peserta lain menghasilkan 404.

### 8.3 Profil

1. Buka menu **Profil**.
2. Ubah nama lengkap bila diperlukan.
3. Email ditampilkan, tetapi tidak dapat diubah dari halaman ini.
4. Untuk mengganti kata sandi, isi **Password Baru** dan **Konfirmasi Password Baru**. Kosongkan kedua field jika tidak ingin mengganti kata sandi.
5. Klik **Simpan Perubahan**.

## 9. Area Admin

### 9.1 Login Admin

1. Buka `/admin/login`.
2. Masukkan `username` dan kata sandi admin.
3. Klik tombol masuk.
4. Admin aktif diarahkan ke dasbor. Akun dengan status nonaktif ditolak.

Admin memakai guard autentikasi terpisah dari peserta. Sesi peserta tidak memberi akses ke area admin.

### 9.2 Dasbor Admin

Dasbor menampilkan kartu statistik:

| Kartu | Isi |
| --- | --- |
| Total Events | Jumlah event milik admin yang login |
| Total Registrations | Jumlah pendaftaran pada event tersebut |
| Pending Approvals | Jumlah pendaftaran berstatus `pending` |

Di bawah statistik terdapat daftar lima event terbaru milik admin dan tautan cepat ke tambah event, edit event, serta verifikasi pendaftar.

### 9.3 Membuat Event

1. Buka **Tambah Event** dari dasbor atau `/admin/events/create`.
2. Isi formulir:

   | Field | Ketentuan |
   | --- | --- |
   | Event Title | Judul event; sistem membuat slug unik |
   | Description | Deskripsi event |
   | Location | Lokasi pelaksanaan |
   | Start Date & Time | Tanggal dan waktu mulai |
   | End Date & Time | Harus sama atau setelah tanggal mulai |
   | Quota (Peserta) | Minimal 1 |
   | Price (Rp) | Minimal 0; isi 0 untuk event gratis |
   | Poster Upload | Opsional; `jpeg`, `png`, atau `jpg`, maksimal 2 MB |
   | Status | `draft`, `publish`, `selesai`, atau `batal` |

3. Klik **Save Event**.
4. Event tersimpan. Event berstatus `publish` langsung tampil di beranda publik dan dapat didaftari.

### 9.4 Mengubah Event

1. Dari dasbor, klik **Edit** pada event milik admin.
2. Ubah data yang diperlukan, termasuk mengganti poster.
3. Klik **Save Event** atau tombol pembaruan.
4. Perubahan tersimpan. Admin lain tidak dapat mengedit event ini; akses tersebut menghasilkan 403.

### 9.5 Verifikasi Pendaftar

1. Buka menu **Verifikasi Pendaftar** pada sidebar admin.
2. Tabel menampilkan peserta, event, status, dan aksi verifikasi.
3. Hanya pendaftar dari event milik admin yang login yang ditampilkan.
4. Untuk pendaftaran `pending`, klik:
   - **Terima** untuk mengubah status menjadi `diterima`;
   - **Tolak** untuk mengubah status menjadi `ditolak`.
5. Setelah diverifikasi, baris menampilkan “Sudah diverifikasi”.
6. Peserta melihat status terbaru pada dasbor dan e-tiket.

Catatan: formulir verifikasi saat ini hanya mengirim status. Kolom `catatan` sudah didukung oleh validasi dan controller, tetapi input catatan belum disediakan pada antarmuka. Pendaftaran dari event admin lain menghasilkan 404.

## 10. Troubleshooting

| Gejala | Penyebab umum | Penanganan |
| --- | --- | --- |
| Halaman tidak memuat aset (CSS/JS) | Aset Vite belum dibangun | Jalankan `npm run build` pada lingkungan lokal |
| “Unable to locate file in Vite manifest” | `public/build` tidak ada atau kedaluwarsa | Jalankan `npm run build`, lalu muat ulang |
| Login peserta gagal | Email/kata sandi salah atau akun belum terdaftar | Periksa kredensial atau daftar akun baru |
| Login admin gagal | Username salah atau `is_active = false` | Periksa data admin dan aktifkan akun |
| Poster tidak tampil | Storage link belum dibuat atau file tidak ada | Jalankan `php artisan storage:link`, periksa `storage/app/public/posters` |
| Pendaftaran ditolak | Event bukan `publish`, kuota penuh, tanggal lewat, atau sudah terdaftar | Buka detail event untuk melihat status dan sisa kuota |
| Splash tidak muncul | Sudah tampil pada sesi yang sama | Buka jendela privat atau hapus `sessionStorage` |
| Halaman publik hosting menampilkan pemeriksaan cookie | Perlindungan dari penyedia hosting | Muat ulang halaman atau aktifkan cookie |
| Error 500 pada hosting | Konfigurasi `.env` atau cache | Aktifkan `APP_DEBUG` sementara dan periksa `storage/logs/laravel.log` |

## 11. Lampiran

### 11.1 Akun Demo

| Peran | URL | Kredensial |
| --- | --- | --- |
| Peserta | `/login` | `test@example.com` / `password` |
| Admin | `/admin/login` | `admin` / `password123` |

Akun peserta berasal dari `php artisan db:seed`. Akun admin berasal dari `php artisan db:seed --class=AdminSeeder`.

### 11.2 Screenshot Pendukung

| Halaman | Berkas |
| --- | --- |
| Beranda | [`01-beranda.png`](../03_Desain_UI_UX/Screenshot/01-beranda.png) |
| Detail event | [`02-detail-event.png`](../03_Desain_UI_UX/Screenshot/02-detail-event.png) |
| Login peserta | [`03-login.png`](../03_Desain_UI_UX/Screenshot/03-login.png) |
| Registrasi peserta | [`04-register.png`](../03_Desain_UI_UX/Screenshot/04-register.png) |
| Login admin | [`05-admin-login.png`](../03_Desain_UI_UX/Screenshot/05-admin-login.png) |

### 11.3 Tautan Terkait

- [README utama](../README.md)
- [Analisis kebutuhan](../01_Analisis_Kebutuhan/analisis-kebutuhan.md)
- [Rancangan sistem](../02_Rancangan_Sistem/rancangan-sistem.md)
- [Desain UI/UX](../03_Desain_UI_UX/README.md)
- [Laporan pengujian](../05_Pengujian_Sistem/laporan-pengujian.md)
- [Aplikasi final](../06_Aplikasi_Final/README.md)
