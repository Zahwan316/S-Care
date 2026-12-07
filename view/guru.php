<?php
require_once __DIR__ . '/../controller/auth.php';
check_role(['admin']);

require __DIR__ . '/render.php';

$type = $_GET['type'] ?? 'index';

switch($type){
    case 'add':
        $title = 'Tambah Guru';
        $section = __DIR__ . "/../section/guru/add.php";
        break;
    case 'edit':
        $title = 'Edit Guru';
        $section = __DIR__ . "/../section/guru/edit.php";
        break;
    case 'show':
        $title = 'Detail Guru';
        $section = __DIR__ . "/../section/guru/show.php";
        break;
    case 'delete':
        $section = __DIR__ . "/../section/guru/delete.php";
        require $section;
        return;
        break;
    default:
        $title = 'Guru';
        $section = __DIR__ . "/../section/guru/index.php";
        break;
}

render_layout($title, $section, $title);
