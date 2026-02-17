<?php  
session_start();  
if(!isset($_SESSION['ok'])) exit;  
  
require "log.php";  
  
// تعريف user  
if(!isset($_SESSION['user'])){  
    $_SESSION['user'] = "admin";  
}  
  
$dataDir = __DIR__ . "/../data";  
$file = $dataDir . "/data_budget.txt";  
  
// المعطيات  
$monthyear = trim($_POST['monthyear']) ."-01"; // مثال: 2024-05  
$code      = trim($_POST['code']);  
$nature    = trim($_POST['nature']);  
$amount    = (float) trim($_POST['amount']);  
  
// ✅ الجديد: checkbox  
$oldCredit = isset($_POST['old_credit']) ? 1 : 0;  
  
$line = $monthyear."|".$code."|".$nature."|".$amount."|".$oldCredit;  
  
file_put_contents($file, $line.PHP_EOL, FILE_APPEND | LOCK_EX);  
  
// تحويل التاريخ لسنة  
$incomeYear  = date("Y", strtotime($monthyear . "-01"));  
$currentYear = date("Y");  
  
// ⚠️ هنا غير توضيح منطقي (ما كنبدلو والو فالملف)  
if ($incomeYear < $currentYear) {  
    // أداء ديال كريدي قديم  
    // ➜ غادي يتحسب أوتوماتيك فـ "من الباقي استخلاصه"  
    $typeLog = "استخلاص من كريدي قديم";  
} else {  
    // مداخيل السنة الحالية  
    $typeLog = "مدخول السنة";  
}  
  
// تسجيل فالهيستوريك  
logActivity(  
    $_SESSION['user'],  
    $typeLog,  
    $nature,  
    $amount  
);  
  
header("Location: budget_madakhil.php?ok=1");  
exit;  
?>