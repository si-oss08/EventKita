# Desain UI/UX EventKita

Folder ini berisi desain antarmuka EventKita: 13 wireframe SVG monokrom dan 5 screenshot aplikasi hasil implementasi. Wireframe dibuat sebagai *high-fidelity wireframe* agar mudah dicetak, dibagikan, dan dijadikan acuan implementasi.

| Atribut | Keterangan |
| --- | --- |
| Proyek | EventKita |
| Artefak | Wireframe SVG dan screenshot aplikasi |
| Gaya artefak | Monokrom (hitam, putih, abu-abu) |
| Kanvas wireframe | 1280 × 900 px |
| Screenshot | 1440 × 1000 px, diambil dari `http://eventkita.test` |
| Tanggal | 2 Desember 2026 |

## 1. Prinsip Desain

1. **Monokromatik pada artefak** - wireframe hanya memakai hitam, putih, dan gradasi abu-abu agar fokus pada struktur dan hierarki.
2. **Konsistensi** - navbar, kartu, tombol, field, badge, dan footer memakai bentuk yang sama di seluruh halaman.
3. **Hierarki jelas** - judul tebal, subjudul lebih ringan, label kecil, dan aksi utama berupa tombol solid.
4. **Kepadatan informasi** - data event dan pendaftaran disajikan dalam kartu dan tabel agar mudah dipindai.
5. **Arah pengguna jelas** - alur navigasi diberikan terpisah pada `12-alur-navigasi.svg`.
6. **Siap cetak** - SVG dapat dibuka dan dicetak tanpa kehilangan detail.

## 2. Style Guide

Artefak: [`Wireframe/00-style-guide.svg`](Wireframe/00-style-guide.svg)

### Palet warna

| Peran | Nilai | Penggunaan |
| --- | --- | --- |
| Hitam tinta | `#111111` | Judul, tombol primer, logo, garis tegas |
| Teks utama | `#222222` | Isi utama |
| Teks sekunder | `#555555` | Deskripsi, label |
| Teks pendukung | `#8a8a8a` | Metadata, placeholder |
| Garis terang | `#c9c9c9` | Batas kartu, pemisah |
| Garis gelap | `#9a9a9a` | Batas field aktif |
| Permukaan utama | `#ffffff` | Latar halaman dan kartu |
| Permukaan sekunder | `#f4f4f4` | Panel, sidebar |
| Permukaan tersier | `#e9e9e9` | Badge, blok nonaktif |
| Permukaan gelap | `#dcdcdc` | Aksen abu-abu |

### Tipografi

| Elemen | Spesifikasi |
| --- | --- |
| Font antarmuka | Inter, Segoe UI, Arial, sans-serif |
| Font kode | Cascadia Mono, Consolas, monospace |
| Judul halaman | 21-28 px, tebal 800 |
| Judul kartu | 14-18 px, tebal 700 |
| Teks isi | 11-13 px, berat 400 |
| Label form | 10,5-11 px, tebal 700 |
| Badge | 8,5-10 px, tebal 700, huruf kapital |

### Bentuk dan jarak

| Elemen | Spesifikasi |
| --- | --- |
| Radius tombol | 9 px |
| Radius kartu | 12-16 px |
| Radius field | 8-9 px |
| Tinggi field | 40 px |
| Tinggi tombol | 36-40 px |
| Padding kartu | 16-24 px |
| Jarak antarseksi | 24-40 px |
| Lebar konten | 1136 px di dalam bingkai 1280 px |

## 3. Komponen

| Komponen | Aturan visual |
| --- | --- |
| Navbar | Logo kotak `EK` hitam, nama EventKita, tautan Home/Events, tombol Login dan Register |
| Tombol primer | Isi `#111111`, teks putih, radius 9 px, tebal 700 |
| Tombol sekunder | Isi putih, garis `#c9c9c9`, teks `#111111` |
| Field | Label tebal, kotak putih dengan garis abu-abu, placeholder `#8a8a8a` |
| Badge | Bentuk pil, isi putih atau hitam, teks kecil tebal |
| Kartu event | Poster, judul, tanggal, lokasi, harga, kuota, dan tombol detail |
| Kartu statistik | Angka besar tebal, label kecil, ikon garis sederhana |
| Tabel | Header tebal dengan garis bawah, baris bergaris tipis, aksi di kolom kanan |
| Sidebar admin | Menu dasbor, event, pendaftar, dan logout |
| Footer | Latar hitam, logo putih, teks abu-abu muda |

## 4. Inventaris Layar

### 4.1 Wireframe

