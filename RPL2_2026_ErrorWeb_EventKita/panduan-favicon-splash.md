# Panduan Favicon & Splash EventKita

Dokumen ini menjelaskan cara memakai, mengganti, dan memverifikasi aset favicon serta splash screen pada aplikasi EventKita. Seluruh aset sudah disalin ke folder `public/` dan tautannya sudah dipasang di layout utama aplikasi.

## Struktur Folder

```text
public/
├── favicon/
│   ├── favicon.ico
│   ├── favicon.svg
│   ├── favicon-16x16.png
│   ├── favicon-32x32.png
│   ├── apple-touch-icon.png
│   ├── android-chrome-192x192.png
│   ├── android-chrome-512x512.png
│   └── site.webmanifest
└── splash/
    └── splash.html
```

Semua path di bawah memakai prefiks `/favicon/`, termasuk `src` ikon di `site.webmanifest`.

## URL di Herd

| Aset | URL |
| --- | --- |
| Favicon SVG | `http://eventkita.test/favicon/favicon.svg` |
| Favicon ICO | `http://eventkita.test/favicon/favicon.ico` |
| Apple touch icon | `http://eventkita.test/favicon/apple-touch-icon.png` |
| Web manifest | `http://eventkita.test/favicon/site.webmanifest` |
| Splash standalone | `http://eventkita.test/splash/splash.html` |

Herd menyajikan situs secara otomatis, sehingga tidak perlu menjalankan web server tambahan.

## Memakai Favicon

Tautan favicon sudah dipasang di `<head>` `resources/views/layouts/app.blade.php`:

```html
<link rel="icon" href="/favicon/favicon.ico" sizes="any">
<link rel="icon" href="/favicon/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/favicon/apple-touch-icon.png">
<link rel="manifest" href="/favicon/site.webmanifest">
```

Untuk halaman baru, gunakan layout `layouts.app` agar favicon dan manifest ikut termuat. Jika halaman dibuat di luar layout tersebut, salin keempat baris di atas ke dalam `<head>`.

## Memakai Splash

### Opsi 1 - Halaman standalone

Buka `http://eventkita.test/splash/splash.html`. Halaman ini merupakan demo mandiri: splash tampil sekitar dua detik, memudar, lalu memperlihatkan contoh `<main>`. Klik splash untuk melewati animasi lebih cepat.

### Opsi 2 - Splash di dalam aplikasi

EventKita memakai cara ini. Tiga bagian berikut sudah terpasang di `resources/views/layouts/app.blade.php`:

1. Blok `<style>` bertanda `{{-- Splash screen --}}`.
2. Blok `<script>` yang diawali `const DURATION = 2000;`.
3. Elemen `<div id="splash">` di dalam `<body>`.

Pengaturan cepat:

| Bagian | Nilai | Keterangan |
| --- | --- | --- |
| `DURATION` | `2000` | Total animasi dalam milidetik |
| `FADE` | `300` | Lama transisi memudar di akhir |
| `--s` | otomatis | Skala kecepatan, dihitung dari `DURATION / 2000` |
| `prefers-reduced-motion` | aktif | Animasi dipersingkat, splash tetap singkat |
| `sessionStorage` | `eventkita:splash` | Mencegah splash tampil berulang pada sesi yang sama |

Splash mengirim event `splash:done` setelah elemen dihapus:

```js
window.addEventListener('splash:done', () => {
    // Mulai sesuatu setelah splash selesai.
});
```

Splash juga dapat dilewati dengan klik. Pada kunjungan berikutnya dalam sesi yang sama, splash tidak ditampilkan lagi karena penanda `sessionStorage`.

## Mengganti Aset

- Timpa file di dalam `public/favicon/` dengan nama file yang sama agar tautan tidak perlu diubah.
- Jika mengganti ikon, perbarui juga `public/favicon/site.webmanifest` agar nilai `sizes` dan `type` sesuai.
- Untuk mengganti splash standalone, edit `public/splash/splash.html`.
- Untuk mengubah durasi splash aplikasi, ubah `DURATION` dan `FADE` pada layout. Pastikan `FADE` lebih kecil dari `DURATION`.
- Setelah mengganti aset, jalankan `npm run build` bila aset dirujuk melalui Vite, lalu muat ulang halaman dengan *hard refresh* agar cache browser tidak memakai ikon lama.

## Verifikasi

1. Buka `http://eventkita.test/favicon/favicon.svg` dan pastikan gambar tampil.
2. Buka `http://eventkita.test/favicon/site.webmanifest` dan pastikan JSON valid.
3. Buka `http://eventkita.test/splash/splash.html` untuk menguji splash standalone.
4. Buka `http://eventkita.test/` pada jendela privat untuk melihat splash aplikasi.
5. Periksa tab browser: ikon EventKita muncul di samping judul halaman.
