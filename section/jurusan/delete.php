<?php

require __DIR__ . "/../../controller/jurusan.php";

$id_jurusan = $_GET['id_jurusan'] ?? 0;
destroy($conn, $id_jurusan);
