<?php
$id = $_GET['id'] ?? '';
$file = "notifications.txt";

$lines = file($file, FILE_IGNORE_NEW_LINES);
$new = [];

foreach($lines as $l){
    $p = explode("|",$l);
    if($p[0]==$id && empty($p[5])){
        $p[5] = date("Y-m-d H:i:s");
        $l = implode("|",$p);
    }
    $new[] = $l;
}

file_put_contents($file, implode(PHP_EOL,$new));
header("Location: madakhil_jama3a.php");