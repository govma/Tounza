<?php
session_start();
if(!isset($_SESSION['ok'])){
    header("Location:index.php");
    exit;
}

// مصادر مسموح بها
$allowed = ['taxi','lakra','souk','labo'];

// قراءة الاختيارات من GET
$source = $_GET['source'] ?? "";
$month  = $_GET['month'] ?? "";
$year   = $_GET['year'] ?? "";

// جمع البيانات حسب الاختيارات
$data = [];

$sources_to_read = $source ? [$source] : $allowed;

foreach($sources_to_read as $src){
    $file = "data/".$src.".txt";
    if(file_exists($file)){
        $lines = file($file);
        foreach($lines as $l){
            list($date,$montant,$note)=explode("|",$l);
            
            if($month && $year){
                if(date("m",strtotime($date))==$month && date("Y",strtotime($date))==$year){
                    $data[] = [$date,$src,$montant,$note];
                }
            } elseif($month){
                if(date("m",strtotime($date))==$month){
                    $data[] = [$date,$src,$montant,$note];
                }
            } elseif($year){
                if(date("Y",strtotime($date))==$year){
                    $data[] = [$date,$src,$montant,$note];
                }
            } else {
                $data[] = [$date,$src,$montant,$note];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>تقرير مفصل</title>
<style>
body{font-family:Arial;background:#f4f6fb;padding:20px;}
h2{text-align:center;margin-bottom:20px;}
form{margin-bottom:20px;text-align:center;}
select,input{padding:8px;margin:5px;}
button{padding:8px 15px;background:#667eea;color:#fff;border:none;border-radius:5px;cursor:pointer;}
button:hover{background:#5555ff;}
.table-box table{
width:100%;
border-collapse:collapse;
}
.table-box th, .table-box td{
border:1px solid #ccc;
padding:10px;
text-align:center;
}
.table-box th{background:#eee;}
</style>
<style>
a:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(0,0,0,0.25);
}
</style>

</head>
<body>

<h2>📊 تقرير مفصل <?= $source ? strtoupper($source) : "جميع المصادر" ?></h2>

<!-- نموذج اختيار المصدر والشهر/السنة -->
<form method="get">
<select name="source">
<option value="">Tous</option>
<?php foreach($allowed as $a): ?>
<option value="<?= $a ?>" <?= $source==$a?'selected':'' ?>><?= strtoupper($a) ?></option>
<?php endforeach; ?>
</select>

<input type="month" name="monthyear" 
value="<?= $year && $month? $year.'-'.str_pad($month,2,'0',STR_PAD_LEFT) : '' ?>" onchange="updateMonthYear(this)">
<button type="submit">عرض التقرير</button>
</form>
<div style="text-align:center; margin-bottom:20px;">
<a href="madakhil_jama3a.php" 
   style="display:inline-block;
          padding:10px 20px;
          background:#2ecc71;
          color:#fff;
          text-decoration:none;
          border-radius:8px;
          box-shadow:0 5px 15px rgba(0,0,0,0.2);
          transition:0.3s;">
⬅ العودة للمداخيل
</a>
</div>

<div style="text-align:center; margin-bottom:20px;">
    
<!-- زر الطباعة -->
<button onclick="printTable()" 
        style="display:inline-block;
               padding:10px 20px;
               background:#667eea;
               color:#fff;
               border:none;
               border-radius:8px;
               box-shadow:0 5px 15px rgba(0,0,0,0.2);
               margin-left:10px;
               cursor:pointer;
               transition:0.3s;">
🖨️ طباعة التقرير
</button>
</div>


<div class="table-box">
<table>
<tr>
<th>التاريخ</th>
<th>المصدر</th>
<th>المبلغ</th>
<th>ملاحظة</th>
</tr>
<?php foreach($data as $d): ?>
<tr>
<td><?= $d[0] ?></td>
<td><?= strtoupper($d[1]) ?></td>
<td><?= $d[2] ?> DH</td>
<td><?= $d[3] ?></td>
</tr>
<?php endforeach; ?>
</table>
</div>

<script>
function updateMonthYear(input){
    const val = input.value; // YYYY-MM
    if(val){
        const [y,m] = val.split("-");
        const url = new URL(window.location);
        url.searchParams.set("year",y);
        url.searchParams.set("month",m);
        window.location = url;
    }
}
</script>

<script>
function printTable(){
    // اختيار محتوى Table فقط
    var tableContent = document.querySelector(".table-box").innerHTML;

    // عنوان التقرير
    var title = "تقرير مفصل: <?= $source ? strtoupper($source) : 'جميع المصادر' ?>";

    // نافذة جديدة للطباعة
    var myWindow = window.open('', '', 'width=900,height=700');
    myWindow.document.write('<html><head><title>'+title+'</title>');
    myWindow.document.write('<style>body{font-family:Arial;padding:20px;} table{width:100%;border-collapse:collapse;} th,td{border:1px solid #ccc;padding:10px;text-align:center;} th{background:#eee;}</style>');
    myWindow.document.write('</head><body>');
    myWindow.document.write('<h2 style="text-align:center;margin-bottom:20px;">'+title+'</h2>');
    myWindow.document.write(tableContent);
    myWindow.document.write('</body></html>');
    myWindow.document.close();
    myWindow.focus();
    myWindow.print();
    myWindow.close();
}
</script>


</body>
</html>
