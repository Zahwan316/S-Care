<?php

require __DIR__ . "/../../controller/jenis_sanksi.php";

$id_sanksi = $_GET['id_sanksi'] ?? 0;
destroy($conn, $id_sanksi);
