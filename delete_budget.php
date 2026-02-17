<?php
session_start();

if(!isset($_SESSION['ok'])) {
    header("Location: index.php");
    exit;
}

// منع الرجوع بالـ back
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");


$mainFile  = "data_budget.txt";
$trashFile = "deleted_budget.txt";

$lineIndex = isset($_GET['line']) ? intval($_GET['line']) : -1;

if(!file_exists($mainFile)){
    header("Location: view_budget.php");
    exit;
}

$lines = file($mainFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if($lineIndex >= 0 && isset($lines[$lineIndex])){

    // ➕ إضافة للسلة
    file_put_contents(
        $trashFile,
        $lines[$lineIndex] . PHP_EOL,
        FILE_APPEND
    );

    // ❌ حذف من الملف الأصلي
    unset($lines[$lineIndex]);

    // إعادة كتابة الملف
    file_put_contents(
        $mainFile,
        implode(PHP_EOL, $lines)
    );
}

header("Location: view_budget.php?deleted=1");
exit;
