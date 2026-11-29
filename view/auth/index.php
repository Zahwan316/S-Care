<?php
    $url =  "//{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
    
    if(!str_contains($url, 'view')){
        die("Cannot access the file from this url, make sure you have accesed right url (using view), example http://localhost/view/...");
    }
?>