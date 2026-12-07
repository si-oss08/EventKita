# Rancangan Sistem EventKita

**Platform Pendaftaran dan Manajemen Event Berbasis Web**

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Dokumen | Rancangan Sistem |
| Kelompok | ErrorWeb - Kelas 5.2 |
| Penyusun | Ozra Ferdian (24105111054), Muhammed Ferdy (24105111058) |
| Versi dokumen | 1.0 |
| Tanggal | 2 Desember 2026 |
| Status | Final |

---

## 1. Pendahuluan

### 1.1 Tujuan Dokumen

Dokumen ini menjelaskan rancangan sistem EventKita berdasarkan implementasi Laravel pada repository. Rancangan mencakup arsitektur, modul, basis data, proses bisnis, antarmuka, keamanan, deployment, dan keterlacakan terhadap kebutuhan pada [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md).

Dokumen menjadi acuan bagi pengembang dan penguji untuk memastikan implementasi, diagram, dan pengujian berbicara tentang sistem yang sama.

### 1.2 Ruang Lingkup

Rancangan mencakup:

- Arsitektur MVC dan alur request Laravel.
- Pembagian modul publik, peserta, dan admin.
- Struktur tabel `users`, `admins`, `events`, dan `registrasis`.
- Alur login, pendaftaran event, verifikasi pendaftar, dan pengelolaan event.
- Rancangan antarmuka berbasis wireframe dan implementasi Blade/Tailwind.
- Keamanan autentikasi, otorisasi, validasi, dan penyimpanan berkas.
- Deployment lokal melalui Laravel Herd dan hosting InfinityFree.

Rancangan tidak mencakup pembayaran, notifikasi email, aplikasi mobile, dan verifikasi kehadiran berbasis QR.

### 1.3 Dokumen dan Artefak Terkait

