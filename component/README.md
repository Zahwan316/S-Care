# ERP Layout Components (HTML + Tailwind)

File layout di folder ini berupa **HTML + satu `header.php` untuk breadcrumb dinamis**. Styling memakai **Tailwind CSS** lewat CDN dan didefinisikan sebagai utility dengan `@apply` di dalam `layout.html`. Tidak ada build step dan tidak ada library chart.

## Files

| File | Isi |
| --- | --- |
| `layout.html` | Shell lengkap + Tailwind config + token + SVG sprite + script interaksi. Punya placeholder `{{TITLE}}`, `{{SIDEBAR}}`, `{{HEADER}}`, `{{CONTENT}}` |
| `sidebar.html` | Sidebar 240px: brand, navigasi Business/Management, sub-item Accounting, user footer |
| `header.php` | Header 64px: breadcrumb, search, task pill, theme toggle, notification |
| `table.html` | Komponen tabel reusable + fungsi `renderTable()` |
| `section/accounts.html` | Isi halaman Accounts: heading, 3 KPI card, chart analytics, 2 invoice card |
| `README.md` | Dokumentasi ini |

Sprite ikon didefinisikan sekali di `layout.html`, lalu dipakai ulang dengan `<use href="#i-...">` di file HTML lain.

> Tailwind dipakai lewat CDN agar langsung jalan tanpa build. Untuk production, bisa diganti dengan CSS Tailwind yang di-compile dan script CDN di `layout.html` dihapus.

## Contoh halaman

Lihat `page/accounts.php`. Isinya hanya:

```php
<?php
require_once __DIR__ . '/render.php';

echo render_layout([
    'title'   => 'Accounts · ERP Software',
    'content' => __DIR__ . '/../section/accounts.html',
]);
```

`render.php` mengganti placeholder di `layout.html` dengan `sidebar.html`, `header.php`, dan file konten yang kamu pilih. Jadi konten tersebut otomatis berada di dalam `<main class="erp-content">`.

Jalankan preview:

```bash
php -S localhost:8000
```

lalu buka `http://localhost:8000/page/accounts.php`.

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

Kalau `content` tidak diisi, default-nya `section/accounts.html`. Untuk memakai potongan tertentu, salin saja bagian yang diinginkan dari `accounts.html` ke file kontenmu — semua class Tailwind sudah tersedia di `layout.html`.

## Komponen tabel

File `table.html` berisi struktur tabel + fungsi `renderTable(target, config)`. Header ditentukan bebas oleh pemanggil; kolom **Aksi** (lihat, edit, hapus) ditambahkan otomatis ke ujung tabel.

Contoh pemakaian ada di `section/table.html` dan halaman `page/table.php`:

```html
<script>
  renderTable('#erp-table', {
    headers: ['No', 'Nama Akun', 'Kode', 'Saldo'],
    rows: [
      ['1', 'Kas', '1010', '$ 7,500.00'],
    ],
    onAction: function (action, row, index) {
      console.log(action, row, index); // 'lihat' | 'edit' | 'hapus'
    }
  });
</script>
```

- `headers` bebas diisi sesuai kebutuhan. Kalau sudah ada `'Aksi'`, tidak akan diduplikat.
- `rows` berupa array of arrays (urutan mengikuti `headers`).
- Tombol aksi memanggil `onAction(action, row, index)`. Tombol hapus memakai style merah.

## Interaksi bawaan

Atribut ini dipakai script di `layout.html`:

| Atribut | Fungsi |
| --- | --- |
| `data-collapse` | Toggle sidebar 240px ↔ 72px |
| `data-collapse-hide` | Elemen yang disembunyikan saat sidebar collapse |
| `data-theme-set="light|dark"` | Ganti token warna via `data-theme` di `<html>` |
| `data-theme-group` | Group untuk toggle light/dark |
| `data-segment-group` + `data-segment` | Segmented control (12 months / 30 days / 24 hours) |
| `data-dropdown-wrap` + `data-dropdown` | Dropdown (Import/Export, Filters, kebab, notifikasi, user) |
| `data-expand` + `aria-controls` | Expand/collapse submenu navigasi |

## Design tokens

Token berupa CSS variable di `layout.html`:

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
