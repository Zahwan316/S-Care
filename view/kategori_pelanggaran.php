<?php
require_once __DIR__ . '/../controller/auth.php';
require_once __DIR__ . '/render.php';

$URL =  "//{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
$QUERY_URL = $_GET["type"] ?? '';

if(in_array($QUERY_URL, ['add', 'edit', 'delete'], true)){
    check_role(['admin', 'guru'], ['bk', 'mapel']);
} else {
    check_role(['admin', 'guru']);
}

$DIR_ADD = "/../section/kategori_pelanggaran/add.php";
$DIR_INDEX = "/../section/kategori_pelanggaran/index.php";
$DIR_EDIT = "/../section/kategori_pelanggaran/edit.php";
$DIR_SHOW = "/../section/kategori_pelanggaran/show.php";
$DIR_DELETE = "/../section/kategori_pelanggaran/delete.php";

function checkIsContainURL($DIR_EDIT, $DIR_ADD, $DIR_INDEX, $DIR_SHOW, $DIR_DELETE, $QUERY_URL){
    switch($QUERY_URL){
        case "edit":
            return $DIR_EDIT;
            break;
        case "show":
            return $DIR_SHOW;
            break;
        case "add":
            return $DIR_ADD;
            break;
        case "delete":
            return $DIR_DELETE;
            break;
        default:
            return $DIR_INDEX;
            break;
    }
}

echo render_layout([
    'title'   => 'S-CARE · Student Counseling, Achievement, and Record Evaluation',
    'content' => __DIR__ . checkIsContainURL($DIR_EDIT, $DIR_ADD, $DIR_INDEX, $DIR_SHOW, $DIR_DELETE, $QUERY_URL),
]);