| Artefak | Lokasi |
| --- | --- |
| Analisis kebutuhan | [`../01_Analisis_Kebutuhan/analisis-kebutuhan.md`](../01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| Diagram Mermaid | [`diagram-mermaid.md`](diagram-mermaid.md) |
| Diagram Draw.io | [`Diagram/`](Diagram) |
| Wireframe UI/UX | [`../03_Desain_UI_UX/Wireframe/`](../03_Desain_UI_UX/Wireframe) |
| Screenshot aplikasi | [`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot) |
| Laporan pengujian | [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md) |

## 2. Arsitektur Sistem

### 2.1 Gaya Arsitektur

EventKita memakai pola **Model-View-Controller (MVC)** dengan *server-side rendering*. Browser mengirim request HTTP, route Laravel memilih controller, controller memvalidasi input dan memanggil model, lalu view Blade dirender atau redirect diberikan.

| Lapisan | Komponen | Tanggung jawab |
| --- | --- | --- |
| Presentasi | Blade, Tailwind CSS, Vite | Menampilkan halaman publik, area peserta, dan area admin |
| Aplikasi | Route, middleware, controller | Menerima request, validasi, otorisasi, dan menyusun respons |
| Domain/data | Model Eloquent, migration, seeder | Relasi data dan akses database |
| Penyimpanan | MySQL `event_kita`, disk `public` | Menyimpan akun, event, registrasi, dan poster |

### 2.2 Diagram Arsitektur

```mermaid
flowchart TB
    B[Browser] --> R[routes/web.php]
    R --> MW{Middleware web}
    MW -->|auth| PC[Area Peserta]
    MW -->|auth:admin| AC[Area Admin]
    MW -->|tanpa auth| PUB[Area Publik]
    PC --> C[Controller]
    AC --> C
    PUB --> C
    C --> M[Model Eloquent]
    M --> DB[(MySQL event_kita)]
    C --> V[View Blade]
    V --> B
    C --> S[Storage public/posters]
```

### 2.3 Komponen Utama

| Komponen | Berkas | Fungsi |
| --- | --- | --- |
| Routing | `routes/web.php` | Mendefinisikan 22 route publik, peserta, dan admin |
| Middleware | `bootstrap/app.php` | Mengarahkan guest ke login peserta atau login admin sesuai area |
| Autentikasi | `app/Http/Controllers/AuthController.php` | Registrasi, login/logout peserta, login/logout admin, profil |
| Event | `app/Http/Controllers/EventController.php` | Daftar publik, detail, dasbor admin, create, edit, update |
| Registrasi | `app/Http/Controllers/RegistrasiController.php` | Dasbor peserta, pendaftaran, e-tiket, daftar pendaftar, verifikasi |
| Model | `app/Models/*.php` | `User`, `Admin`, `Event`, `Registrasi` beserta relasi |
| Konfigurasi guard | `config/auth.php` | Guard `web` (provider `users`) dan `admin` (provider `admins`) |
| Tampilan | `resources/views/` | Layout, halaman publik, peserta, dan admin |
| Basis data | `database/migrations/` | Skema tabel dan foreign key |

### 2.4 Alur Request

1. Browser mengirim request ke route yang sesuai.
2. Middleware `web` memulai sesi, memverifikasi CSRF untuk request non-GET, dan menyiapkan cookie.
3. Jika route dilindungi, middleware `auth` atau `auth:admin` memeriksa guard yang sesuai.
4. Guest diarahkan ke `/login` untuk area peserta atau `/admin/login` untuk area admin.
5. Controller memvalidasi input, menjalankan query melalui model, dan menyimpan perubahan.
6. Controller mengembalikan view atau redirect dengan pesan `success`/`error`.
7. Blade merender HTML dan aset Vite dimuat oleh browser.

### 2.5 Lingkungan Runtime

| Aspek | Nilai |
| --- | --- |
| Framework | Laravel 13.38.0 |
| Bahasa | PHP 8.4.28 |
| Basis data runtime | MySQL `event_kita` |
| Basis data pengujian | SQLite `:memory:` |
| Frontend | Tailwind CSS 4, Vite 7, JavaScript vanilla |
| Web server lokal | Laravel Herd (`http://eventkita.test/`) |
| Hosting | InfinityFree (`https://eventkita.infinityfreeapp.com/`) |

## 3. Rancangan Modul

### 3.1 Peta Modul

| Modul | Route utama | Controller | Aktor |
| --- | --- | --- | --- |
| Publik | `/`, `/event/{slug}` | `EventController@index`, `@show` | Pengunjung |
| Autentikasi peserta | `/register`, `/login`, `/logout` | `AuthController@showRegister`, `@register`, `@showLogin`, `@login`, `@logout` | Pengunjung, peserta |
| Area peserta | `/dashboard`, `/daftar-event/{id}`, `/tiket/{kode}`, `/profile` | `RegistrasiController`, `AuthController` | Peserta |
| Autentikasi admin | `/admin/login`, `/admin/logout` | `AuthController@showAdminLogin`, `@adminLogin`, `@adminLogout` | Admin |
| Area admin | `/admin/dashboard`, `/admin/events/*`, `/admin/pendaftar` | `EventController`, `RegistrasiController` | Admin |

### 3.2 Matriks Hak Akses

| Fitur | Pengunjung | Peserta | Admin |
| --- | :---: | :---: | :---: |
| Beranda dan daftar event `publish` | ✓ | ✓ | ✓ |
| Detail event `publish` | ✓ | ✓ | ✓ |
| Registrasi akun peserta | ✓ | - | - |
| Login/logout peserta | ✓ | ✓ | - |
| Dasbor dan riwayat peserta | - | ✓ | - |
| Mendaftar event | - | ✓ | - |
| E-tiket milik sendiri | - | ✓ | - |
| Profil peserta | - | ✓ | - |
| Login/logout admin | - | - | ✓ |
| Dasbor admin | - | - | ✓ |
| Membuat event | - | - | ✓ |
| Mengubah event milik sendiri | - | - | ✓ |
| Daftar pendaftar event sendiri | - | - | ✓ |
| Verifikasi pendaftar event sendiri | - | - | ✓ |

### 3.3 Rancangan Route dan Middleware

| Method | URI | Nama route | Controller | Middleware |
| --- | --- | --- | --- | --- |
| GET | `/` | `home` | `EventController@index` | `web` |
| GET | `/event/{slug}` | `event.detail` | `EventController@show` | `web` |
| GET | `/register` | `register` | `AuthController@showRegister` | `web` |
| POST | `/register` | - | `AuthController@register` | `web` |
| GET | `/login` | `login` | `AuthController@showLogin` | `web` |
| POST | `/login` | - | `AuthController@login` | `web` |
| POST | `/logout` | `logout` | `AuthController@logout` | `web` |
| GET | `/dashboard` | `user.dashboard` | `RegistrasiController@index` | `web`, `auth` |
| POST | `/daftar-event/{event_id}` | `event.daftar` | `RegistrasiController@store` | `web`, `auth` |
| GET | `/tiket/{kode_registrasi}` | `user.ticket` | `RegistrasiController@showTicket` | `web`, `auth` |
| GET | `/profile` | `user.profile` | `AuthController@showProfile` | `web`, `auth` |
| PUT | `/profile` | `user.profile.update` | `AuthController@updateProfile` | `web`, `auth` |
| GET | `/admin/login` | `admin.login` | `AuthController@showAdminLogin` | `web` |
| POST | `/admin/login` | `admin.login.process` | `AuthController@adminLogin` | `web` |
| POST | `/admin/logout` | `admin.logout` | `AuthController@adminLogout` | `web` |
| GET | `/admin/dashboard` | `admin.dashboard` | `EventController@dashboard` | `web`, `auth:admin` |
| GET | `/admin/events/create` | `admin.events.create` | `EventController@create` | `web`, `auth:admin` |
| POST | `/admin/events` | `admin.events.store` | `EventController@store` | `web`, `auth:admin` |
| GET | `/admin/events/{event}/edit` | `admin.events.edit` | `EventController@edit` | `web`, `auth:admin` |
| PUT | `/admin/events/{event}` | `admin.events.update` | `EventController@update` | `web`, `auth:admin` |
| GET | `/admin/pendaftar` | `admin.pendaftar` | `RegistrasiController@adminPendaftar` | `web`, `auth:admin` |
| PUT | `/admin/pendaftar/{id}/verifikasi` | `admin.pendaftar.verifikasi` | `RegistrasiController@verifikasi` | `web`, `auth:admin` |

### 3.4 Navigasi per Peran

**Publik**

`Beranda` → `Detail Event` → `Login Peserta` atau `Registrasi Peserta`; tersedia juga tautan `Login Admin`.

**Peserta**

`Dasbor` → `E-Tiket` atau `Profil`; dari detail event peserta dapat mendaftar dan kembali ke dasbor.

**Admin**

`Login Admin` → `Dasbor Admin` → `Tambah Event`, `Edit Event`, atau `Verifikasi Pendaftar`.

## 4. Rancangan Basis Data

### 4.1 Prinsip Perancangan

1. Nama tabel dan kolom menggunakan Bahasa Indonesia untuk domain event (`judul`, `lokasi`, `kuota`, `kode_registrasi`).
2. Setiap tabel memakai primary key `id` bertipe `bigint unsigned`.
3. Relasi memakai foreign key dengan `onDelete('cascade')`.
4. Data unik dilindungi constraint: `users.email`, `admins.username`, `admins.email`, `events.slug`, dan `registrasis.kode_registrasi`.
5. Data yang perlu dipertahankan memakai `SoftDeletes`: `admins`, `events`, dan `registrasis`.
6. Status event dan registrasi memakai `ENUM` agar nilai terbatas dan konsisten.

### 4.2 Relasi Antar Entitas

| Relasi | Kardinalitas | Foreign key | Perilaku |
| --- | --- | --- | --- |
| Admin → Event | 1 : N | `events.admin_id` → `admins.id` | Cascade saat admin dihapus permanen |
| User → Registrasi | 1 : N | `registrasis.user_id` → `users.id` | Cascade saat user dihapus permanen |
| Event → Registrasi | 1 : N | `registrasis.event_id` → `events.id` | Cascade saat event dihapus permanen |

### 4.3 Spesifikasi Tabel

#### Tabel `users`

| Kolom | Tipe | Constraint / keterangan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, auto increment |
| `name` | varchar(255) | Wajib |
| `email` | varchar(255) | Wajib, unik |
| `email_verified_at` | timestamp | Nullable |
| `password` | varchar(255) | Hash kata sandi |
| `remember_token` | varchar(100) | Nullable |
| `created_at`, `updated_at` | timestamp | Nullable |

#### Tabel `admins`

| Kolom | Tipe | Constraint / keterangan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, auto increment |
| `nama_admin` | varchar(255) | Wajib |
| `username` | varchar(255) | Wajib, unik |
| `email` | varchar(255) | Wajib, unik |
| `password` | varchar(255) | Hash kata sandi |
| `is_active` | boolean | Default `true` |
| `last_login_at` | timestamp | Nullable, diperbarui saat login berhasil |
| `created_at`, `updated_at` | timestamp | Nullable |
| `deleted_at` | timestamp | Soft delete |

#### Tabel `events`

| Kolom | Tipe | Constraint / keterangan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, auto increment |
| `admin_id` | bigint unsigned | Foreign key `admins.id`, cascade |
| `judul` | varchar(255) | Wajib |
| `slug` | varchar(255) | Wajib, unik |
| `deskripsi` | text | Wajib |
| `lokasi` | varchar(255) | Wajib |
| `tanggal_mulai` | datetime | Wajib |
| `tanggal_selesai` | datetime | Wajib, ≥ `tanggal_mulai` |
| `kuota` | integer | Wajib, minimal 1 |
| `harga` | decimal(10,2) | Default 0, minimal 0 |
| `poster` | varchar(255) | Nullable, path poster |
| `status` | enum | `draft`, `publish`, `selesai`, `batal`; default `draft` |
| `created_at`, `updated_at` | timestamp | Nullable |
| `deleted_at` | timestamp | Soft delete |

#### Tabel `registrasis`

| Kolom | Tipe | Constraint / keterangan |
| --- | --- | --- |
| `id` | bigint unsigned | Primary key, auto increment |
| `user_id` | bigint unsigned | Foreign key `users.id`, cascade |
| `event_id` | bigint unsigned | Foreign key `events.id`, cascade |
| `kode_registrasi` | varchar(255) | Wajib, unik, format `EVT-XXXXXXXX` |
| `status` | enum | `pending`, `diterima`, `ditolak`, `hadir`; default `pending` |
| `catatan` | text | Nullable |
| `tanggal_daftar` | timestamp | Default waktu sekarang |
| `created_at`, `updated_at` | timestamp | Nullable |
| `deleted_at` | timestamp | Soft delete |

### 4.4 Kardinalitas Relasi

- Satu admin dapat memiliki banyak event, tetapi setiap event hanya dimiliki satu admin.
- Satu peserta dapat memiliki banyak registrasi, tetapi setiap registrasi hanya dimiliki satu peserta.
- Satu event dapat memiliki banyak registrasi, tetapi setiap registrasi hanya merujuk satu event.
- Kombinasi `user_id` dan `event_id` dijaga unik oleh logika aplikasi, bukan oleh constraint gabungan di database.

### 4.5 Enum dan Nilai Status

| Entitas | Kolom | Nilai | Arti |
| --- | --- | --- | --- |
| `events` | `status` | `draft` | Event disiapkan, tidak tampil publik |
| | | `publish` | Event tampil publik dan dapat didaftari |
| | | `selesai` | Event telah selesai |
| | | `batal` | Event dibatalkan |
| `registrasis` | `status` | `pending` | Menunggu verifikasi admin |
| | | `diterima` | Pendaftaran diterima |
| | | `ditolak` | Pendaftaran ditolak |
| | | `hadir` | Peserta tercatat hadir (belum diekspos di form) |

## 5. Rancangan Proses

### 5.1 Login dan Pengalihan Dasbor

**Peserta**

1. Peserta mengirim email dan kata sandi.
2. `Auth::attempt()` memverifikasi kredensial pada guard `web`.
3. Sesi diregenerasi untuk mencegah *session fixation*.
4. Pengguna diarahkan ke halaman yang diminta atau `/dashboard`.

**Admin**

1. Admin mengirim `username` dan kata sandi.
2. `Auth::guard('admin')->attempt()` memverifikasi kredensial dan `is_active = true`.
3. Sesi diregenerasi dan `last_login_at` diperbarui.
4. Admin diarahkan ke `/admin/dashboard`.

**Guest**

`bootstrap/app.php` memakai `redirectGuestsTo()`: request ke `admin` atau `admin/*` diarahkan ke `route('admin.login')`; request lain diarahkan ke `route('login')`.

### 5.2 Pendaftaran Event

1. Peserta membuka detail event.
2. `EventController@show` hanya mengambil event `publish`; jika tidak ada, menghasilkan 404.
3. Halaman menghitung sisa kuota dari registrasi `pending`, `diterima`, dan `hadir`.
4. Peserta menekan tombol daftar; request masuk ke `RegistrasiController@store`.
5. Controller memeriksa keberadaan event, status `publish`, dan `tanggal_selesai`.
6. Controller memeriksa duplikasi `user_id` + `event_id`.
7. Transaksi dimulai, baris event dikunci dengan `lockForUpdate()`.
8. Duplikasi diperiksa ulang dan kuota dihitung ulang di dalam transaksi.
9. Kode `EVT-XXXXXXXX` dibuat hingga unik, lalu registrasi `pending` disimpan.
10. Peserta diarahkan ke dasbor dengan pesan sukses.

### 5.3 Verifikasi Pendaftar

1. Admin membuka `/admin/pendaftar`.
2. Query memakai `whereHas('event')` untuk membatasi data pada `admin_id` milik admin yang login.
3. Admin memilih pendaftar dan menekan **Terima** atau **Tolak**; form mengirim `status` bernilai `diterima` atau `ditolak`.
4. Validasi memastikan status termasuk nilai yang diizinkan dan `catatan` berupa string/nullable. Form saat ini belum mengirim `catatan`, sehingga nilainya tersimpan sebagai `null` bila tidak disertakan pada request.
5. Controller mencari registrasi dengan `whereHas` kepemilikan event; data milik admin lain menghasilkan 404.
6. Status dan catatan disimpan, lalu admin kembali ke halaman sebelumnya dengan pesan sukses.

### 5.4 Status Event

| Status | Tampil publik | Dapat didaftari | Keterangan |
| --- | :---: | :---: | --- |
| `draft` | Tidak | Tidak | Disiapkan admin |
| `publish` | Ya | Ya, selama belum melewati tanggal selesai dan kuota tersedia | Aktif |
| `selesai` | Tidak | Tidak | Event telah berlangsung |
| `batal` | Tidak | Tidak | Event dibatalkan |

Perubahan status dilakukan manual oleh admin melalui form event. Belum ada penjadwalan otomatis.

### 5.5 Status Pendaftaran

| Status | Dapat dipilih admin | Menghitung kuota | Keterangan |
| --- | :---: | :---: | --- |
| `pending` | Tidak (status awal) | Ya | Menunggu verifikasi |
| `diterima` | Ya | Ya | Pendaftaran disetujui |
| `ditolak` | Ya | Tidak | Pendaftaran ditolak |
| `hadir` | Belum | Ya | Disiapkan untuk verifikasi kehadiran |

### 5.6 Penegakan Aturan Bisnis

| Aturan | Implementasi |
| --- | --- |
| BR-01 | Query publik dan detail memakai `where('status', 'publish')` |
| BR-02 | Route pendaftaran memakai middleware `auth` |
| BR-03 | Pemeriksaan duplikasi sebelum dan di dalam transaksi |
| BR-04 | Nilai awal `status` registrasi adalah `pending` |
| BR-05 | Perulangan pembuatan kode dengan pengecekan `withTrashed()` |
| BR-06 | Query e-tiket memakai `where('user_id', Auth::id())` |
| BR-07 | `abort_unless` pada edit/update dan `whereHas` pada verifikasi |
| BR-08 | Validasi `in:diterima,ditolak` |
| BR-09 | Validasi `after_or_equal:tanggal_mulai`, `kuota min:1`, dan `harga min:0` |
| BR-10 | Penghitungan kursi terisi dengan `whereIn('status', ['pending','diterima','hadir'])` dan pemeriksaan `now()->greaterThan($event->tanggal_selesai)` |

## 6. Rancangan Antarmuka

### 6.1 Prinsip Desain

1. **Hierarki jelas** - judul tebal, informasi sekunder lebih ringan, aksi utama menonjol.
2. **Konsistensi** - navbar, kartu, tombol, field, badge, dan footer seragam di seluruh halaman.
3. **Kepadatan informasi** - data event dan pendaftaran disajikan dalam kartu dan tabel.
4. **Responsif** - layout menyesuaikan lebar layar melalui utilitas Tailwind.
5. **Aksesibel** - label form, kontras teks, fokus terlihat, dan atribut `alt` pada gambar.
6. **Print-friendly** - wireframe dan dokumen dapat dicetak tanpa kehilangan detail.

Wireframe pada folder `03_Desain_UI_UX` dibuat monokrom (hitam, putih, abu-abu) sebagai artefak desain. Implementasi aplikasi memakai aksen indigo-violet Tailwind dan mendukung mode gelap; perbedaan ini dicatat pada bagian 6.4.

### 6.2 Layout dan Komponen

| Komponen | Rancangan |
| --- | --- |
| Navbar | Logo EventKita, tautan beranda/event, tombol login dan registrasi; berubah sesuai status autentikasi |
| Hero | Judul, deskripsi singkat, ajakan mendaftar, dan statistik ringkas |
| Kartu event | Poster, judul, tanggal, lokasi, harga, sisa kuota, dan tombol detail |
| Form | Label tebal, field tinggi 40-44 px, pesan error di bawah field, tombol primer solid |
| Tombol primer | Latar indigo/hitam, teks putih, radius 9-12 px |
| Tombol sekunder | Latar putih, garis abu-abu, teks gelap |
| Badge status | Pil dengan teks kecil: `draft`, `publish`, `selesai`, `batal`, `pending`, `diterima`, `ditolak` |
| Tabel pendaftar | Kolom peserta, event, kode registrasi, status, dan aksi verifikasi |
| Footer | Latar gelap, nama aplikasi, dan hak cipta |

### 6.3 Inventaris Halaman

| No | Halaman | Route | Peran | Wireframe |
| ---: | --- | --- | --- | --- |
| 1 | Beranda | `/` | Publik | [`01-beranda.svg`](../03_Desain_UI_UX/Wireframe/01-beranda.svg) |
| 2 | Login peserta | `/login` | Publik | [`02-login-peserta.svg`](../03_Desain_UI_UX/Wireframe/02-login-peserta.svg) |
| 3 | Registrasi peserta | `/register` | Publik | [`03-registrasi-peserta.svg`](../03_Desain_UI_UX/Wireframe/03-registrasi-peserta.svg) |
| 4 | Detail event | `/event/{slug}` | Publik | [`04-detail-event.svg`](../03_Desain_UI_UX/Wireframe/04-detail-event.svg) |
| 5 | Dasbor peserta | `/dashboard` | Peserta | [`05-dasbor-peserta.svg`](../03_Desain_UI_UX/Wireframe/05-dasbor-peserta.svg) |
| 6 | E-tiket | `/tiket/{kode}` | Peserta | [`06-e-tiket.svg`](../03_Desain_UI_UX/Wireframe/06-e-tiket.svg) |
| 7 | Profil peserta | `/profile` | Peserta | [`07-profil-peserta.svg`](../03_Desain_UI_UX/Wireframe/07-profil-peserta.svg) |
| 8 | Login admin | `/admin/login` | Publik | [`08-login-admin.svg`](../03_Desain_UI_UX/Wireframe/08-login-admin.svg) |
| 9 | Dasbor admin | `/admin/dashboard` | Admin | [`09-dasbor-admin.svg`](../03_Desain_UI_UX/Wireframe/09-dasbor-admin.svg) |
| 10 | Form event | `/admin/events/create` | Admin | [`10-form-event.svg`](../03_Desain_UI_UX/Wireframe/10-form-event.svg) |
| 11 | Verifikasi pendaftar | `/admin/pendaftar` | Admin | [`11-verifikasi-pendaftar.svg`](../03_Desain_UI_UX/Wireframe/11-verifikasi-pendaftar.svg) |
| 12 | Alur navigasi | - | Semua | [`12-alur-navigasi.svg`](../03_Desain_UI_UX/Wireframe/12-alur-navigasi.svg) |
| 13 | Style guide | - | Semua | [`00-style-guide.svg`](../03_Desain_UI_UX/Wireframe/00-style-guide.svg) |

Screenshot implementasi tersedia di [`../03_Desain_UI_UX/Screenshot/`](../03_Desain_UI_UX/Screenshot).

### 6.4 Responsif dan Aksesibilitas

| Aspek | Rancangan |
| --- | --- |
| Breakpoint | Mobile-first Tailwind: `sm` 640 px, `md` 768 px, `lg` 1024 px, `xl` 1280 px |
| Navigasi | Menu utama disembunyikan/diringkas pada layar kecil; aksi utama tetap terlihat |
| Grid | Kartu event 1 kolom di mobile, 2-3 kolom di desktop; tabel dapat digulir horizontal |
| Tipografi | Ukuran judul menyesuaikan breakpoint; panjang baris dijaga agar mudah dibaca |
| Kontras | Teks gelap pada permukaan terang dan sebaliknya pada mode gelap |
| Fokus | Elemen interaktif memiliki keadaan hover/focus yang jelas |
| Form | Setiap input memiliki `<label>`, `name`, tipe yang tepat, dan pesan error |
| Gambar | Poster memakai atribut `alt` berisi judul event |
| Gerak | Splash menghormati `prefers-reduced-motion` |

Catatan implementasi: wireframe menggunakan palet monokrom, sedangkan aplikasi memakai aksen indigo-violet dan mode gelap. Struktur, hierarki, dan komponen tetap mengikuti wireframe.

## 7. Rancangan Keamanan

| Aspek | Mekanisme |
| --- | --- |
| Autentikasi peserta | Guard `web`, session-based, password hash |
| Autentikasi admin | Guard `admin` dengan provider `admins`; `is_active` diperiksa |
| Otorisasi area | Middleware `auth` dan `auth:admin` |
| Kepemilikan event | `abort_unless` pada edit/update; `whereHas` pada daftar dan verifikasi |
| Kepemilikan tiket | Query e-tiket memakai `user_id` pengguna login |
| Session fixation | `session()->regenerate()` setelah login |
| Logout | Sesi diinvalidasi dan token CSRF diregenerasi |
| CSRF | Directive `@csrf` pada seluruh form POST/PUT |
| Validasi input | Validasi server pada registrasi, login, profil, event, dan verifikasi |
| XSS | Escaping otomatis Blade `{{ }}` |
| Mass assignment | Model memakai `$fillable` yang terbatas |
| Berkas | Validasi `image`, `mimes:jpeg,png,jpg`, dan `max:2048` |
| Soft delete | Data admin, event, dan registrasi tidak langsung hilang |
| Konkurensi | Transaksi dan `lockForUpdate()` mencegah kuota terlampaui |

Risiko yang belum ditangani: belum ada *rate limiting*, verifikasi email, reset kata sandi, dan audit log perubahan data.

## 8. Rancangan Deployment

### 8.1 Topologi Lokal

```text
Browser
  │
  ▼
Laravel Herd ──► http://eventkita.test
  │
  ├── PHP 8.4 / Laravel 13
  ├── Vite dev server atau build public/build
  ├── MySQL event_kita
  └── storage/app/public/posters
```

Langkah lokal:

1. Clone repository dan jalankan `composer install` serta `npm install`.
2. Salin `.env.example` menjadi `.env` dan sesuaikan kredensial MySQL.
3. Jalankan `php artisan key:generate` dan `php artisan migrate --seed`.
4. Jalankan `npm run dev` atau `npm run build`.
5. Buka `http://eventkita.test/` melalui Herd.

### 8.2 Topologi Hosting InfinityFree

```text
Browser
  │
  ▼
https://eventkita.infinityfreeapp.com
  │
  ├── .htaccess root → public/
  ├── PHP 8.3+
  ├── public/build (aset Vite hasil build)
  ├── vendor (dependensi ikut diunggah)
  ├── MySQL InfinityFree
  └── storage/app/public/posters
```

Paket deploy disiapkan dengan `vendor/`, aset Vite, dan `.htaccess` yang mengarahkan request ke `public/`, melindungi `.env` serta `vendor/`, dan menyediakan akses storage tanpa `php artisan storage:link`.

### 8.3 Kebutuhan Deployment

| Kebutuhan | Nilai / tindakan |
| --- | --- |
| PHP | 8.3 atau lebih |
| Ekstensi PHP | `mbstring`, `openssl`, `pdo_mysql`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo` |
| Database | MySQL, import `eventkita.sql` |
| Environment | `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://eventkita.infinityfreeapp.com` |
| Aset | `public/build/` ikut terunggah; `public/hot` tidak boleh ada |
| Permission | `storage/` dan `bootstrap/cache/` dapat ditulis (755) |
| Cache | Hapus cache lama setelah pembaruan |
| Akun admin | Buat melalui seeder atau import database |

### 8.4 Batasan Hosting

- Tidak tersedia akses shell, sehingga migrasi dan seeder dijalankan melalui import SQL atau alat terbatas.
- `php artisan storage:link` tidak tersedia; akses storage diatur melalui `.htaccess`.
- Filesystem dapat dibersihkan saat pemeliharaan, sehingga poster sebaiknya dicadangkan.
- Konfigurasi email dan pekerjaan antrean tidak dipakai pada versi ini.

## 9. Keterlacakan ke Analisis Kebutuhan

| Kebutuhan | Modul / route | Tabel utama | Bukti pengujian |
| --- | --- | --- | --- |
| F-01 daftar event | `GET /` | `events` | A-01, BB-06 |
| F-02 detail event | `GET /event/{slug}` | `events` | A-02, BB-07 |
| F-03 registrasi akun | `POST /register` | `users` | BB-01, BB-02 |
| F-04 login peserta | `POST /login` | `users` | BB-03 |
| F-05 logout peserta | `POST /logout` | `sessions` | BB-04 |
| F-06 riwayat pendaftaran | `GET /dashboard` | `registrasis`, `events` | BB-10 |
| F-07 daftar event | `POST /daftar-event/{id}` | `registrasis` | A-08, BB-11 |
| F-08 cegah duplikasi | `POST /daftar-event/{id}` | `registrasis` | A-09, BB-12 |
| F-09 kode registrasi | `POST /daftar-event/{id}` | `registrasis` | BB-16 |
| F-10 e-tiket | `GET /tiket/{kode}` | `registrasis` | BB-15 |
| F-11 profil peserta | `GET/PUT /profile` | `users` | BB-05 |
| F-12 login admin | `POST /admin/login` | `admins` | A-06, A-07, BB-28 |
| F-13 logout admin | `POST /admin/logout` | `admins` | BB-29 |
| F-14 dasbor admin | `GET /admin/dashboard` | `events`, `registrasis` | A-13 |
| F-15 buat event | `POST /admin/events` | `events` | BB-17, BB-18 |
| F-16 ubah event | `PUT /admin/events/{event}` | `events` | BB-20, BB-21 |
| F-17 daftar pendaftar | `GET /admin/pendaftar` | `registrasis` | A-14 |
| F-18 verifikasi | `PUT /admin/pendaftar/{id}/verifikasi` | `registrasis` | A-15, BB-23 |
| F-19 catatan verifikasi | `PUT /admin/pendaftar/{id}/verifikasi` | `registrasis` | Validasi controller; BB-24 |
| F-20 waktu login terakhir | `POST /admin/login` | `admins` | A-07, BB-28 |

Kode A-xx merujuk pada test otomatis dan BB-xx pada skenario *black-box* di laporan pengujian.

## 10. Penutup

Rancangan ini memetakan kebutuhan EventKita menjadi arsitektur, modul, skema data, proses, antarmuka, keamanan, dan rencana deployment yang dapat diimplementasikan serta diuji. Setiap kebutuhan fungsional memiliki route, tabel, dan bukti pengujian yang jelas.

Pengembangan berikutnya dapat memperluas rancangan dengan paginasi, notifikasi, verifikasi kehadiran, pembayaran, dan audit log tanpa mengubah struktur inti yang sudah ada.
