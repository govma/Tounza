<?php
session_start();

/* ================== Headers Security ================== */
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

/* ================== Session Timeout ================== */
$timeout = 1800;
if(isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)){
    session_unset();
    session_destroy();
    header("Location:index.php");
    exit;
}
$_SESSION['LAST_ACTIVITY'] = time();

/* ================== Auth Check ================== */
if(!isset($_SESSION['ok'])){
    header("Location: index.php");
    exit;
}
$historyFile = __DIR__."/../data/historique.txt";
/* ================== IP + UA Protection ================== */
if(!isset($_SESSION['ip'])){
    $_SESSION['ip'] = $_SERVER['REMOTE_ADDR'];
    $_SESSION['ua'] = $_SERVER['HTTP_USER_AGENT'];
}else{
    if(
        $_SESSION['ip'] !== $_SERVER['REMOTE_ADDR'] ||
        $_SESSION['ua'] !== $_SERVER['HTTP_USER_AGENT']
    ){
        session_destroy();
        header("Location: index.php");
        exit;
    }
}

/* ================== Password File ================== */
$pass_file = "pass.txt";
if(!file_exists($pass_file)){
    file_put_contents($pass_file, password_hash("1234", PASSWORD_DEFAULT));
}
$admin_hash = trim(file_get_contents($pass_file));

/* ================== Anti Brute Force ================== */
if(!isset($_SESSION['tries'])) $_SESSION['tries'] = 0;
if($_SESSION['tries'] >= 5){
    die("⛔ تم حظر المحاولات مؤقتاً");
}

/* ================== CSRF ================== */
if(empty($_SESSION['token'])){
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$message = "";
$force_change = $_SESSION['force_change'] ?? false;

/* ================== Form Processing ================== */
if($_POST){

    if(!hash_equals($_SESSION['token'], $_POST['token'] ?? '')){
        die("⛔ طلب غير مصرح به");
    }

    $old     = trim($_POST['old_pass'] ?? '');
    $new     = trim($_POST['new_pass']);
    $confirm = trim($_POST['confirm_pass']);

    // ✅ إلا ما دخلش بـ PIN خاص old password
    if(!$force_change){
        if(!password_verify($old, $admin_hash)){
            $_SESSION['tries']++;
            $message = "❌ كلمة السر القديمة غير صحيحة";
        }
    }

    if(empty($message)){
        if(strlen($new) < 4){
            $message = "❌ كلمة السر قصيرة جداً";
        }
        elseif($new !== $confirm){
            $message = "❌ التأكيد غير مطابق";
        }
        else{
            file_put_contents($pass_file, password_hash($new, PASSWORD_DEFAULT));
            $_SESSION['tries'] = 0;
            $_SESSION['force_change'] = false;
            session_regenerate_id(true);
            // ===== سجل العملية ف’historique =====
    $user = $_SESSION['user'] ?? 'غير معروف';
    $time = date("Y-m-d H:i:s");
    $action = "تغيير كلمة السر";
    file_put_contents($historyFile, "$time|$user|$action||\n", FILE_APPEND);
            $message = "✅ تم تغيير كلمة السر بنجاح";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تغيير كلمة السر</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Tahoma',Arial;
    background:#020202;
    overflow:hidden;
    color:#fff;
}
/* ===== Moroccan Red Zellige ===== */
body::before{
content:"";
position:fixed;
inset:0;
background:
repeating-linear-gradient(45deg,rgba(255,50,50,.06) 0px,rgba(255,50,50,.06) 2px,transparent 2px,transparent 22px),
repeating-linear-gradient(-45deg,rgba(255,50,50,.04) 0px,rgba(255,50,50,.04) 2px,transparent 2px,transparent 22px);
animation:zellij 35s linear infinite;
pointer-events:none;
}
@keyframes zellij{
from{background-position:0 0}
to{background-position:900px 900px}
}
.pointer-light{
position:fixed;
width:150px;
height:150px;
border-radius:50%;
pointer-events:none;
background:radial-gradient(circle, rgba(255,50,50,0.35) 0%, rgba(255,50,50,0) 70%);
mix-blend-mode:screen;
transform:translate(-50%, -50%);
opacity:0;
}
.card{
position:relative;
width:360px;
padding:42px 32px;
background:rgba(255,255,255,.08);
backdrop-filter:blur(16px);
border-radius:24px;
text-align:center;
}
.card h2{margin-bottom:25px;color:#4a00e0}
.card input{
width:100%;
padding:14px;
margin:10px 0;
border:none;
border-radius:16px;
background:rgba(255,255,255,.14);
color:#fff;
}
.card button{
width:100%;
padding:14px;
margin-top:12px;
border:none;
border-radius:40px;
background:linear-gradient(135deg,#00ffb2,#00c97a);
font-weight:bold;
cursor:pointer;
}
.message{margin-top:16px;font-weight:bold}
.success{color:#00ff9c}
.error{color:#ff6b6b}
</style>
</head>

<body>
<div class="pointer-light" id="pointerLight"></div>

<div class="card">
<h2>تغيير كلمة السر</h2>

<form method="post">
<input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

<?php if(!$force_change): ?>
<input type="password" name="old_pass" placeholder="كلمة السر القديمة" required>
<?php else: ?>
<p style="color:#ffb347;margin-bottom:10px">🔐 تم تفعيل الرمز السري للنظام بنجاح,✅ المرجو اعادة انشاء كلمة المرور </p>
<?php endif; ?>

<input type="password" name="new_pass" placeholder="كلمة السر الجديدة" required>
<input type="password" name="confirm_pass" placeholder="تأكيد كلمة السر" required>
<button>تغيير كلمة السر</button>
</form>
<a href="index.php" class="back">الدخول للنظام</a>
<?php if($message): ?>
<p class="message <?= strpos($message,'✅')===0?'success':'error' ?>">
<?= htmlspecialchars($message) ?>
</p>
<?php endif; ?>
<script>
const pointer=document.getElementById("pointerLight");
document.addEventListener("mousemove",e=>{
pointer.style.left=e.clientX+"px";
pointer.style.top=e.clientY+"px";
pointer.style.opacity=1;
});
document.addEventListener("mouseleave",()=>pointer.style.opacity=0);
</script>
<script>
document.addEventListener('keydown', function(e){
    if(
        (e.ctrlKey && e.key === 'c') ||
        (e.ctrlKey && e.key === 's') ||
        (e.ctrlKey && e.key === 'u')
    ){
        e.preventDefault();
    }
});
</script>
<script>
document.addEventListener('contextmenu', function(e){
    e.preventDefault();
});
</script>
</body>
</html>