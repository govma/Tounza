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
        
$dataDir = __DIR__ . "/../data";        
$budgetFile = $dataDir . "/data_budget.txt";        
$ta9dirFile = $dataDir . "/ta9dirat.txt";        
        
$startMonth = $_GET['start'] ?? date('Y-m');        
$endMonth   = $_GET['end'] ?? date('Y-m');        
        
$start = strtotime($startMonth . "-01");        
$end   = strtotime($endMonth . "-01 +1 month -1 day"); // نهاية الشهر المختار        
      
$startYear = date("Y", $start);      
$endYear = date("Y", $end);      
      
if($startYear == $endYear && date("m", $start) == 1 && date("m", $end) == 12){      
    $actualYear = $startYear; // نفس العام كامل      
} else {      
    $actualYear = "من $startYear إلى $endYear"; // نطاق سنوات مختلف      
}      
        
/* ===== المداخيل الحالية ===== */        
$actuals = [];        
$totalActual = 0;        
if(file_exists($budgetFile)){        
    foreach(file($budgetFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l){        
        [$date,$code,$nature,$amount] = explode("|",$l);        
        
        // normalize date (replace / b -)         
        $date = str_replace('/', '-', $date);      
            if (strlen($date) === 7) { // YYYY-MM    
    $date .= "-01";    
}      
        $currentDate = strtotime($date);        
    
        if($currentDate < $start || $currentDate > $end) continue;        
        
        $actuals[$code]['nature'] = $nature;        
        $actuals[$code]['amount'] = ($actuals[$code]['amount'] ?? 0) + $amount;        
        $totalActual += $amount;        
    }        
}        
        
/* ===== التقديرات ===== */        
$estimates = [];        
$totalEstimate = 0;        
if(file_exists($ta9dirFile)){        
    foreach(file($ta9dirFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l){     
  
$parts = explode("|", $l);  
$date   = $parts[0] ?? '';  
$code   = $parts[1] ?? '';  
$nature = $parts[2] ?? '';  
$amount = isset($parts[3]) ? floatval($parts[3]) : 0;  
$oldCredit = isset($parts[4]) ? intval($parts[4]) : 0;        
        $date = str_replace('/', '-', $date);        
        $currentDate = strtotime($date);        
        
        if($currentDate < $start || $currentDate > $end) continue;        
        
        $estimates[$code]['nature'] = $nature;        
        $estimates[$code]['amount'] = ($estimates[$code]['amount'] ?? 0) + $amount;        
        $totalEstimate += $amount;        
    }        
}        
        
$remainAll = [];      
$remainDetails = [];      
      
// جمع تقديرات السنوات السابقة      
if(file_exists($ta9dirFile)){      
    foreach(file($ta9dirFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l){      
$parts = explode("|", $l);  
$date   = $parts[0] ?? '';  
$code   = $parts[1] ?? '';  
$nature = $parts[2] ?? '';  
$amount = isset($parts[3]) ? floatval($parts[3]) : 0;  
$oldCredit = isset($parts[4]) ? intval($parts[4]) : 0;        $date = str_replace('/', '-', $date);      
        $currentDate = strtotime($date);      
        $year = date("Y", $currentDate);      
      
        if($currentDate < $start){      
            $remainAll[$code] = ($remainAll[$code] ?? 0) + $amount; // الباقي الإجمالي      
            $remainDetails[$code][$year] = ($remainDetails[$code][$year] ?? 0) + $amount; // التفاصيل      
        }      
    }      
}      
  $totalPaidFromRemain = 0;    
  $totalNewSum = 0;    
// خصم المبالغ اللي تم استخلاصها قبل الفترة      
if(file_exists($budgetFile)){      
    foreach(file($budgetFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l){      
        [$date,$code,, $amount] = explode("|",$l);      
        $date = str_replace('/', '-', $date);      
        $currentDate = strtotime($date);      
        $year = date("Y", $currentDate);      
      
        if($currentDate < $start){      
            $remainAll[$code] = ($remainAll[$code] ?? 0) - $amount;      
            $remainDetails[$code][$year] = ($remainDetails[$code][$year] ?? 0) - $amount;      
        }      
    }      
}    
// إعادة حساب paidFromRemain بشكل صحيح    
$paidFromRemain = [];    
if(file_exists($budgetFile)){    
    foreach(file($budgetFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $l){    
        [$date, $code,, $amount, $oldCredit] = explode("|", $l); // نضيف $oldCredit    
        $date = str_replace('/', '-', $date);    
        $currentDate = strtotime($date);    
        $incomeYear = date("Y", $currentDate);    
    
        // فقط المدخولات القديمة المختارة "من الباقي القديم"    
        if(
    intval($oldCredit) === 1 &&
    $incomeYear == $startYear
){
    $paidFromRemain[$code] = ($paidFromRemain[$code] ?? 0) + $amount;
}  
    }    
}    
/* ===== دمج الرموز ===== */        
$codes = array_unique(array_merge(        
    array_keys($actuals),        
    array_keys($estimates),        
    array_keys($remainAll)        
));        
sort($codes);        
?>  <!DOCTYPE html>  <html lang="ar">    <head>      <meta charset="UTF-8">        <title>جدول المداخيل</title>  <h2 style="text-align:center">بطاقة توضيحية حول استخلاص مداخيل جماعة تاونزة </h2>  <style>        
body {      
    font-family: Arial, sans-serif;      
    background: #f4f6fb;      
    margin: 0;      
    text-align: center; /* hna li ghadi ykhlli headings f lwasat */      
}  h2 {    
text-align: center;    
margin: 20px 0;    
}  table {  
width: 99%;  
margin: auto;  
border-collapse: collapse;  
font-size: 12px;  
text-align: right; /* khalli lkatba dyal lkhawat 3la liman */  
}  td {
border: 1px solid #000;
padding: 6px;
text-align: right; /* khalli content dyal kol khana 3la liman */
}

th {
border: 1px solid #000;
padding: 6px;
background: #667eea;
color: black; /* khalli headings mzyanin f tiba3a */
text-align: center;
}
td.total-col{text-align: center; font-weight: bold;}

.green {
color: #2ecc71;
font-weight: bold;
}

.red {
color: #e74c3c;
font-weight: bold;
}

.total {
background: #dff0d8;
font-weight: bold;
}
.actions{text-align:center;margin:10px}
button,a{padding:6px 12px;border:none;border-radius:4px;text-decoration:none;font-size:13px}
.print{background:#3498db;color:#fff}
.back{background:#e74c3c;color:#fff}

/* Header/Footer */
.print-header{display:none;font-weight:bold;font-size:14px;float:right;text-align:right}
.print-title{display:none;text-align:center;font-weight:bold;font-size:16px}
.print-footer{display:none;font-weight:bold;margin-top:20px;float:left}

/* LOGO */
.logo-clean{
position:absolute;
top:25px;
right:20px;
width:85px;
background:#f4f6fb;
padding:6px;
border-radius:50%;
mix-blend-mode:multiply;
opacity:.9;
pointer-events:none;
}
/* ===== TOOLTIP ===== */
.remain-cell{
position:relative;
cursor:pointer;
}

.remain-cell::after{
content: attr(data-tooltip);
position:absolute;
bottom:120%;
right:50%;
transform:translateX(50%);
background:#111;
color:#fff;
padding:8px 10px;
border-radius:6px;
font-size:12px;
white-space:pre-line; /* باش يهبط السطر */
opacity:0;
pointer-events:none;
transition:.3s;
min-width:160px;
z-index:9999;
}

.remain-cell::before{
content:"";
position:absolute;
bottom:110%;
right:50%;
transform:translateX(50%);
border:6px solid transparent;
border-top-color:#111;
opacity:0;
transition:.3s;
}

.remain-cell:hover::after,
.remain-cell:hover::before{
opacity:1;
}

/* PRINT */
@media print {

@page {  
    size: A4 landscape;  
    margin: 10mm;  
}  

body {  
    background: #fff;  
    margin: 0;  
    padding: 0;  
}  

body * {  
    visibility: hidden;  
}  
  
    tbody tr:first-child td {border-top:  1px solid #000 !important;  
}  

#printArea, #printArea * {  
    visibility: visible;  
}  

#printArea {  
    position: absolute;  
    top: 0;  
    left: 0;  
    width: 100%;  
}  

/* ===== HEADER ===== */  
.print-header {  
    display: block;  
    font-size: 12px;  
    line-height: 1.4;  
    margin-bottom: 6px;  
    text-align: right;  
    color: #000;  
}  

.print-title {  
    display: block;  
    font-size: 15px;  
    font-weight: bold;  
    margin-bottom: 8px;  
    text-align: center;  
    color: #000;  
}  

/* ===== TABLE ===== */  
table {  
    width: 100%;  
    border-collapse: collapse;  
    table-layout: auto; /* مهم بزاف */  
    font-size: 11px;  
    margin-top: 5px;  
}  

th, td {  
    border: 1px solid #000;  
    padding: 4px 6px;  
    font-size: 11px;  
    line-height: 1.25;  
    color: #000 !important;  
    background: #fff !important;  
    text-align: center;  
}  

td {  
    text-align: right;  
}  

th {  
    font-weight: bold;  
}

tr{
page-break-inside: avoid;
}
/* ===== المبالغ المستخلصة (يبانو مزيان) ===== */

/* أعمدة النِّسب */  
th:nth-child(1),  
th:nth-child(3),  
th:nth-child(5),  
td:nth-child(1),  
td:nth-child(3),  
td:nth-child(5) {  
    width: 58px;  
    text-align: center;  
}  

/* أعمدة المبالغ */  
th:nth-child(2),  
th:nth-child(4),  
th:nth-child(6),  
td:nth-child(2),  
td:nth-child(4),  
td:nth-child(6) {  
    width: 70px;  
    text-align: center;  
}  

/* ===== باقي الأعمدة ===== */  

/* المجموع */  
th:nth-child(7),  
td:nth-child(7) {  
    width: 95px;  
}  

/* الباقي استخلاصه */  
th:nth-child(8),  
td:nth-child(8) {  
    width: 91px;  
}  

/* تقديرات الميزانية */  
th:nth-child(9),  
td:nth-child(9) {  
    width: 90px;  
    text-align: center;  
}  

/* طبيعة المداخيل */  
th:nth-child(10),  
td:nth-child(10) {  
    width: 520px;  
    text-align: right;  
    white-space: normal; /* غير هنا */  
}  

/* الرمز */  
th:nth-child(11),  
td:nth-child(11) {  
    width: 70px;  
    text-align: center;  
}  

/* النِّسب كلها كحل */  
.green, .red {  
    color: #000 !important;  
    font-weight: normal;  
}  

/* ===== FOOTER ===== */  
.print-footer {  
    display: block;  
    margin-top: 10px;  
    font-size: 12px;  
    color: #000;  
    text-align: left;  
}  

/* نخبي الأزرار */  
.actions, form, .logo-clean {  
    display: none !important;  
}

}

</style>  <script>
function copyTableToExcel(){
const range=document.createRange();
range.selectNode(document.querySelector("table"));
const sel=window.getSelection();
sel.removeAllRanges();
sel.addRange(range);
document.execCommand("copy");
sel.removeAllRanges();
alert("تم نسخ الجدول");
}
</script>  </head>  <body>  <img src="lion.png" class="logo-clean">

<form method="get" style="text-align:center;margin:10px">        
    <input type="month" name="end" value="<?= htmlspecialchars($endMonth) ?>">        
        من <input type="month" name="start" value="<?= htmlspecialchars($startMonth) ?>"> الى   <button type="submit">عرض</button>  </form>  <div class="actions">        
    <button class="print" onclick="window.print()">🖨️ طباعة</button>        
    <a href="madakhil_jama3a.php" class="back">⬅ الرجوع</a>        
    <button onclick="copyTableToExcel()">📋 نسخ إلى Excel</button>        
</div>  <div id="printArea">  <div class="print-header">        
المملكة المغربية<br>        
وزارة الداخلية<br>        
إقليم أزيلال<br>        
جماعة تاونزة        
</div>  <div class="print-title">        
بطاقة توضيحية حول استخلاص مداخيل جماعة تاونزة <?= $actualYear ?>        
</div>       
<br>      
<?php    
$totalRemain = 0;    
$totalRowSum = 0;    
$totalActual = 0;    
$totalNewSum = 0;    
$totalPaidFromRemain = 0;    
?>  <table border="1" cellspacing="0" cellpadding="5">  <tr>    
    <th colspan="6">المبالغ المستخلصة</th>    
    <th rowspan="2">المجموع</th>    
    <th rowspan="2">الباقي استخلاصه</th>    
    <th rowspan="2">تقديرات الميزانية</th>    
    <th rowspan="2">نوع المداخيل </th>    
    <th rowspan="2">فصول الميزانية</th>    
</tr>  <tr>    
    <th>% النسبة</th>    
    <th>المجموع</th>    
    <th>% النسبة</th>    
    <th>من الباقي استخلاصه</th>    
    <th>% النسبة</th>    
    <th>من تقديرات الميزانية</th>    
</tr>  <?php    
$totalRemain = $totalRowSum = $totalActual = $totalNewSum = $totalPaidFromRemain = 0;    foreach($codes as $code):

$actual    = $actuals[$code]['amount'] ?? 0;    
$estimate  = $estimates[$code]['amount'] ?? 0;    

// تعريف المتغيرات qbl ما نحسب النسبة    
$remainOld = max(0, $remainAll[$code] ?? 0);    
$paidOld   = $paidFromRemain[$code] ?? 0;    

// دابا نحسب النسبة    
$percentRemain = (($remainOld + $paidOld) > 0)    
    ? ($paidOld / ($remainOld + $paidOld) * 100)    
    : 0;    
$clsRemain = $percentRemain >= 50 ? 'green' : 'red';    

$rowSum =  $estimate + $remainOld;    
$newSum = $actual + $paidOld;    

$totalRemain += $remainOld;    
$totalRowSum += $rowSum;    
$totalActual += $actual;    
$totalNewSum += $newSum;    
$totalPaidFromRemain += $paidOld;    

$percentOld = ($rowSum > 0) ? ($actual / $rowSum * 100) : 0;    
$percentNew = ($newSum > 0) ? ($actual / $newSum * 100) : 0;    

$clsOld = $percentOld >= 50 ? 'green' : 'red';    
$clsNew = $percentNew >= 50 ? 'green' : 'red';    

// tooltip الباقي القديم    
$tooltip = '';    
if (!empty($remainDetails[$code])) {    
    krsort($remainDetails[$code]);    
    foreach ($remainDetails[$code] as $year => $value) {    
        if ($value > 0) {    
            $tooltip .= "سنة $year : ".number_format($value,2,',','.')."\n";    
        }    
    }    
}

?>  <tr>

<td class="center <?= $clsOld ?>">    
    <?= ($percentOld > 0) ? number_format($percentOld,2).'%' : '-' ?>    
</td>    <td><?= number_format($newSum,2,',','.') ?></td>    
<td class="center <?= $clsRemain ?>">    
    <?= ($percentRemain > 0) ? number_format($percentRemain,2).'%' : '-' ?>    
</td>    
    <td><?= number_format($paidOld,2,',','.') ?></td>  <td class="center <?= $clsOld ?>">    
    <?= ($percentOld > 0) ? number_format($percentOld,2).'%' : '-' ?>    
</td>    <td><?= number_format($actual,2,',','.') ?></td>    
    <td><?= number_format($rowSum,2,',','.') ?></td>  <td class="remain-cell" data-tooltip="<?= htmlspecialchars($tooltip, ENT_QUOTES) ?>">    
    <?= number_format($remainOld,2,',','.') ?>    
</td>    <td><?= number_format($estimate,2,',','.') ?></td>    
<td class="center"><?= htmlspecialchars($actuals[$code]['nature'] ?? $estimates[$code]['nature'] ?? '') ?></td>    
<td class="center"><?= $code ?></td>  </tr>    
<?php endforeach;     
// نسبة المحصل على المجموع (percentOld)    
$totalPercentOld = ($totalRowSum > 0) ? ($totalActual / $totalRowSum * 100) : 0;  // نسبة من الباقي المستخلص (percentRemain)  
$totalPercentRemain = ($totalRemain + $totalPaidFromRemain > 0) ? ($totalPaidFromRemain / ($totalRemain + $totalPaidFromRemain) * 100) : 0;  
$totalPercentNew = ($totalNewSum > 0) ? ($totalActual / $totalNewSum * 100) : 0;  
?>  <tr class="total">    
    <!-- totalOld % -->    
    <td class="center">    
        <?= ($totalPercentOld > 0) ? number_format($totalPercentOld,2).'%' : '-' ?>    
    </td>  <!-- totalNewSum -->    
<td><?= number_format($totalNewSum,2,',','.') ?></td>    <!-- totalRemain % -->    <td class="center">    
    <?= ($totalPercentRemain > 0) ? number_format($totalPercentRemain,2).'%' : '-' ?>    
</td>    <!-- totalPaidFromRemain -->    <td><?= number_format($totalPaidFromRemain,2,',','.') ?></td>    <!-- totalPercentNew -->    <td class="center">    
    <?= ($totalPercentNew > 0) ? number_format($totalPercentNew,2).'%' : '-' ?>    
</td>    <td><?= number_format($totalActual,2,',','.') ?></td>    
<td><?= number_format($totalRowSum,2,',','.') ?></td>    
<td><?= number_format($totalRemain,2,',','.') ?></td>    
<td><?= number_format($totalEstimate,2,',','.') ?></td>    
<td colspan="2" class="center">المجموع الاجمالي </td>  </tr>    
</table>    <div class="print-footer">        
_____حرر بتاونزة <br>        
الإمضاء        
</div>  </div>        
<script>        
// Disable inspect & right click        
document.addEventListener('keydown', e => { if((e.ctrlKey && ['c','s','u'].includes(e.key))) e.preventDefault(); });        
document.addEventListener('contextmenu', e => e.preventDefault());  const today = new Date("");      
const year = today.getFullYear();      
const key = "luxNY_" + year;  if(    
today.getDate() === 1 &&    
today.getMonth() === 0 &&    
!localStorage.getItem(key)    
){    
const box = document.getElementById("luxNY");    
const sound = document.getElementById("nySound");    
box.style.display="block";    
sound.volume = 0.4;    
sound.play().catch(()=>{});  // confetti  
for(let i=0;i<80;i++){  
let c=document.createElement("div");  
c.className="gold";  
c.style.left=Math.random()*100+"vw";  
c.style.animationDelay=Math.random()*1+"s";  
document.body.appendChild(c);  
setTimeout(()=>c.remove(),5000);  
}  setTimeout(()=>{
box.style.animation="luxOut .6s forwards";
setTimeout(()=>box.remove(),600);
},5000);

localStorage.setItem(key,"done");

}
</script>

</body>        
</html>