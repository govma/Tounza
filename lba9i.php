<?php
session_start();

// نفس إعدادات session وال headers كما قبل ...

$dataDir = __DIR__ . "/../data";
$budgetFile = $dataDir . "/data_budget.txt";
$ta9dirFile = $dataDir . "/ta9dirat.txt";

$startMonth = $_GET['start'] ?? date('Y-m');
$start = strtotime($startMonth . "-01"); // بداية الشهر المختار

/* ===== الباقي لجميع السنوات السابقة مع كل سنة ===== */
$remainAll = [];
$natureAll = [];

if(file_exists($ta9dirFile)){
    foreach(file($ta9dirFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l){
        [$date,$code,$nature,$amount] = explode("|",$l);
        $date = str_replace('/', '-', $date);
        $year = intval(date('Y', strtotime($date)));

        if(!isset($remainAll[$code])) $remainAll[$code] = [];
        $remainAll[$code][$year] = ($remainAll[$code][$year] ?? 0) + $amount;
        $natureAll[$code] = $nature;
    }
}

if(file_exists($budgetFile)){
    foreach(file($budgetFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l){
        [$date,$code,$nature,$amount] = explode("|",$l);
        $date = str_replace('/', '-', $date);
        $year = intval(date('Y', strtotime($date)));

        if(!isset($remainAll[$code])) $remainAll[$code] = [];
        $remainAll[$code][$year] = ($remainAll[$code][$year] ?? 0) - $amount;
        if(!isset($natureAll[$code])) $natureAll[$code] = $nature;
    }
}

/* ===== دمج الرموز ===== */
$codes = array_keys($remainAll);
sort($codes);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لائحة الباقي استخلاصه</title>
<style>
table{width:95%;margin:auto;border-collapse:collapse;font-size:13px}
th,td{border:1px solid #000;padding:6px;text-align:right}
th{text-align:center;background:#667eea;color:#fff}
td.center{text-align:center}
.total{background:#dff0d8;font-weight:bold}
.subtable td{border:none;padding:2px;font-size:12px}
</style>
</head>
<body>

<h2 style="text-align:center">لائحة الباقي استخلاصه لجميع السنوات</h2>

<table>
<tr>
<th>رمز</th>
<th>طبيعة المداخيل</th>
<th>الباقي الاجمالي</th>
<th>تفاصيل السنوات</th>
</tr>

<?php
foreach($codes as $code):
    $totalRemain = array_sum($remainAll[$code]);
?>
<tr>
<td class="center"><?= $code ?></td>
<td><?= htmlspecialchars($natureAll[$code] ?? '') ?></td>
<td><?= number_format($totalRemain,2) ?></td>
<td>
    <table class="subtable">
    <?php foreach($remainAll[$code] as $year => $amount): ?>
        <tr>
            <td class="center"><?= $year ?></td>
            <td><?= number_format($amount,2) ?></td>
        </tr>
    <?php endforeach; ?>
    </table>
</td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>