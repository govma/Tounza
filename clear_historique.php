<?php
session_start();
if(!isset($_SESSION['ok'])) {
    header("Location: index.php");
    exit;
}
$file = __DIR__."/../data/historique.txt";

// مسح سجل العمليات فقط
file_put_contents($file, "");

// رجوع للصفحة
header("Location: historique.php");
exit;