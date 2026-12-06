# Pengembangan Aplikasi - EventKita

Folder ini berisi catatan pengembangan aplikasi EventKita. Kode sumber tidak disalin ke dalam folder ini karena aplikasi Laravel berada langsung di root repository.

## 1. Repositori

| Atribut | Keterangan |
| --- | --- |
| Repositori | <https://github.com/si-oss08/EventKita>, <https://github.com/ferdimuhammed777-ux/EventKita> |
| URL clone | `https://github.com/si-oss08/EventKita.git` `https://github.com/ferdimuhammed777-ux/EventKita.git`|
| Branch utama | `main` |
| Aplikasi lokal | <http://eventkita.test/> |
| Aplikasi publik | <https://eventkita.infinityfreeapp.com/> |
| Lisensi | MIT |

```bash
git clone https://github.com/si-oss08/EventKita.git
cd EventKita
```
```bash
git clone https://github.com/ferdimuhammed777-ux/EventKita.git
cd EventKita
```

## 2. Teknologi

| Lapisan | Teknologi | Versi |
| --- | --- | --- |
| Framework | Laravel | 13.38.0 |
| Bahasa | PHP | 8.4.28 |
| Basis data | MySQL (`event_kita`) | 8.x |
| Tampilan | Blade + Tailwind CSS | Tailwind 4 |
| Build tool | Vite | 8.x |
| Pengujian | Pest | 5.3 |
| Formatter | Laravel Pint | 1.27 |
| Lingkungan lokal | Laravel Herd | - |
| Hosting | InfinityFree | PHP 8.3+ |

## 3. Struktur Kode

| Path | Isi |
| --- | --- |
| `app/Http/Controllers/` | `AuthController`, `EventController`, `RegistrasiController` |
| `app/Models/` | `User`, `Admin`, `Event`, `Registrasi` |
| `app/Providers/` | `AppServiceProvider` |
| `bootstrap/app.php` | Konfigurasi middleware dan pengalihan guest |
| `config/auth.php` | Guard `web` dan guard `admin` |
| `database/migrations/` | Skema `users`, `admins`, `events`, `registrasis`, cache, jobs |
| `database/seeders/` | `DatabaseSeeder` (user demo) dan `AdminSeeder` (admin demo) |
| `routes/web.php` | 22 route publik, peserta, dan admin |
| `resources/views/` | Layout, halaman publik, peserta, dan admin |
| `resources/css/app.css` | Tailwind dan gaya global |
| `public/build/` | Aset Vite hasil build |
| `tests/Feature/` | Test fitur EventKita dan contoh feature test |
| `tests/Unit/` | Contoh unit test |

## 4. Modul Aplikasi

| Modul | Komponen | Fungsi |
| --- | --- | --- |
| Publik | `EventController@index`, `@show` | Menampilkan event `publish` dan detail berdasarkan slug |
| Autentikasi peserta | `AuthController` | Registrasi, login, logout, dan profil |
| Area peserta | `RegistrasiController` | Dasbor riwayat, pendaftaran event, dan e-tiket |
| Autentikasi admin | `AuthController` | Login/logout admin dengan guard `admin` |
| Dasbor admin | `EventController@dashboard` | Statistik event, pendaftaran, dan approval |
| Pengelolaan event | `EventController@create`, `@store`, `@edit`, `@update` | Membuat dan mengubah event milik admin |
| Verifikasi | `RegistrasiController@adminPendaftar`, `@verifikasi` | Daftar pendaftar dan keputusan terima/tolak |

## 5. Cara Menjalankan Secara Lokal

### Opsi A - Laravel Herd

1. Letakkan repository di folder Herd, misalnya `C:\Users\<nama>\Herd\EventKita`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan:

   ```dotenv
   APP_NAME=EventKita
   APP_URL=http://eventkita.test
   DB_CONNECTION=mysql
   DB_DATABASE=event_kita
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Jalankan:

   ```bash
   composer install
   npm install
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan db:seed --class=AdminSeeder
   npm run build
   ```

4. Buka <http://eventkita.test/>.

### Opsi B - `php artisan serve`

```bash
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan db:seed --class=AdminSeeder
npm run dev
php artisan serve
```

Aplikasi dapat dibuka pada `http://127.0.0.1:8000`.

### Opsi C - Script setup

Repository menyediakan `composer run setup` untuk install dependensi, menyalin `.env`, membuat application key, dan membangun aset. Script ini tidak menjalankan migrasi; jalankan `php artisan migrate` lalu seeder admin secara terpisah.

## 6. Data Awal dan Akun Demo

| Peran | Kredensial | Sumber |
| --- | --- | --- |
| Admin | username `admin`, kata sandi `password123` | `php artisan db:seed --class=AdminSeeder` |
| Peserta | email `test@example.com`, kata sandi `password` | `php artisan db:seed` (UserFactory) |

Catatan:

- `DatabaseSeeder` membuat satu user demo melalui factory dan **tidak** memanggil `AdminSeeder`.
- Jalankan `php artisan db:seed --class=AdminSeeder` secara terpisah agar akun admin tersedia.
- Pada hosting, data demo berasal dari import `eventkita.sql`; lihat [`../06_Aplikasi_Final/README.md`](../06_Aplikasi_Final/README.md).

## 7. Verifikasi

| Pemeriksaan | Perintah | Ekspektasi |
| --- | --- | --- |
| Test otomatis | `php artisan test --compact` | 18 test lulus, 44 assertion |
| Daftar route | `php artisan route:list --except-vendor` | 22 route terdaftar |
| Format kode | `vendor/bin/pint --test` | Tidak ada pelanggaran |
| Build aset | `npm run build` | `public/build/manifest.json` diperbarui |
| Migrasi | `php artisan migrate:status` | Seluruh migrasi berstatus `Ran` |

Hasil pengujian lengkap ada pada [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md).

## 8. Batasan Pengembangan

- Tidak ada pembayaran online; kolom `harga` bersifat informatif.
- Tidak ada notifikasi email/SMS dan verifikasi email.
- Tidak ada reset kata sandi dan *rate limiting* login.
- Daftar pendaftar belum menggunakan paginasi atau pencarian.
- Status `hadir` tersedia di enum, tetapi belum diekspos pada form verifikasi.
- Status event belum berubah otomatis setelah tanggal selesai.
- Penghapusan event secara permanen akan menghapus registrasi terkait melalui cascade.
- Poster disimpan pada disk `public`; hosting dengan filesystem sementara memerlukan pencadangan atau object storage.

## 9. Tautan Terkait

- [Rancangan sistem](../02_Rancangan_Sistem/rancangan-sistem.md)
- [Desain UI/UX](../03_Desain_UI_UX/README.md)
- [Laporan pengujian](../05_Pengujian_Sistem/laporan-pengujian.md)
- [Aplikasi final](../06_Aplikasi_Final/README.md)
- [Panduan penggunaan](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md)
