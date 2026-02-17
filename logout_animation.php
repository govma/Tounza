<?php
session_start();
session_unset();
session_destroy();

$nextPage = "index.php";
$duration = 4000; // مدة التحميل بالملي ثانية
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تسجيل الخروج...</title>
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

/* Halo effect */
.halo{
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background: radial-gradient(circle, rgba(0,255,150,0.15), transparent 70%);
    animation: haloPulse 4s ease-in-out infinite;
}

@keyframes haloPulse{
    0%,100%{transform:scale(1); opacity:.6}
    50%{transform:scale(1.2); opacity:1}
}

/* Container */
.container{
    text-align:center;
    z-index:2;
    animation: fadeIn 1.5s ease forwards;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px)}
    to{opacity:1; transform:translateY(0)}
}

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

@keyframes glow{
    0%,100%{text-shadow:0 0 10px rgba(0,255,150,.4)}
    50%{text-shadow:0 0 25px rgba(0,255,150,.9)}
}

/* Progress bar */
.progress-container{
    width:320px;
    height:16px;
    background:rgba(255,255,255,0.15);
    border-radius:8px;
    overflow:hidden;
    margin:20px auto;
}
.progress-bar{
    width:0%;
    height:100%;
    border-radius:8px;
    box-shadow:0 0 10px #0f0;
    transition: width 0.05s linear;
}

/* Footer */
.footer-text{
    position:absolute;
    bottom:15px;
    font-size:0.9rem;
    text-align:center;
    width:100%;
    opacity:0.8;
}
</style>
</head>
<body>

<div class="halo"></div>

<div class="container">
    <div class="title">المملكة المغربية</div>
    <div class="subtitle">جماعة تاونزة</div>
    <div class="system">النظام المعلوماتي للجماعة</div>
</div>

<div class="progress-container">
    <div class="progress-bar" id="progress"></div>
</div>

<div class="footer-text">وزارة الداخلية • إقليم أزيلال</div>

<audio id="logoutSound">
    <source src="https://www.soundjay.com/buttons/sounds/button-09.mp3" type="audio/mpeg">
</audio>

<script>
let progress = document.getElementById('progress');
let start = 0;
let duration = <?= $duration ?>;
let increment = 100/(duration/40);
let soundPlayed = false;
let sound = document.getElementById('logoutSound');

function playSoundOnce(){
    if(!soundPlayed){
        sound.play().catch(()=>{});
        soundPlayed = true;
    }
}

let interval = setInterval(()=>{
    start += increment;
    if(start>=100){ start=100; clearInterval(interval);}
    progress.style.width = start+'%';
},40);

// Play sound on first interaction
['click','mousemove','keydown','touchstart'].forEach(evt=>{
    window.addEventListener(evt, playSoundOnce, {once:true});
});

// Redirect after duration
setTimeout(()=>{
    window.location.href = "<?= $nextPage ?>";
}, duration);
</script>

</body>
</html>