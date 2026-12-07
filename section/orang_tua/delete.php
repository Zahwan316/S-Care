<?php

require __DIR__ . "/../../controller/orang_tua.php";

$nik = $_GET['nik'] ?? 0;
destroy($conn, $nik);
