<?php
session_start();
if(!isset($_SESSION['ok'])) exit;

require "log.php";

// تعريف user إذا ما كانش معرف
if(!isset($_SESSION['user'])){
    $_SESSION['user'] = "admin"; // غير مثال، من بعد ممكن تولي username ديال login
}
$dataDir = __DIR__ . "/../data";
$file = $dataDir . "/ta9dirat.txt";

$monthyear = trim($_POST['monthyear']);
$code      = trim($_POST['code']);
$nature    = trim($_POST['nature']);
$amount    = trim($_POST['amount']);

$line = $monthyear."|".$code."|".$nature."|".$amount;

file_put_contents(
    $file,
    $line.PHP_EOL,
    FILE_APPEND | LOCK_EX
);

// 🧾 تسجيل فالهيستوريك
logActivity(
    $_SESSION['user'],
    "إدخال تقدير",
    $nature,
    $amount
);

header("Location: ta9dirat.php?ok=1");
exit;
?>