<?php
session_start();
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

$timeout = 1800;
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

$dataFile = __DIR__."/../data/data_budget.txt";
$data = [];
$totalAmount = 0;
$startMonth = $_GET['start'] ?? '';
$endMonth   = $_GET['end'] ?? '';

if(file_exists($dataFile)){
    $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach($lines as $i=>$line){
        $parts = explode("|",$line);
        if(count($parts)>=4){
            $monthYear = $parts[0];
            // 2. convert to timestamp for filtering
    $monthYearTimestamp = strtotime($monthYear);
    if($startMonth && $monthYearTimestamp < strtotime($startMonth . "-01")) continue;
    if($endMonth && $monthYearTimestamp > strtotime($endMonth . "-01 +1 month -1 day")) continue;

    $parts[] = $i;
    $data[] = $parts;
    $totalAmount += floatval($parts[3]);
}
    }
}

$typeTotals = [];
foreach($data as $d){
    $nature = $d[2];
    if(!isset($typeTotals[$nature])) $typeTotals[$nature] = 0;
    $typeTotals[$nature] += floatval($d[3]);
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لائحة مداخيل الميزانية</title>
<style>
body{font-family:Arial,sans-serif;background:#f4f6fb;margin:0;padding:0;}
table{width:95%;margin:auto;border-collapse:collapse;font-size:12px;}
th,td{border:1px solid #000;padding:6px;}
th{background:#667eea;color:#fff;}
th:nth-child(1), td:nth-child(1){
    width:17%;}
    th:nth-child(3), td:nth-child(3){
    width:17%;
}
.total{background:#dff0d8;font-weight:bold;}
.actions{text-align:center;margin:10px;}
button,a{padding:6px 12px;border:none;border-radius:4px;text-decoration:none;font-size:13px;}
.print{background:#3498db;color:#fff;}
.back{background:#e74c3c;color:#fff;}

/* Logo الصفحة العادية */
.page-logo{
    position:absolute;
    top:10px;
    right:20px;
    width:60px;
    height:60px;
    border-radius:50%;
    padding:5px;
    background-color:#fff;
    box-shadow:0 0 8px rgba(0,0,0,0.2);
    opacity:0.95;
}

/* Header/Footer */
.print-header{display:none;font-weight:bold;margin-bottom:10px;font-size:14px;text-align:center;}
.print-title{display:none;text-align:center;font-weight:bold;margin-bottom:10px;font-size:18px;}
.print-footer{display:none;font-weight:bold;margin-top:20px;text-align:center;font-size:12px;}

/* Print styles */
@media print{
    h2,.filter-box,.actions,.page-logo{display:none !important;}
    body{background:#fff;}
    .print-header{display:block;margin-bottom:10px;}
    .print-logo{
        display:block;
        position:absolute;
        top:10px;
        right:20px;
        width:80px;
        border-radius:50%;
        padding:5px;
        background:#fff;
        box-shadow:0 0 8px rgba(0,0,0,0.2);
        opacity:0.95;
    }
    .print-title{display:block;text-align:center;margin-bottom:15px;font-size:20px;font-weight:bold;}
    table{width:100%;font-size:12px;}
    th,td{border:1px solid #000;}
    .print-footer{display:block;text-align:center;margin-top:15px;}
    th:nth-child(1), td:nth-child(1){
    width:17%;}
    th:nth-child(3), td:nth-child(3){
    width:17%;

}
}
</style>
<script>function printTable(){ window.print(); }</script>
</head>
<body>

<!-- Logo الصفحة العادية -->
<img src="lion.png" class="page-logo" alt="Logo">

<h2 style="text-align:center;">لائحة مداخيل الميزانية</h2>

<div class="filter-box" style="text-align:center;margin-bottom:10px;">
<form method="get">
    من: <input type="month" name="start" value="<?= htmlspecialchars($startMonth) ?>">
    إلى: <input type="month" name="end" value="<?= htmlspecialchars($endMonth) ?>">
    <button type="submit">🔍 عرض</button>
    <a href="madakhil_jama3a.php" class="back">↩️ رجوع</a>
    <a href="view_budget_history.php" class="print" style="margin-left:10px;">📜 لائحة مداخيل الميزانية</a>
</form>
</div>

<!-- Print Header & Title -->
<div class="print-header">
    <div class="print-logo">
        <img src="lion.png" alt="Logo">
    </div>
    <div style="text-align:center;">
        المملكة المغربية<br>
        وزارة الداخلية<br>
        إقليم أزيلال<br>
        دائرة لبزو<br>
        قيادة أيت عتاب<br>
        جماعة تاونزة
    </div>
    <div class="print-title">
     لائحة مداخيل الميزانية<br>
        من <?= $startMonth ?: '—' ?> إلى <?= $endMonth ?: '—' ?>
    </div>
</div>

<table>
<tr>
    
    <th>المبلغ</th>
    <th style="text-align:center;">طبيعة المداخيل</th>
    <th style="text-align:center;">رمز الميزانية</th>
</tr>

<?php if(empty($data)): ?>
<tr><td colspan="4"style="text-align:center">لا توجد معطيات</td></tr>
<?php else: 
$shown = [];
foreach($data as $d):
    $key = $d[2];
    if(isset($shown[$key])) continue;
    $shown[$key] = true;
?>
<tr>
    
    <td style="text-align:center;"><?= number_format($typeTotals[$key],2, ',' , '.') ?></td>
    <td style="text-align:center;"><?= htmlspecialchars($d[2]) ?></td>
    <td style="text-align:center;"><?= htmlspecialchars($d[1]) ?></td>
</tr>
<?php endforeach; ?>

<tr class="total">
    <td style="text-align:center;">المجموع</td>
    <td style="text-align:center;"><?= number_format($totalAmount,2, ',' , '.') ?></td>
    <td colspan="2" style="text-align:center;">—</td>
</tr>
<?php endif; ?>
</table>

<div class="print-footer">حرر بتاونزة<br>الإمضاء</div>

<script>
document.addEventListener('keydown', function(e){
    if((e.ctrlKey && e.key==='c')||(e.ctrlKey && e.key==='s')||(e.ctrlKey && e.key==='u')) e.preventDefault();
});
document.addEventListener('contextmenu', function(e){ e.preventDefault(); });
</script>
</body>
</html>