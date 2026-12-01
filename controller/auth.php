<?php

function throwback_empty_id($target){
    if($target == '' || $target == null){
        header("location: " . $_SERVER['HTTP_REFERER']);
    }
}

function check_session(){
    
}

?>