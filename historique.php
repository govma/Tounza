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
$file = $dataDir . "/historique.txt";
$logs = file_exists($file)
    ? array_reverse(file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES))
    : [];
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>سجل العمليات</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
body{
    margin:0;
    font-family:'Segoe UI',Tahoma;
    background:#f0f2f5;
    color:#2c3e50;
}

/* HEADER */
.header{
    background:#1e293b;
    color:#fff;
    padding:20px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:4px solid #2563eb;
}
.header h1{margin:0;font-size:1.6rem;}
.actions{display:flex;gap:10px;}
.actions a{
    text-decoration:none;
    padding:8px 14px;
    border-radius:6px;
    font-size:.85rem;
    font-weight:600;
    transition:.3s;
}
.back{background:#64748b;color:#fff;}
.clear{background:#ef4444;color:#fff;}
.actions a:hover{opacity:.85; transform:scale(1.05);}

/* CONTAINER */
.container{
    max-width:900px;
    margin:30px auto;
    padding:0 15px;
}

/* TIMELINE */
.timeline{position:relative;margin-left:30px;}
.timeline::before{
    content:'';
    position:absolute;
    left:7px;
    top:0;
    bottom:0;
    width:2px;
    background:#cbd5e1;
}

.item{
    position:relative;
    margin-bottom:25px;
    padding-left:45px;
    opacity:0;
    transform:translateY(10px);
    animation: fadeIn 0.5s forwards;
}
@keyframes fadeIn{
    to {opacity:1; transform:translateY(0);}
}
.dot{
    position:absolute;
    left:0;
    top:6px;
    width:16px;
    height:16px;
    background:#2563eb;
    border-radius:50%;
    transition:.3s;
}
.card{
    background:#fff;
    border-radius:10px;
    padding:15px 20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:.3s;
}
.card:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
.card.income{border-left:5px solid #16a34a;}  /* mda5il = khadra */
.card.expense{border-left:5px solid #ef4444;} /* masraf = hamra */
.card.password{border-left:5px solid #f59e0b;} /* pass change = borto9ali */

.card .top{
    display:flex;
    justify-content:space-between;
    font-size:.85rem;
    color:#64748b;
}
.card .action{
    margin:8px 0;
    font-weight:600;
}
.card .details{
    font-size:.9rem;
    color:#334155;
}
.empty{
    text-align:center;
    padding:50px;
    color:#64748b;
}
@media (max-width:600px){
    .timeline{margin-left:0;}
    .item{padding-left:20px;}
    .dot{left:-2px;}
}
</style>
</head>
<body>

<div class="header">
    <div>
        <h1>سجل العمليات</h1>
    </div>
    <div class="actions">
        <a href="madakhil_jama3a.php" class="back">رجوع</a>
        <a href="clear_historique.php" class="clear"
           onclick="return confirm('هل أنت متأكد من مسح السجل بالكامل؟')">
           مسح السجل
        </a>
    </div>
</div>

<div class="container">
<?php if(empty($logs)): ?>
    <div class="empty">لا توجد عمليات مسجلة</div>
<?php else: ?>
    <div class="timeline">
        <?php foreach($logs as $line): 
            $p = explode("|",$line);

            // color coding
            $actionClass = '';
            $icon = '🔹';
            if(strpos($p[2],'تغيير كلمة السر') !== false) { $actionClass='password'; $icon='🔑'; }
            elseif(!empty($p[4]) && floatval($p[4])>0) { $actionClass='income'; $icon='💰'; }
            else { $actionClass='expense'; $icon='📝'; }
        ?>
            <div class="item">
                <div class="dot"></div>
                <div class="card <?= $actionClass ?>">
                    <div class="top">
                        <div><?= $icon ?> <?= $p[1] ?? '' ?></div>
                        <div>🕒 <?= $p[0] ?? '' ?></div>
                    </div>
                    <div class="action"><?= $p[2] ?? '' ?></div>
                    <div class="details">
                        <?= $p[3] ?? '' ?> 
                        <?php if(!empty($p[4])): ?>
                            — <b><?= $p[4] ?> د.م</b>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
</div>

<script>
document.addEventListener('keydown', function(e){
    if((e.ctrlKey && e.key === 'c') || (e.ctrlKey && e.key === 's') || (e.ctrlKey && e.key === 'u')){
        e.preventDefault();
    }
});
document.addEventListener('contextmenu', function(e){ e.preventDefault(); });
</script>

</body>
</html>