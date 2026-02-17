<?php
session_start();

if(!isset($_SESSION['ok']) || empty($_SESSION['force_change'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تفعيل وضع الاسترجاع</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:radial-gradient(circle at center,#020202,#000);
    color:#00ffb2;
    font-family:'Tahoma',Arial;
    overflow:hidden;
}
body::before{
    content:"";
    position:fixed;
    inset:0;
    background:
      repeating-linear-gradient(
        45deg,
        rgba(255,0,0,.05) 0px,
        rgba(255,0,0,.05) 2px,
        transparent 2px,
        transparent 24px
      ),
      repeating-linear-gradient(
        -45deg,
        rgba(0,255,0,.05) 0px,
        rgba(0,255,0,.05) 2px,
        transparent 2px,
        transparent 24px
      );
    animation:bgmove 20s linear infinite;
}
@keyframes bgmove{
    from{background-position:0 0}
    to{background-position:800px 800px}
}

.box{
    text-align:center;
    z-index:2;
    animation:zoomIn 1s ease;
}
@keyframes zoomIn{
    from{opacity:0;transform:scale(.6)}
    to{opacity:1;transform:scale(1)}
}

.shield{
    width:140px;
    height:140px;
    border-radius:50%;
    border:5px solid #ff0000;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto;
    box-shadow:0 0 50px rgba(255,0,0,.9), 0 0 30px rgba(0,255,0,.7);
    animation:pulse 1.5s infinite;
}
@keyframes pulse{
    0%{box-shadow:0 0 20px rgba(255,0,0,.6),0 0 15px rgba(0,255,0,.5);}
    50%{box-shadow:0 0 70px rgba(255,0,0,1),0 0 50px rgba(0,255,0,.9);}
    100%{box-shadow:0 0 20px rgba(255,0,0,.6),0 0 15px rgba(0,255,0,.5);}
}

.shield span{
    font-size:64px;
}

h1{
    margin-top:25px;
    font-size:1.8rem;
    text-shadow:0 0 20px #ff0000,0 0 15px #00ff00;
}

p{
    margin-top:12px;
    font-size:1.05rem;
    opacity:.9;
}
</style>
</head>
<body>

<div class="box">
    <div class="shield">
        <span>🔐</span>
    </div>
    <h1>وضع الاسترجاع مفعل</h1>
    <p>تم التحقق من رمز PIN بنجاح</p>
</div>

<!-- صوت مدمج Base64 -->
<audio id="secureSound" autoplay>
<source src="data:audio/wav;base64,UklGRrQAAABXQVZFZm10IBAAAAABAAEAESsAACJWAAACABAAZGF0YYQAAAAA//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A//+M//8A//8A" type="audio/wav">
</audio>

<script>
setTimeout(()=>{
    window.location.href="changepass.php";
},2400);
</script>

</body>
</html>