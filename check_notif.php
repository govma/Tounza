<?php
$file = "notifications.txt";
$last = $_GET['last'] ?? '';

$new = null;

if(!file_exists($file)){
    echo json_encode(null);
    exit;
}

foreach(array_reverse(file($file, FILE_IGNORE_NEW_LINES)) as $l){
    $p = explode("|", $l);

    $type    = $p[1] ?? '';
    $title   = $p[2] ?? '';
    $msg     = $p[3] ?? '';
    $created = $p[4] ?? '';
    $read    = $p[5] ?? '';

    // ✅ شرط صارم: غير جديد + غير مقروء
    if(empty($read) && strtotime($created) > strtotime($last)){
        $new = [
            "type"  => $type,
            "title" => $title,
            "msg"   => $msg,
            "time"  => $created
        ];
        break;
    }
}

echo json_encode($new);
