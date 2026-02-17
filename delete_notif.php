<?php
$file = "notifications.txt";
$time = $_GET['time'] ?? '';

if(!$time || !file_exists($file)) exit;

$lines = file($file, FILE_IGNORE_NEW_LINES);
$new = [];

foreach($lines as $l){
    $p = explode("|", $l);

    if(($p[4] ?? '') === $time){
        // نعلّموه كمقروء
        $p[5] = date("Y-m-d H:i:s");
        $l = implode("|", $p);
    }

    $new[] = $l;
}

file_put_contents($file, implode(PHP_EOL, $new));
