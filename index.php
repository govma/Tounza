<?php
session_start();

/* ================== حماية من الكاش ================== */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

/* ================== إعدادات ================== */
$blockedFile ="blocked.txt";
$pass_file = "pass.txt";
$admin_user = "admin";

$maxAttempts = 5;
$blockMinutes = 3; // 3 دقائق
$error = "";

/* ================== إنشاء ملف كلمة المرور (مشفر) ================== */
if(!file_exists($pass_file)){
    $defaultPass = password_hash("1234", PASSWORD_DEFAULT);
    file_put_contents($pass_file, $defaultPass);
}

$admin_pass_hash = trim(file_get_contents($pass_file));

/* ================== نظام الحظر ================== */
$blockedUntil = file_exists($blockedFile)
    ? intval(file_get_contents($blockedFile))
    : 0;

$isBlocked = time() < $blockedUntil;
$remainingSeconds = max(0, $blockedUntil - time());

/* ================== إذا مسجل دخول ================== */
if(isset($_SESSION['ok'])){
    header("Location: loading.php");
    exit;
}

/* ================== تسجيل الدخول ================== */
require_once "log.php";
$_SESSION['attempts'] = $_SESSION['attempts'] ?? 0;

/* ================== PIN ================== */
$PIN = "1900";

/* ================== التحقق من تسجيل الدخول ================== */
if($_POST && !$isBlocked){
    $user = trim($_POST['user'] ?? '');
    $pass = trim($_POST['pass'] ?? '');

    /* ===== دخول بالـ PIN ===== */
    if($pass === $PIN){
        $_SESSION['ok'] = true;
        $_SESSION['force_change'] = true; // خاصو يبدل الباس
        session_regenerate_id(true);

        // سجل عملية دخول بالـ PIN
        logActivity($user ?: "غير معروف", "دخول بالـ PIN", "النظام", "");

        header("Location: pin_verified.php");
        exit;
    }

    /* ===== دخول عادي ===== */
    elseif($user === $admin_user && password_verify($pass, $admin_pass_hash)){
        $_SESSION['ok'] = true;
        $_SESSION['force_change'] = false;
        $_SESSION['attempts'] = 0;
        session_regenerate_id(true);

        // سجل عملية الدخول العادي
        logActivity($user, "دخول", "النظام", "");

        header("Location: loading.php");
        exit;
    }

    /* ===== خطأ ===== */
    else{
        $_SESSION['attempts']++;
        $error = "❌ كلمة المرور غير صحيحة";

        // سجل محاولة فاشلة
        logActivity($user ?: "غير معروف", "محاولة دخول فاشلة", "النظام", "");

        if($_SESSION['attempts'] >= $maxAttempts){
            $blockUntil = time() + ($blockMinutes * 60);
            file_put_contents($blockedFile, $blockUntil);
            $_SESSION['attempts'] = 0;
            $isBlocked = true;
            $remainingSeconds = $blockMinutes * 60;
            $error = "⛔ تم حظر النظام مؤقتًا";

            // سجل عملية الحظر
            logActivity($user ?: "غير معروف", "حظر مؤقت", "النظام", "");
        }
    }
}

