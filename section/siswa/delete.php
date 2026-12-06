<?php

require __DIR__ . "/../../controller/siswa.php";

$nis = $_GET['nis'] ?? 0;
destroy($conn, $nis);
