<?php
session_start();
require_once "log.php"; // باش نقدر نسجل الخروج

$user = $_SESSION['user'] ?? "غير معروف";

// سجل عملية الخروج
logActivity($user, "خروج", "النظام");

// مسح جميع متغيرات الجلسة
$_SESSION = [];

// تدمير الجلسة فعليًا
session_destroy();

// مسح كوكي الجلسة إذا كانت موجودة
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// توجيه المستخدم لصفحة الأنيميشن بعد الخروج
header("Location: logout_animation.php");
exit;