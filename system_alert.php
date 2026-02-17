<?php
session_start();
if(!isset($_SESSION['ok'])){
    header("Location:index.php");
    exit;
}

// مثال على المشاكل: key = نوع المشكلة, value = true/false
$systemAlerts = [
    'تسجيل مفقود' => false,
    'خطأ في النظام' => false,
    'مشكلة اتصال' => false
];

// شرط: إذا ta9dirat.txt فارغ => تسجيل مفقود
$file = "ta9dirat.txt";
if(file_exists($file)){
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if(count($lines) == 0){
        $systemAlerts['تسجيل مفقود'] = true;
    }
}

// شرط: مثال خطأ النظام
if(!file_exists("data_budget.txt")){
    $systemAlerts['خطأ في النظام'] = true;
}

// شرط: مثال مشكلة اتصال (افتراضي false)
$systemAlerts['مشكلة اتصال'] = false;

// هل هناك أي مشكلة؟
$alertNeeded = in_array(true, $systemAlerts);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تنبيه النظام</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{font-family:Arial; background:#f4f6fb; margin:0; padding:0;}
#alertOverlay{
    display:none; position:fixed; top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.7); z-index:9999;
    display:flex; justify-content:center; align-items:center;
}
#alertBox{
    background:#fff; padding:30px; border-radius:20px; text-align:center;
    width:90%; max-width:450px; box-shadow:0 0 40px rgba(0,0,0,0.3);
    animation: popIn 0.6s ease;
}
@keyframes popIn{
    0%{transform:scale(0.5); opacity:0;}
    100%{transform:scale(1); opacity:1;}
}
#alertBox h2{color:#e74c3c; margin-bottom:10px;}
#alertBox p{margin-bottom:15px; font-size:16px;}
#alertBox ul{list-style:none;padding:0; margin-bottom:20px;}
#alertBox ul li{margin:5px 0; font-weight:bold;}
#alertBox button{
    background:#e74c3c; color:#fff; border:none; padding:12px 25px;
    border-radius:10px; font-size:16px; cursor:pointer;
}
#confettiCanvas{
    position:fixed; top:0; left:0; width:100%; height:100%;
    pointer-events:none; z-index:9998;
}
</style>
</head>
<body>

<?php if($alertNeeded): ?>
<audio id="alertSound">
  <source src="data:audio/wav;base64,UklGRiQAAABXQVZFZm10IBAAAAABAAEAESsAACJWAAACABAAZGF0YRAAAAAAAP//AAD//wAA" type="audio/wav">
</audio>

<canvas id="confettiCanvas"></canvas>

<div id="alertOverlay">
    <div id="alertBox">
        <h2>⚠️ تنبيه النظام!</h2>
        <p>تم اكتشاف المشكلات التالية:</p>
        <ul>
            <?php foreach($systemAlerts as $type => $active){
                if($active) echo "<li>$type</li>";
            } ?>
        </ul>
        <button onclick="closeAlert()">تم</button>
    </div>
</div>

<script>
// عرض التحذير + تشغيل الصوت
const overlay = document.getElementById("alertOverlay");
overlay.style.display = "flex";
document.getElementById("alertSound").play();

// إغلاق التحذير
function closeAlert(){ overlay.style.display="none"; }

// إغلاق بالـ ESC
document.addEventListener('keydown', function(e){
    if(e.key === "Escape") closeAlert();
});

// ===== Confetti بسيط =====
const canvas = document.getElementById('confettiCanvas');
const ctx = canvas.getContext('2d');
canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

const confetti = [];
const colors = ['#e74c3c','#f1c40f','#2ecc71','#3498db'];

for(let i=0;i<150;i++){
    confetti.push({
        x: Math.random()*canvas.width,
        y: Math.random()*canvas.height-canvas.height,
        r: Math.random()*6+4,
        d: Math.random()*30+10,
        color: colors[Math.floor(Math.random()*colors.length)],
        tilt: Math.random()*10-10,
        tiltAngleIncrement: Math.random()*0.07+0.05
    });
}

function draw(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    confetti.forEach(f=>{
        ctx.beginPath();
        ctx.lineWidth = f.r/2;
        ctx.strokeStyle = f.color;
        ctx.moveTo(f.x+f.tilt+f.r/4,f.y);
        ctx.lineTo(f.x+f.tilt,f.y+f.tilt+f.r/4);
        ctx.stroke();

        f.tilt += f.tiltAngleIncrement;
        f.y += (Math.cos(f.d)+3+f.r/2)/2;

        if(f.y>canvas.height) f.y=0;
        if(f.x>canvas.width) f.x=0;
    });
    requestAnimationFrame(draw);
}
draw();

// أغلق التحذير بعد 5 ثواني تلقائياً
setTimeout(closeAlert, 5000);
</script>
<?php endif; ?>

</body>
</html>