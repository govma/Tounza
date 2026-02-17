<?php
session_start();

if(!isset($_SESSION['ok'])) {
    header("Location: index.php");
    exit;
}

// منع الكاش
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

$mainFile  = "ta9dirat.txt";
$trashFile = "deleted_ta9dirat.txt";

$lineIndex = isset($_GET['line']) ? intval($_GET['line']) : -1;

if(!file_exists($mainFile)){
    header("Location: ta9rir_ta9dirat.php");
    exit;
}

$lines = file($mainFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if($lineIndex >= 0 && isset($lines[$lineIndex])){

    // ➕ نضيف السطر لسلة المحذوفات
    file_put_contents(
        $trashFile,
        $lines[$lineIndex] . PHP_EOL,
        FILE_APPEND
    );

    // ❌ نحيد السطر من الملف الأصلي
    unset($lines[$lineIndex]);

    // نعاود نكتب الملف بلا داك السطر
    file_put_contents(
        $mainFile,
        implode(PHP_EOL, $lines)
    );
}

// نرجعو للتقرير
header("Location: ta9rir_ta9dirat.php?deleted=1");
exit;
