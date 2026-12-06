<?php
    require __DIR__ . "/../../controller/tahun_ajaran.php";

    $id_tahun = $_GET['id_tahun'] ?? 0;
    destroy($conn, $id_tahun);
