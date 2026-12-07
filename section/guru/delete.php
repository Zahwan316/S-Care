<?php

require __DIR__ . "/../../controller/guru.php";

$nip = $_GET['nip'] ?? 0;
destroy($conn, $nip);
