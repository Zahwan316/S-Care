<?php
require_once __DIR__ . '/../controller/auth.php';
check_role(['admin', 'guru', 'orang_tua', 'siswa']);

require_once __DIR__ . '/render.php';

echo render_layout([
    'title'   => 'S-CARE · Ganti Password',
    'content' => __DIR__ . '/../section/ganti_password/index.php',
]);
