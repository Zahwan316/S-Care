# ERP Layout Components (HTML + Tailwind)

File layout di folder ini berupa **HTML + satu `header.php` untuk breadcrumb dinamis**. Styling memakai **Tailwind CSS** lewat CDN dan didefinisikan sebagai utility dengan `@apply` di dalam `layout.php`. Tidak ada build step dan tidak ada library chart.

## Files

| File | Isi |
| --- | --- |
| `layout.php` | Shell lengkap + Tailwind config + token + SVG sprite + script interaksi. Punya placeholder `{{TITLE}}`, `{{SIDEBAR}}`, `{{HEADER}}`, `{{CONTENT}}` |
| `sidebar.html` | Sidebar 240px: brand, navigasi Business/Management, sub-item Accounting, user footer |
| `header.php` | Header 64px: breadcrumb, search, task pill, theme toggle, notification |
| `table.html` | Tabel HTML statis dengan kolom Aksi (lihat, edit, hapus) |
| `section/accounts.html` | Isi halaman Accounts: heading, 3 KPI card, chart analytics, 2 invoice card |
| `README.md` | Dokumentasi ini |

Sprite ikon didefinisikan sekali di `layout.php`, lalu dipakai ulang dengan `<use href="#i-...">` di file HTML lain.

> Tailwind dipakai lewat CDN agar langsung jalan tanpa build. Untuk production, bisa diganti dengan CSS Tailwind yang di-compile dan script CDN di `layout.php` dihapus.

## Contoh halaman

Lihat `view/accounts.php`. Isinya hanya:

```php
<?php
require_once __DIR__ . '/render.php';

echo render_layout([
    'title'   => 'Accounts · ERP Software',
    'content' => __DIR__ . '/../section/accounts.html',
]);
```

`render.php` mengganti placeholder di `layout.php` dengan `sidebar.html`, `header.php`, dan file konten yang kamu pilih. Jadi konten tersebut otomatis berada di dalam `<main class="erp-content">`.

Jalankan preview:

```bash
php -S localhost:8000
```

lalu buka `http://localhost:8000/view/accounts.php`.

## Memakai konten lain

Buat file HTML baru, misalnya `section/laporan.html`, lalu panggil:

```php
<?php
require_once __DIR__ . '/render.php';

echo render_layout([
    'title'   => 'Laporan · ERP Software',
    'content' => __DIR__ . '/../section/laporan.html',
]);
```

Kalau `content` tidak diisi, default-nya `section/accounts.html`. Untuk memakai potongan tertentu, salin saja bagian yang diinginkan dari `accounts.html` ke file kontenmu — semua class Tailwind sudah tersedia di `layout.php`.

## Komponen tabel

`component/table.html` sekarang **HTML statis murni**: tidak ada PHP, tidak ada JavaScript. Salin seluruh `<section>` di dalamnya ke file konten/halaman mana pun, lalu ubah teks header, isi `<tbody>`, dan `href` aksi sesuai kebutuhan.

Kolom terakhir bernama **Aksi** dan berisi tiga tautan ikon: lihat (biru), edit (hijau), hapus (merah). Di bawah tabel ada pagination statis: teks "Menampilkan ... dari ... data", tombol Sebelumnya/Berikutnya, dan nomor halaman. Ganti `href="#"` dengan route asli dan sesuaikan jumlah halaman.

```html
<td>
  <div class="erp-action-cell">
    <a class="erp-action-button erp-action-button--view" href="/lihat/1" title="Lihat" aria-label="Lihat">...</a>
    <a class="erp-action-button erp-action-button--edit" href="/edit/1" title="Edit" aria-label="Edit">...</a>
    <a class="erp-action-button erp-action-button--danger" href="/hapus/1" title="Hapus" aria-label="Hapus">...</a>
  </div>
</td>
```

Style tabel dan ikon (`#i-eye`, `#i-edit`, `#i-trash`) sudah tersedia di `layout.php`, jadi tidak perlu menambah CSS/JS lagi.

## Interaksi bawaan

Atribut ini dipakai script di `layout.php`:

| Atribut | Fungsi |
| --- | --- |
| `data-collapse` | Toggle sidebar 240px ↔ 72px |
| `data-collapse-hide` | Elemen yang disembunyikan saat sidebar collapse |
| `data-theme-set="light|dark"` | Ganti token warna via `data-theme` di `<html>` |
| `data-theme-group` | Group untuk toggle light/dark |
| `data-segment-group` + `data-segment` | Segmented control (12 months / 30 days / 24 hours) |
| `data-dropdown-wrap` + `data-dropdown` | Dropdown (Import/Export, Filters, kebab, notifikasi, user) |
| `data-expand` + `aria-controls` | Expand/collapse submenu navigasi |
| `data-confirm-delete` | Konfirmasi hapus dengan SweetAlert2; isi atribut opsional untuk nama data |
| `data-delete-url` | Endpoint hapus; kalau kosong/`#`, baris tabel hanya dihapus di browser (fallback frontend) |
| `data-success-toast="ditambahkan\|diedit\|dihapus"` | Memunculkan toast sukses |

SweetAlert2 dimuat lewat CDN di `layout.php` dan `view/auth/login.php`. Pakai `Swal.fire({ ... })` di halaman mana pun yang memakai layout; contoh:

```js
Swal.fire({ title: 'Berhasil', icon: 'success' });
```

Toast sukses juga muncul otomatis kalau halaman dibuka dengan `?success=ditambahkan`, `?success=diedit`, atau `?success=dihapus`. Controller cukup redirect ke URL tersebut setelah query berhasil.

## Design tokens

Token berupa CSS variable di `layout.php`:

```css
--erp-canvas: #F7F8FA;
--erp-surface: #FFFFFF;
--erp-border: #EAECEF;
--erp-text: #111315;
--erp-muted: #6B7280;
--erp-active: #F0F1F4;
--erp-positive: #10B981;
--erp-positive-bg: #ECFDF5;
--erp-negative: #EF4444;
--erp-negative-bg: #FEF2F2;
--erp-primary: #111315;
```

Warna chart: `#E14B8E`, `#4338CA`, `#F97316`, `#7C3AED`, `#10B981`, `#EF4444`.

Radius: card `12px`, button `8px`, pill `999px`. Sidebar `240px`, header `64px`, gap grid `20px`.