if($isBlocked && !$error){
    $error="⛔ النظام محظور مؤقتًا";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>الدخول للنظام</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
/* === CSS يبقى كما هو === */
*{margin:0;padding:0;box-sizing:border-box}
body{height:100vh;display:flex;justify-content:center;align-items:center;font-family:'Tahoma',Arial;background:#020202;color:#fff;overflow:hidden;}
body::before{content:"";position:fixed;inset:0;background:repeating-linear-gradient(45deg, rgba(255,50,50,.06) 0px, rgba(255,50,50,.06) 2px, transparent 2px, transparent 22px), repeating-linear-gradient(-45deg, rgba(255,50,50,.04) 0px, rgba(255,50,50,.04) 2px, transparent 2px, transparent 22px);animation:zellij 35s linear infinite;pointer-events:none;}
@keyframes zellij{from{background-position:0 0}to{background-position:900px 900px}}
.pointer-light{position:fixed;width:150px;height:150px;border-radius:50%;pointer-events:none;background:radial-gradient(circle, rgba(255,50,50,0.35) 0%, rgba(255,50,50,0) 70%);mix-blend-mode:screen;transform:translate(-50%, -50%);transition: transform 0.05s, opacity 0.2s;opacity:0;}
.login-box{position:relative;z-index:2;width:360px;max-width:90%;padding:42px 32px;text-align:center;background:rgba(255,255,255,.08);backdrop-filter: blur(16px);border-radius:24px;border:1px solid rgba(255,255,255,.15);box-shadow:0 30px 90px rgba(0,0,0,.75);}
.glow{position:absolute;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle, rgba(0,255,180,.25), transparent 70%);filter:blur(70px);top:-130px;left:-130px;animation:float 6s ease-in-out infinite;}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(30px)}}
.login-box h1{font-size:2rem;margin-bottom:6px;text-shadow:0 0 18px rgba(0,255,180,.7);}
.login-box h2{font-size:1.25rem;opacity:.85;margin-bottom:22px;}
.login-box input{width:100%;padding:14px;margin:10px 0;border:none;border-radius:16px;background:rgba(255,255,255,.14);color:#fff;font-size:15px;}
.login-box input:focus{outline:none;box-shadow:0 0 16px rgba(0,255,180,.55);}
button{width:100%;padding:14px;margin-top:12px;border:none;border-radius:40px;font-size:16px;font-weight:bold;cursor:pointer;background:linear-gradient(135deg,#00ffb2,#00c97a);color:#000;box-shadow:0 10px 35px rgba(0,255,180,.7);}
.error{margin-top:16px;color:#ff6b6b;font-weight:bold;animation:shake .4s;}
@keyframes shake{0%{transform:translateX(0)}25%{transform:translateX(-6px)}50%{transform:translateX(6px)}75%{transform:translateX(-6px)}100%{transform:translateX(0)}}
.footer{margin-top:18px;font-size:.85rem;opacity:.7;}
</style>
</head>
<body>
<div class="pointer-light" id="pointerLight"></div>
<div class="login-box">
<div class="glow"></div>
<h1>المملكة المغربية</h1>
<h2>جماعة تاونزة</h2>

<form method="post">
<input name="user" placeholder="اسم المستخدم" required <?= $isBlocked?'disabled':'' ?>>
<input type="password" name="pass" placeholder="كلمة المرور " required <?= $isBlocked?'disabled':'' ?>>
<button <?= $isBlocked?'disabled':'' ?>>الدخول للنظام</button>
</form>

<?php if($error): ?>
<div class="error" id="errorBox" data-remaining="<?= $remainingSeconds ?>">
<?= $error ?>
<?php if($isBlocked): ?>
<div style="margin-top:8px">⏳ الوقت المتبقي: <span id="time">00:00</span></div>
<?php endif; ?>
</div>
<?php endif; ?>

<div class="footer">وزارة الداخلية • إقليم أزيلال</div>
</div>

<script>
const pointer=document.getElementById("pointerLight");
document.addEventListener("mousemove",e=>{pointer.style.left=e.clientX+"px";pointer.style.top=e.clientY+"px";pointer.style.opacity=1;});
document.addEventListener("mouseleave",()=>pointer.style.opacity=0);
</script>
<script>
document.addEventListener('keydown', function(e){
if((e.ctrlKey && e.key==='c')||(e.ctrlKey && e.key==='s')||(e.ctrlKey && e.key==='u')){e.preventDefault();}});
document.addEventListener('contextmenu', function(e){e.preventDefault();});
</script>
<script>
const box = document.getElementById("errorBox");

if(box){
    let remaining = parseInt(box.dataset.remaining || 0);
    let timeSpan = document.getElementById("time");

    if(remaining > 0 && timeSpan){
        function tick(){
            let m = Math.floor(remaining / 60);
            let s = remaining % 60;

            timeSpan.textContent =
                String(m).padStart(2,'0') + ":" +
                String(s).padStart(2,'0');

            if(remaining <= 0){
                location.reload();
            }
            remaining--;
        }
        tick();
        setInterval(tick, 1000);
    }
}
</script>
</body>
</html>