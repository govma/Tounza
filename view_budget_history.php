<?php
session_start();
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: no-referrer");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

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
$historyFile = __DIR__."/../data/historique.txt";

$data = [];
$totalAmount = 0;

$startMonth = $_GET['start'] ?? '';
$endMonth   = $_GET['end'] ?? '';
$filterType = $_GET['type'] ?? '';

$incomeTypes = [
 "10.10.10.11"=>"رسم تصديق الإمضاء والإشهاد بالتطابق",
 "10.10.30.31"=>"رسوم الحالة المدنية",
 "10.20.30.33"=>"صوائر أبحاث المنافع والمضار",
 "10.30.20.24"=>"منتوج بيع الحيوانات والأشياء المحجوزة",
 "10.40.10.12"=>"النسبة المئوية المقبوضة من البيوعات العمومية",
 "10.40.30.32"=>"رسم المحجز",
 "10.50.10.10"=>"حصة من منتوج الضريبة على القيمة المضافة",
 "20.10.30.31"=>"استرجاع صوائر النقل بواسطة سيارة الاسعاف",
 "20.10.30.34"=>"الاتصال بشبكة الماء الصالح للشرب",
 "30.10.10.15"=>"الرسم على عمليات البناء",
 "30.10.20.23"=>"منتوج كراء بنايات للسكنى",
 "30.20.20.35"=>"منتوج مصلحة نقل الاموات",
 "40.10.10.11"=>"الضريبة على محلات بيع المشروبات",
 "40.10.10.15"=>"الرسم المفروض على استخراج مواد المقالع",
 "40.10.10.16"=>"ضريبة التجارة",
 "40.10.10.18"=>"ضريبة الذبح",
 "40.10.10.19"=>"رسوم الاضاحي",
 "40.10.20.24"=>"واجبات مقبوضة بساحات اخرى للبيع العمومي",
 "40.10.20.25"=>"الرسم المهني",
 "40.10.20.26"=>"منتوج كراء محلات تجارية",
 "40.10.20.27"=>"منتوج إيجار الأسواق الجماعية",
 "40.10.30.30"=>"منتوج الملك الغابوي",
 "40.10.30.31"=>"منتوج كراء عقارات أخرى",
 "40.10.40.43"=>"منتوج استغلال مصلحة المياه",
 "40.20.10.11"=>"الرسم على استغلال رخص سيارات الاجرة",
 "40.20.10.16"=>"الرسم على النقل العمومي",
 "40.20.30.33"=>"واجبات الوقوف",
 "50.10.10.10"=>"منتوج فائدة الأموال المودعة بالخزينة",
 "50.20.40.40"=>"إمدادات اخرى",
 "50.40.40.40"=>"مداخيل مختلفة وطارئة"
];

/* ===== Delete ===== */
   $deleteKey = $_GET['delete'] ?? '';
if($deleteKey){
    $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach($lines as $i => $line){
        $parts = explode("|", $line);
        $lineKey = $parts[0] . '|' . $parts[1]; // month|code
        if($lineKey === $deleteKey){
            // نسجل فالهيستوريك
            $nature = $parts[2] ?? '';
            $amount = $parts[3] ?? '';
            $oldCredit = $parts[4] ?? 0;
            $user = $_SESSION['user'] ?? 'غير معروف';
            $time = date("Y-m-d H:i:s");
            $action = "حذف مدخول" . ($oldCredit==1 ? " من كريدي قديم" : "");
            file_put_contents($historyFile, "$time|$user|$action|$nature|$amount\n", FILE_APPEND);

            unset($lines[$i]);
            file_put_contents($dataFile, implode(PHP_EOL, $lines).PHP_EOL);
            break;
        }
    }
    header("Location: view_budget_history.php?start=$startMonth&end=$endMonth&type=$filterType");
    exit;
}

if(file_exists($dataFile)){  
    $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);  
    foreach($lines as $i=>$line){  
        $p = explode("|",$line);  
        if(count($p) >= 4){  
            // Convert date to timestamp for comparison
            $monthTimestamp = strtotime($p[0]);
            if($startMonth && $monthTimestamp < strtotime($startMonth . "-01")) continue;
            if($endMonth && $monthTimestamp > strtotime($endMonth . "-01 +1 month -1 day")) continue;
            if($filterType && $p[1] != $filterType) continue;  
            $p[] = $i; // store index for delete
            $data[] = $p;  
            $totalAmount += floatval($p[3]);  
        }  
    }  
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لائحة مداخيل الميزانية</title>
<style>
body{font-family:Arial;background:#f4f6fb;margin:0}
table{width:98%;margin:auto;border-collapse:collapse;font-size:12px}
th,td{border:1px solid #000;padding:6px;text-align:center}
th{background:#667eea;color:#fff}
.total-row{background:#dff0d8;font-weight:bold}
.page-logo{position:absolute;top:10px;right:20px;width:60px;background:#fff;border-radius:50%;padding:5px;box-shadow:0 0 8px rgba(0,0,0,.2)}
th:nth-child(1), td:nth-child(1){
    width:17%;}
    th:nth-child(3), td:nth-child(3){
    width:17%;
}
th:nth-child(4), td:nth-child(1){
    width:8%;}
button,a{padding:6px 12px;border:none;border-radius:4px;text-decoration:none;font-size:13px;}
.print{background:#3498db;color:#fff;}
.back{background:#e74c3c;color:#fff;}
@media print{
    .page-logo,.filter-box,.col-delete,.print-btn{display:none}
    body{background:#fff}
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
<script>function printTable(){window.print()}</script>
</head>
<body>

<img src="lion.png" class="page-logo">

<h2 style="text-align:center">لائحة مداخيل الميزانية</h2>

<div class="filter-box" style="text-align:center;margin-bottom:10px">
<form>
من <input type="month" name="start" value="<?= $startMonth ?>">
إلى <input type="month" name="end" value="<?= $endMonth ?>">
<select name="type">
<option value="">— اختر النوع —</option>
<?php foreach($incomeTypes as $k=>$v): ?>
<option value="<?= $k ?>" <?= $filterType==$k?'selected':'' ?>><?= $k ?> - <?= $v ?></option>
<?php endforeach ?>
</select>
    <button type="submit">🔍 عرض</button>
    <a href="view_budget.php" class="back">↩️ رجوع</a>
<button type="button" onclick="printTable()" class="print-btn">🖨️ طباعة</button>
</form>
</div>

<table>
<tr>
<th>المبلغ</th>
<th>طبيعة المداخيل</th>
<th>رمز الميزانية</th>
<th class="col-delete">حذف</th>
</tr>

<?php if(empty($data)): ?>
<tr><td colspan="4">لا توجد معطيات</td></tr>
<?php else: foreach($data as $d): ?>
<tr>
<td><?= number_format($d[3],2, ',' , '.') ?></td>
<td><?= htmlspecialchars($d[2]) ?></td>
<td><?= htmlspecialchars($d[1]) ?></td>
<td class="col-delete">
<a href="?delete=<?= $d[0].'|'.$d[1] ?>" onclick="return confirm('هل تريد مسح هذا المدخول؟')">🗑️</a>
</td>
</tr>
<?php endforeach; ?>

<tr class="total-row">
<td><?= number_format($totalAmount,2, ',' , '.') ?></td>
<td colspan="3">المجموع</td>
</tr>
<?php endif; ?>
</table>

</body>
</html>