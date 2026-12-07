<?php
require_once __DIR__ . '/../controller/auth.php';
check_role(['admin']);

require_once __DIR__ . '/render.php';

$URL =  "//{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
$QUERY_URL = $_GET["type"] ?? '';

$DIR_ADD = "/../section/jurusan/add.php";
$DIR_INDEX = "/../section/jurusan/index.php";
$DIR_EDIT = "/../section/jurusan/edit.php";
$DIR_SHOW = "/../section/jurusan/show.php";
$DIR_DELETE = "/../section/jurusan/delete.php";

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
