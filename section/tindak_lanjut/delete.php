<?php

require __DIR__ . "/../../controller/tindak_lanjut.php";

$id_tindak_lanjut = $_GET['id_tindak_lanjut'] ?? 0;
destroy($conn, $id_tindak_lanjut);
