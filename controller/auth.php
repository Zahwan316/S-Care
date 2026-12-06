<?php

session_start();

function throwback_empty_id($target){
    if($target == '' || $target == null){
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}

function check_session(){
    if($_SESSION['token'] == null){
        header("location:/../section/auth/login.php");
        return false;
    }

    return true;
}

function check_role($role, $accepted_role){
    
}

check_session();

?>