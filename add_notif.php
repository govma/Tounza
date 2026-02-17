<?php
session_start();

// جرب مؤقتاً تحيد شرط session باش تشوف واش الكتابة غادي تمشي
// if(!isset($_SESSION['ok'])) exit;

// المسار الصحيح للملف
$file = _DIR_ . "/notifications.txt";

// جلب البيانات من GET مع قيم افتراضية
$status = $_GET['status'] ?? "success";
$title  = $_GET['title']  ?? "تنبيه";
$msg    = $_GET['msg']    ?? "";

// وقت الإنشاء ووقت القراءة
$created = date("Y-m-d H:i:s");
$read    = ""; // فارغ = غير مقروء

// استخدم ID فريد لكل إشعار باش يكون سهل الحذف بعدين
$id = uniqid();

// السطر النهائي اللي غادي يكتب
$line = "$id|$status|$title|$msg|$created|$read\n";

// الكتابة مع append
if(file_put_contents($file, $line, FILE_APPEND) !== false){
    echo "ok";
} else {
    echo "error: لا يمكن الكتابة في الملف!";
}
?>