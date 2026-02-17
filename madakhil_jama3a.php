<?php  
session_start();  
header("X-Frame-Options: DENY");  
header("X-Content-Type-Options: nosniff");  
header("Referrer-Policy: no-referrer");  
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");  
header("Cache-Control: post-check=0, pre-check=0", false);  
header("Pragma: no-cache");  
header("Expires: 0");  
$timeout = 1800; // 30 دقيقة  
  
if(isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)){  
    session_unset();  
    session_destroy();  
    header("Location:index.php");  
    exit;  
}  
$_SESSION['LAST_ACTIVITY'] = time();  
if(!isset($_SESSION['ok'])){  
    header("Location:index.php");  
    exit;  
}  
  
$dataDir = __DIR__ . "/../data";  
$budgetFile  = $dataDir . "/data_budget.txt";  
$ta9dirFile  = $dataDir . "/ta9dirat.txt";  
$notifFile   = $dataDir . "/notifications.txt";  
$forceShowTitles = ["هام", "تنبيه عاجل"];  
  
$year = date("Y");  
  
$actualsByNature = [];  
$totalActual = 0;  
if(file_exists($budgetFile)){  
    foreach(file($budgetFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line){  
        $p = explode("|",$line);  
        if(count($p)!=4) continue;  
        $lineYear = explode("-", $p[0])[0];  
        if($lineYear != $year) continue;  
        $nature = $p[2];  
        $amount = floatval($p[3]);  
        $totalActual += $amount;  
        if(!isset($actualsByNature[$nature])){  
            $actualsByNature[$nature] = ['amount'=>0,'codes'=>[]];  
        }  
        $actualsByNature[$nature]['amount'] += $amount;  
        $actualsByNature[$nature]['codes'][] = $p[1];  
    }  
}  
  
$estimatesByNature = [];  
$totalEstimate = 0;  
if(file_exists($ta9dirFile)){  
    foreach(file($ta9dirFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line){  
        $p = explode("|",$line);  
        if(count($p)!=4) continue;  
        $lineYear = explode("-", $p[0])[0];   
        if($lineYear != $year) continue;      
        $nature = $p[2];  
        $amount = floatval($p[3]);  
        $totalEstimate += $amount;  
        if(!isset($estimatesByNature[$nature])){  
            $estimatesByNature[$nature] = ['amount'=>0,'codes'=>[]];  
        }  
        $estimatesByNature[$nature]['amount'] += $amount;  
        $estimatesByNature[$nature]['codes'][] = $p[1];  
    }  
}  

function notifExpired($created, $read){  
    $now = time();  
    if($read){  
        return ($now - strtotime($read)) > 24*3600;  
    }  
    return ($now - strtotime($created)) > 72*3600;  
}  

if(file_exists($notifFile)){  
    $lines = file($notifFile, FILE_IGNORE_NEW_LINES);  
    $new = [];  
    foreach($lines as $l){  
        $p = explode("|",$l);  
        if(!notifExpired($p[4] ?? null, $p[5] ?? null)){  
            $new[] = $l;  
        }  
    }  
    file_put_contents($notifFile, implode(PHP_EOL,$new));  
}  

$toast = null;  
if(file_exists($notifFile)){  
    foreach(file($notifFile, FILE_IGNORE_NEW_LINES) as $l){  
        $p = explode("|", $l);  
        $title = $p[2];  
        $read = $p[5] ?? null;  
        $forceShow = in_array($title, $forceShowTitles);  
        if(empty($read) || $forceShow){  
            $toast = $p;  
            break;  
        }  
    }  
}  
?>  

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>جماعة تاونزة</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;}
body{margin:0;font-family:'Segoe UI',Tahoma;background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);min-height:100vh;color:#fff;}

/* HEADER */
.lux-header {text-align:center;padding:25px 20px;background:linear-gradient(135deg,#1f1c2c,#928dab);color:#fff;position:relative;overflow:hidden;border-radius:0 0 30px 30px;box-shadow:0 3px 10px rgba(0,0,0,0.25);}
.lux-header h1 {font-size:2rem;font-weight:800;letter-spacing:2px;background:linear-gradient(90deg,#ffd700,#ff6f61,#00fff7);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-size:200% 200%;animation:textGradient 5s ease infinite;text-transform:uppercase;margin:0 0 5px 0;}
.lux-header p {font-size:0.85rem;opacity:0.85;font-style:italic;letter-spacing:1px;}
@keyframes textGradient{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}

/* Ticker */
.ticker{display:flex;overflow:hidden;background:rgba(255,255,255,0.1);border-radius:15px;margin:15px auto;max-width:1200px;padding:10px 0;box-shadow:0 6px 15px rgba(0,0,0,.2);}
.ticker-item{flex:0 0 auto;padding:0 25px;font-size:0.9rem;display:flex;align-items:center;gap:6px;font-weight:500;white-space:nowrap;animation:tickerMove 20s linear infinite;}
.ticker-item i{color:#ffd700;}
@keyframes tickerMove{0%{transform:translateX(100%);}100%{transform:translateX(-100%);}}

/* Cards */
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:30px;padding:20px 30px;max-width:1200px;margin:auto;}
.card{background:rgba(255,255,255,0.12);backdrop-filter:blur(14px);border-radius:22px;padding:25px 20px;text-align:center;text-decoration:none;color:#fff;border:1px solid rgba(255,255,255,0.2);box-shadow:0 15px 40px rgba(0,0,0,.3);transition:.4s ease;position:relative;overflow:hidden;}
.card i{font-size:48px;margin-bottom:15px;color:#00ffb3;transition:.4s;}
.card h3{font-size:1.05rem;margin:0;}
.card:hover{transform:translateY(-8px) scale(1.03);box-shadow:0 20px 50px rgba(0,0,0,.45);}
.card:hover i{color:#ffd369;transform:scale(1.15) rotate(-5deg);}

/* Logout & Footer */
.logout{display:block;width:200px;margin:30px auto 40px;padding:12px;text-align:center;background:linear-gradient(135deg,#ff416c,#ff4b2b);border-radius:30px;color:#fff;text-decoration:none;font-weight:bold;box-shadow:0 10px 25px rgba(0,0,0,.35);transition:.4s;}
.logout:hover{transform:scale(1.07);box-shadow:0 18px 40px rgba(0,0,0,.5);}
.footer{text-align:center;padding-bottom:20px;opacity:.7;font-size:.9rem;}

/* Watermark */
.lion-watermark{position:fixed;bottom:80px;left:50%;transform:translateX(-50%);width:420px;height:420px;background-image:url("lion.png");background-size:contain;background-repeat:no-repeat;background-position:center;opacity:0.08;filter:grayscale(100%);border-radius:50%;pointer-events:none;user-select:none;z-index:0;}
.cards, .ticker, .lux-header, .logout, .footer{position:relative;z-index:2;}

/* LUX NEW YEAR POPUP */
.lux-ny {
    position: fixed;
    top: 20%;
    left: 50%;
    transform: translateX(-50%) scale(0.8);
    width: 520px;
    max-width: 92%;
    padding: 35px 40px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(18px);
    border-radius: 28px;
    border: 1px solid rgba(255,255,255,0.25);
    box-shadow:
        0 25px 60px rgba(0,0,0,.45),
        inset 0 0 25px rgba(255,255,255,.15);
    text-align: center;
    color: #fff;
    z-index: 9999;
    opacity: 0;
    animation: luxIn .8s ease forwards;
}

.lux-ny h2{
    margin:0;
    font-size:2.2rem;
    font-weight:800;
    background: linear-gradient(90deg,#ffd700,#ff9f1c,#00fff7);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.lux-ny p{
    margin-top:12px;
    font-size:1rem;
    opacity:.9;
    letter-spacing:1px;
}

@keyframes luxIn{
    to{opacity:1; transform:translateX(-50%) scale(1);}
}
@keyframes luxOut{
    to{opacity:0; transform:translateX(-50%) scale(.85);}
}

/* GOLD CONFETTI */
.gold{
    position:fixed;
    width:8px;height:8px;
    background:gold;
    top:-10px;
    border-radius:50%;
    animation:fall 5s linear forwards;
    z-index:9998;
}
@keyframes fall{
    to{transform:translateY(110vh) rotate(360deg); opacity:0;}
}
</style>
</head>
<body>
<div class="lux-header">
  <h1>الجماعة الترابية تاونزة</h1>
  <p>النظام المعلوماتي لتدبير مداخيل الجماعة</p>
</div>

<div class="ticker">
  <div class="ticker-item">
    <i class="fa-solid fa-money-bill-wave"></i> إجمالي المداخيل: 
    <b><?= number_format($totalActual,2) ?> د.م</b>
  </div>
  
  <div class="ticker-item">
    <i class="fa-solid fa-chart-pie"></i> إجمالي التقديرات: 
    <b><?= number_format($totalEstimate,2) ?> د.م</b>
  </div>
  
  <?php 
  $diff = $totalActual - $totalEstimate; 
  $diffColor = $diff >= 0 ? "green" : "red"; 
  ?>
  <div class="ticker-item">
    <i class="fa-solid fa-scale-balanced"></i> الفرق: 
    <b style="color:<?= $diffColor ?>"><?= number_format($diff,2) ?> د.م</b>
  </div>

  <?php 
  // حساب النسبة
  $percent = $totalEstimate > 0 ? ($totalActual / $totalEstimate) * 100 : 0; 

  // تحديد اللون حسب النسبة
  if($percent < 50) $percentColor = "red";
  elseif($percent >= 50 && $percent < 60) $percentColor = "orange";
  elseif($percent >= 60 && $percent <= 100) $percentColor = "green";
  else $percentColor = "blue";
  ?>
  <div class="ticker-item">
    <i class="fa-solid fa-percent"></i> النسبة: 
    <b style="color:<?= $percentColor ?>"><?= number_format($percent,2) ?> %</b>
  </div>
</div>

<div class="cards">
  <a href="budget_madakhil.php" class="card"><i class="fa-solid fa-money-bill-wave"></i><h3>إدخال مداخيل الميزانية</h3></a>
  <a href="view_budget.php" class="card"><i class="fa-solid fa-chart-line"></i><h3>لائحة مداخيل الميزانية</h3></a>
  <a href="ta9dirat.php" class="card"><i class="fa-solid fa-pen-to-square"></i><h3>إدخال تقديرات الميزانية</h3></a>
  <a href="ta9rir_ta9dirat.php" class="card"><i class="fa-solid fa-chart-pie"></i><h3>لائحة تقديرات الميزانية</h3></a>
  <a href="ta9diratt.php" class="card"><i class="fa-solid fa-scale-balanced"></i><h3>مقارنة التقديرات والمداخيل</h3></a>
  <a href="changepass.php" class="card"><i class="fa-solid fa-key"></i><h3>تغيير كلمة المرور</h3></a>
  <a href="historique.php" class="card"><i class="fa-solid fa-clock-rotate-left"></i><h3>سجل العمليات</h3></a>
</div>

<a href="logout.php" class="logout" onclick="return confirm('هل تريد تسجيل الخروج؟')">🚪 تسجيل الخروج</a>
<div class="footer">المملكة المغربية • وزارة الداخلية • جماعة تاونزة</div>

<div class="lion-watermark"></div>

<audio id="newYearSound" preload="auto">
  <source src="newyear.mp3" type="audio/mpeg">
</audio>

<script>
document.addEventListener("click", function playOnce() {
  const audio = document.getElementById("newYearSound");
  audio.volume = 0.7;
  audio.play().catch(()=>{});
  document.removeEventListener("click", playOnce);
}, { once: true });
</script>
<script>
// Disable inspect & right click
document.addEventListener('keydown', e => { if((e.ctrlKey && ['c','s','u'].includes(e.key))) e.preventDefault(); });
document.addEventListener('contextmenu', e => e.preventDefault());

const today = new Date("");
const year = today.getFullYear();
const key = "luxNY_" + year;


if(
  today.getDate() === 1 &&
  today.getMonth() === 0 &&
  !localStorage.getItem(key)
){
    const box = document.getElementById("luxNY");
    const sound = document.getElementById("nySound");
    box.style.display="block";
    sound.volume = 0.4;
    sound.play().catch(()=>{});

    // confetti
    for(let i=0;i<80;i++){
        let c=document.createElement("div");
        c.className="gold";
        c.style.left=Math.random()*100+"vw";
        c.style.animationDelay=Math.random()*1+"s";
        document.body.appendChild(c);
        setTimeout(()=>c.remove(),5000);
    }

    setTimeout(()=>{
        box.style.animation="luxOut .6s forwards";
        setTimeout(()=>box.remove(),600);
    },5000);

    localStorage.setItem(key,"done");
}
</script>
</body>
</html>