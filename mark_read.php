<?php
session_start();
if(!isset($_SESSION['ok'])) exit;

$id = $_GET['id'] ?? '';
$file = "notifications.txt";

if(!$id || !file_exists($file)) exit;

$lines = file($file, FILE_IGNORE_NEW_LINES);
$new = [];

foreach($lines as $l){
    $p = explode("|", $l);
    if(($p[0] ?? '') === $id){
        $p[5] = date("Y-m-d H:i:s");
    }
    $new[] = implode("|", $p);
}

file_put_contents($file, implode(PHP_EOL, $new));
echo "ok";