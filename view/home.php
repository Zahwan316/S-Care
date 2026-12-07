<?php
require_once __DIR__ . '/../controller/auth.php';
check_session();

require_once __DIR__ . '/render.php';

echo render_layout([
                    'title'   => 'S-CARE · Student Counseling, Achievement, and Record Evaluation',
                    'content' => __DIR__ . '/../section/home/index.php',
                    ]);
