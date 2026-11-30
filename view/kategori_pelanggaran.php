<?php

require_once __DIR__ . '/render.php';

echo render_layout([
                    'title'   => 'S-CARE · Student Counseling, Achievement, and Record Evaluation',
                    'content' => __DIR__ . '/../section/kategori_pelanggaran/index.php',
                    ]);
