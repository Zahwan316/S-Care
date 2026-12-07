<?php
require_once __DIR__ . '/../controller/auth.php';
check_role(['admin']);

require __DIR__ . '/render.php';

$type = $_GET['type'] ?? 'index';

switch($type){
    case 'add':
        $title = 'Tambah Orang Tua';
        $section = __DIR__ . "/../section/orang_tua/add.php";
        break;
    case 'edit':
        $title = 'Edit Orang Tua';
        $section = __DIR__ . "/../section/orang_tua/edit.php";
        break;
    case 'show':
        $title = 'Detail Orang Tua';
        $section = __DIR__ . "/../section/orang_tua/show.php";
        break;
    case 'delete':
        $section = __DIR__ . "/../section/orang_tua/delete.php";
        require $section;
        return;
        break;
    default:
        $title = 'Orang Tua';
        $section = __DIR__ . "/../section/orang_tua/index.php";
        break;
}

render_layout($title, $section, $title);