| No | File | Halaman | Fokus utama |
| ---: | --- | --- | --- |
| 1 | [`00-style-guide.svg`](Wireframe/00-style-guide.svg) | Style guide | Warna, tipografi, komponen |
| 2 | [`01-beranda.svg`](Wireframe/01-beranda.svg) | Beranda | Hero, statistik, daftar event publish |
| 3 | [`02-login-peserta.svg`](Wireframe/02-login-peserta.svg) | Login peserta | Form email dan kata sandi |
| 4 | [`03-registrasi-peserta.svg`](Wireframe/03-registrasi-peserta.svg) | Registrasi peserta | Nama, email, kata sandi, konfirmasi |
| 5 | [`04-detail-event.svg`](Wireframe/04-detail-event.svg) | Detail event | Poster, informasi, tombol daftar |
| 6 | [`05-dasbor-peserta.svg`](Wireframe/05-dasbor-peserta.svg) | Dasbor peserta | Riwayat pendaftaran dan status |
| 7 | [`06-e-tiket.svg`](Wireframe/06-e-tiket.svg) | E-tiket | Kode registrasi, detail event, status |
| 8 | [`07-profil-peserta.svg`](Wireframe/07-profil-peserta.svg) | Profil peserta | Ubah nama dan kata sandi |
| 9 | [`08-login-admin.svg`](Wireframe/08-login-admin.svg) | Login admin | Form username dan kata sandi |
| 10 | [`09-dasbor-admin.svg`](Wireframe/09-dasbor-admin.svg) | Dasbor admin | Statistik, event terbaru, sidebar |
| 11 | [`10-form-event.svg`](Wireframe/10-form-event.svg) | Form event | Input event dan unggah poster |
| 12 | [`11-verifikasi-pendaftar.svg`](Wireframe/11-verifikasi-pendaftar.svg) | Verifikasi pendaftar | Tabel pendaftar dan aksi terima/tolak |
| 13 | [`12-alur-navigasi.svg`](Wireframe/12-alur-navigasi.svg) | Alur navigasi | Peta halaman publik, peserta, admin |

### 4.2 Screenshot

Screenshot diambil dari aplikasi lokal menggunakan Microsoft Edge *headless* pada lebar 1440 px. Halaman yang dipilih tidak memerlukan login.

| No | File | Halaman | URL |
| ---: | --- | --- | --- |
| 1 | [`01-beranda.png`](Screenshot/01-beranda.png) | Beranda | `http://eventkita.test/` |
| 2 | [`02-detail-event.png`](Screenshot/02-detail-event.png) | Detail event | `http://eventkita.test/event/seminar-ai` |
| 3 | [`03-login.png`](Screenshot/03-login.png) | Login peserta | `http://eventkita.test/login` |
| 4 | [`04-register.png`](Screenshot/04-register.png) | Registrasi peserta | `http://eventkita.test/register` |
| 5 | [`05-admin-login.png`](Screenshot/05-admin-login.png) | Login admin | `http://eventkita.test/admin/login` |

![Screenshot beranda EventKita](Screenshot/01-beranda.png)

## 5. Alur Navigasi

Artefak: [`Wireframe/12-alur-navigasi.svg`](Wireframe/12-alur-navigasi.svg)

### Publik

`Beranda` → `Detail Event` → `Login Peserta` atau `Registrasi Peserta` → `Dasbor Peserta`. Dari beranda juga tersedia akses ke `Login Admin`.

### Peserta

`Dasbor Peserta` → `E-Tiket`, `Profil Peserta`, atau kembali ke detail event untuk mendaftar.

### Admin

`Login Admin` → `Dasbor Admin` → `Tambah Event` / `Edit Event` atau `Verifikasi Pendaftar`.

## 6. Responsif dan Aksesibilitas

| Aspek | Ketentuan |
| --- | --- |
| Mobile | Satu kolom, navigasi ringkas, tombol aksi selebar layar |
| Tablet | Dua kolom kartu, sidebar admin dapat diringkas |
| Desktop | Konten maksimum 1136 px, grid tiga kolom untuk kartu event |
| Tabel | Dapat digulir horizontal pada layar kecil |
| Kontras | Teks utama memenuhi kontras tinggi terhadap permukaan |
| Fokus | Tombol dan tautan memiliki keadaan fokus yang terlihat |
| Form | Label eksplisit, pesan error di dekat field, tipe input sesuai data |
| Gambar | Poster memiliki teks alternatif |
| Gerak | Splash menghormati `prefers-reduced-motion` |

## 7. Catatan Implementasi

- Wireframe menggunakan palet monokrom, sedangkan aplikasi memakai aksen indigo-violet Tailwind dan mendukung mode gelap. Struktur, hierarki, dan komponen tetap mengikuti wireframe.
- Status pada desain direpresentasikan sebagai badge: `pending`, `diterima`, `ditolak` untuk registrasi; `draft`, `publish`, `selesai`, `batal` untuk event.
- Tombol dan field pada SVG adalah panduan visual, bukan komponen interaktif.
- Implementasi Blade memakai utilitas responsif Tailwind (`sm`, `md`, `lg`, `xl`) dan komponen layout `resources/views/layouts/app.blade.php`.
- Splash screen dan favicon sudah terpasang; panduan penggantian aset ada di [`../panduan-favicon-splash.md`](../panduan-favicon-splash.md).

## 8. Validasi Artefak

Seluruh SVG dan Draw.io telah diperiksa sebagai XML yang *well-formed*:

```powershell
Get-ChildItem -Recurse -Include *.svg,*.drawio .\RPL2_2026_ErrorWeb_EventKita |
    ForEach-Object { [xml](Get-Content -Raw $_.FullName) | Out-Null }
```

Hasil: 22 SVG (13 wireframe + 9 diagram) dan 10 Draw.io valid. Rincian hasil pengujian tersedia pada [`../05_Pengujian_Sistem/laporan-pengujian.md`](../05_Pengujian_Sistem/laporan-pengujian.md).

## 9. Tautan Terkait

- [Rancangan sistem](../02_Rancangan_Sistem/rancangan-sistem.md)
- [Diagram Mermaid](../02_Rancangan_Sistem/diagram-mermaid.md)
- [Panduan penggunaan](../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md)
- [Aplikasi lokal](http://eventkita.test/)
