<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

function throwback_empty_id($target){
    if($target == '' || $target == null){
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}

function check_session(){
    $role = strtolower((string)($_SESSION['role'] ?? ''));
    if($role === ''){
        header("location: /view/auth/login.php");
        exit;
    }

    return true;
}

function check_role($accepted_roles = [], $accepted_jabatan = []){
    check_session();

    $role = strtolower((string)($_SESSION['role'] ?? ''));
    $jabatan = strtolower((string)($_SESSION['jabatan'] ?? ''));

    if($role === 'orang tua'){
        $role = 'orang_tua';
    }

    $normalized_roles = array_map(function($r){
        $r = strtolower((string)$r);
        return $r === 'orang tua' ? 'orang_tua' : $r;
    }, $accepted_roles);

    if(!empty($normalized_roles) && !in_array($role, $normalized_roles, true)){
        header("location: /view/home.php?error=akses");
        exit;
    }

    if($role === 'guru' && !empty($accepted_jabatan)){
        $normalized_jabatan = array_map(function($j){
            return strtolower((string)$j);
        }, $accepted_jabatan);

        if(!in_array($jabatan, $normalized_jabatan, true)){
            header("location: /view/home.php?error=akses");
            exit;
        }
    }

    return true;
}

?>
