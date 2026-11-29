<?php

/**
 * Contoh halaman: cukup panggil render_layout().
 * Semua isi section/accounts.html otomatis masuk ke dalam <main> layout.
 */
require_once __DIR__ . '/render.php';

echo render_layout([
    'title'   => 'Accounts · ERP Software',
    'content' => __DIR__ . '/../section/accounts.html',
]);
