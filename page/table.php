<?php

/**
 * Contoh halaman tabel.
 * table.html memasang struktur + fungsi renderTable(),
 * section/table.html mengisi header/baris dan memanggilnya.
 */
require_once __DIR__ . '/render.php';

$componentDir = __DIR__ . '/../component/';
$sectionDir = __DIR__ . '/../section/';

echo render_layout([
    'title' => 'Accounts · ERP Software',
    'content_html' => file_get_contents($componentDir . 'table.html')
        . file_get_contents($sectionDir . 'table.html'),
]);
