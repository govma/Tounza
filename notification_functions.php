<?php
$file = "notifications.txt";

function addNotification($type, $title, $message){
    global $file;

    $id = uniqid();
    $created = date("Y-m-d H:i:s");
    $read = "";

    $line = "$id|$type|$title|$message|$created|$read\n";
    file_put_contents($file, $line, FILE_APPEND);
}

function notificationExists($title){
    global $file;
    if(!file_exists($file)) return false;

    foreach(file($file, FILE_IGNORE_NEW_LINES) as $l){
        $p = explode("|", $l);
        if(($p[2] ?? '') === $title){
            return true;
        }
    }
    return false;
}