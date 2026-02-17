<?php
session_start();
if(!isset($_SESSION['ok'])) exit;

$file = "ta9dirat.txt";
$lineIndex = intval($_GET['line'] ?? -1);

if(!file_exists($file)) exit("ملف غير موجود");

$lines = file($file, FILE_IGNORE_NEW_LINES);
if($lineIndex < 0 || !isset($lines[$lineIndex])) exit("السطر غير موجود");

$parts = explode("|", $lines[$lineIndex]);

if($_POST){
    $newLine = $_POST['monthyear']."|".$_POST['code']."|".$_POST['nature']."|".$_POST['amount'];
    $lines[$lineIndex] = $newLine;
    file_put_contents($file, implode(PHP_EOL, $lines).PHP_EOL);
    header("Location: ta9rir-ta9dirat.php");
    exit;
}
?>

<h2>تعديل سطر تقديرات الميزانية</h2>

<form method="post">
    السنة والشهر: <input name="monthyear" value="<?= htmlspecialchars($parts[0]) ?>"><br><br>
    الرمز: <input name="code" value="<?= htmlspecialchars($parts[1]) ?>"><br><br>
    طبيعة التقديرات: <input name="nature" value="<?= htmlspecialchars($parts[2]) ?>"><br><br>
    المبلغ: <input name="amount" value="<?= htmlspecialchars($parts[3]) ?>"><br><br>
    <button type="submit">حفظ التعديل</button>
</form>