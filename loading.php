<?php
session_start();
if(!isset($_SESSION['ok'])){
    header("Location:index.php");
    exit;
}

$nextPage = "madakhil_jama3a.php";
$duration = 3000;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>الدخول للنظام</title>

<style>
body{
    margin:0;
    height:100vh;
    background: radial-gradient(circle at center, #111 0%, #000 70%);
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Tahoma', Arial;
    color:#fff;
    overflow:hidden;
}

/* ===== Halo ===== */
.halo{
    position:absolute;
    width:320px;
    height:320px;
    border-radius:50%;
    background: radial-gradient(circle, rgba(0,255,150,0.15), transparent 70%);
    animation: haloPulse 4s ease-in-out infinite;
}

@keyframes haloPulse{
    0%,100%{transform:scale(1); opacity:.6}
    50%{transform:scale(1.2); opacity:1}
}

/* ===== Container ===== */
.container{
    text-align:center;
    z-index:2;
    animation: fadeIn 2s ease forwards, microShake .35s ease 1.1s;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px)}
    to{opacity:1; transform:translateY(0)}
}

/* اهتزاز خفيف */
@keyframes microShake{
    0%{transform:translateX(0)}
    25%{transform:translateX(-2px)}
    50%{transform:translateX(2px)}
    75%{transform:translateX(-1px)}
    100%{transform:translateX(0)}
}

/* ===== Text ===== */
.title{
    font-size:2.8rem;
    font-weight:bold;
    letter-spacing:2px;
    margin-bottom:10px;
    animation: glow 2.5s ease-in-out infinite;
}

.subtitle{
    font-size:1.7rem;
    margin-bottom:20px;
    opacity:.9;
}

.system{
    font-size:1.2rem;
    letter-spacing:1px;
    opacity:.7;
}

/* ===== Glow ===== */
@keyframes glow{
    0%,100%{text-shadow:0 0 10px rgba(0,255,150,.4)}
    50%{text-shadow:0 0 25px rgba(0,255,150,.9)}
}

/* ===== Line ===== */
.line{
    width:220px;
    height:2px;
    background:linear-gradient(90deg, transparent, #00ff99, transparent);
    margin:20px auto;
    animation: scan 2s linear infinite;
}

@keyframes scan{
    from{background-position:0%}
    to{background-position:200%}
}

/* ===== Footer ===== */
.footer{
    position:absolute;
    bottom:15px;
    font-size:.9rem;
    opacity:.5;
}
</style>
</head>

<body>

<div class="halo"></div>

<div class="container">
    <div class="title">المملكة المغربية</div>
    <div class="subtitle">جماعة تاونزة</div>
    <div class="line"></div>
    <div class="system">النظام المعلوماتي لتدبيرمداخيل الجماعة</div>
</div>

<div class="footer">
وزارة الداخلية • إقليم أزيلال
</div>

<script>
// ===== Sound with Web Audio API =====
function playIntroSound(){
    const ctx = new (window.AudioContext || window.webkitAudioContext)();

    const osc = ctx.createOscillator();
    const gain = ctx.createGain();

    osc.type = "sine";       // ناعم
    osc.frequency.setValueAtTime(120, ctx.currentTime);
    osc.frequency.exponentialRampToValueAtTime(420, ctx.currentTime + 1.2);

    gain.gain.setValueAtTime(0.0001, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.08, ctx.currentTime + 0.8);
    gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + 1.6);

    osc.connect(gain);
    gain.connect(ctx.destination);

    osc.start();
    osc.stop(ctx.currentTime + 1.6);
}

// تشغيل الصوت أول ما تفتح الصفحة
window.addEventListener("load", ()=>{
    setTimeout(playIntroSound, 300);
});

// انتقال
setTimeout(()=>{
    window.location.href = "<?= $nextPage ?>";
}, <?= $duration ?>);
</script>

</body>
</html>