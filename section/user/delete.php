<?php

require __DIR__ . "/../../controller/user.php";

$id_user = $_GET['id_user'] ?? 0;
destroy($conn, $id_user);
