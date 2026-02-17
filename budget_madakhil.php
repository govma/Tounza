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

$budgetData = [
    "10.10.10.11" => "Redevance pour la légalisation de signature et la certification de conformité – رسم تصديق الإمضاء والإشهاد بالتطابق",
    "10.10.30.31" => "Droits de l’état civil – رسوم الحالة المدنية",
    "10.20.30.33" => "Frais des enquêtes de commodité et d’incommodité – صوائر أبحاث المنافع والمضار",
    "10.30.20.24" => "Produit de la vente des animaux et objets saisis non retirés dans les délais légaux – منتوج بيع الحيوانات والأشياء المحجوزة والتي لم تسحب داخل الاجال المحددة",
    "10.40.10.12" => "Pourcentage perçu sur les ventes aux enchères publiques – النسبة المئوية المقبوضة من البيوعات العمومية",
    "10.40.30.32" => "Redevance de mise en fourrière – رسم المحجز",
    "10.50.10.10" => "Quote-part du produit de la taxe sur la valeur ajoutée (TVA) – حصة من منتوج الضريبة على القيمة المضافة",
    "20.10.30.31" => "Remboursement des frais de transport par ambulance – استرجاع صوائر النقل بواسطة سيارة الاسعاف",
    "20.10.30.34" => "Raccordement au réseau d’eau potable – الاتصال بشبكة الماء الصالح للشرب",
    "30.10.10.15" => "Taxe sur les opérations de construction – الرسم على عمليات البناء",
    "30.10.20.23" => "Produit de la location des bâtiments à usage d’habitation – منتوج كراء بنايات للسكنى",
    "30.20.20.35" => "Produit du service de transport des défunts – منتوج مصلحة نقل الاموات",
    "40.10.10.11" => "Taxe sur les établissements de vente de boissons – الضريبة على محلات بيع المشروبات",
    "40.10.10.15" => "Redevance sur l’extraction des matériaux de carrières – الرسم المفروض على استخراج مواد المقالع",
    "40.10.10.16" => "Taxe professionnelle – ضريبة التجارة",
    "40.10.10.18" => "Taxe d’abattage – ضريبة الذبح",
    "40.10.10.19" => "Droits relatifs aux sacrifices – رسوم الاضاحي",
    "40.10.20.24" => "Droits perçus dans d’autres places de vente publique – واجبات مقبوضة بساحات اخرى للبيع العمومي",
    "40.10.20.25" => "Taxe professionnelle locale – الرسم المهني",
    "40.10.20.26" => "Produit de la location des locaux commerciaux ou à usage professionnel – منتوج كراء محلات تجارية او مخصصة لمزاولة نشاط مهني",
    "40.10.20.27" => "Produit de la location des marchés communaux – منتوج إيجار الأسواق الجماعية",
    "40.10.30.30" => "Produit du domaine forestier relevant de la commune – منتوج الملك الغابوي التابع للجماعة",
    "40.10.30.31" => "Produit de la location d’autres biens immobiliers et loyers divers – منتوج كراء عقارات أخرى ومختلف الاكرية",
    "40.10.40.43" => "Produit de l’exploitation du service de l’eau – منتوج استغلال مصلحة المياه",
    "40.20.10.11" => "Redevance sur l’exploitation des licences de taxis et des autobus de transport public de voyageurs – الرسم المفروض على استغلال رخص سيارات الاجرة وحافلات النقل العمومي للمسافرين",
    "40.20.10.16" => "Taxe sur le transport public de voyageurs – الرسم على النقل العمومي للمسافرين",
    "40.20.30.33" => "Droits de stationnement des véhicules affectés au transport public de voyageurs – واجبات الوقوف المترتبة عن السيارات المخصصة للنقل العمومي للمسافرين",
    "50.10.10.10" => "Produit des intérêts des fonds déposés au Trésor – منتوج فائدة الأموال المودعة بالخزينة",
    "50.20.40.40" => "Autres dotations – إمدادات اخرى",
    "50.40.40.40" => "Recettes diverses et exceptionnelles – مداخيل مختلفة وطارئة"
];

$file = "data_budget.txt";
$existingData = [];

// قراءة البيانات الحالية
if(file_exists($file)){
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach($lines as $line){
        $parts = explode("|",$line);
        if(count($parts) >= 4){
    $parts[4] = $parts[4] ?? 0;
    $key = $parts[1].'|'.$parts[0];
    $existingData[$key][] = $parts; // مصفوفة بدل سطر واحد
}
    }
}
?>


<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إدخال مداخيل الميزانية 
</title>
<style>
body {font-family: Arial; background:#f4f6f8; padding:20px;}
h2 {text-align:center; margin-bottom:20px;}
.form-box {max-width:600px; margin:0 auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.1);}
label {display:block; margin-top:15px; font-weight:bold;}
input, select, button {width:100%; padding:10px; margin-top:5px; border-radius:5px; border:1px solid #ccc;}
button {background:#667eea; color:#fff; font-weight:bold; border:none; cursor:pointer; margin-top:20px;}
button:hover {background:#556cd6;}
.back-btn {display:block; text-align:center; margin:15px auto; width:200px; padding:10px; background:#e74c3c; color:#fff; text-decoration:none; border-radius:5px;}
.alert {padding:10px; margin-top:10px; border-radius:5px; display:none;}
.alert.red {background:#f8d7da; color:#721c24;}
.alert.green {background:#d4edda; color:#155724;}
#preview {margin-top:20px; padding:10px; border:1px solid #ccc; border-radius:5px; background:#f9f9f9;}
</style>

</head>
<body>


<h2>إدخال مداخيل الميزانية 

</h2>
<div id="message" class="alert"></div>

<form method="post" action="save_madakhil.php" class="form-box" onsubmit="return handleSubmit(event)">
    <label>رمز الميزانية</label>
    <select name="code" id="code" required>
        <option value="">-- اختر الرمز --</option>
        <?php foreach($budgetData as $code => $nature): ?>
            <option value="<?= $code ?>"><?= $code ?></option>
        <?php endforeach; ?>
    </select>

    <label>طبيعة المداخيل</label>
    <select name="nature" id="nature" required>
        <option value="">-- اختر الطبيعة --</option>
        <?php foreach($budgetData as $nature): ?>
            <option value="<?= $nature ?>"><?= $nature ?></option>
        <?php endforeach; ?>
    </select>

    <label>الشهر / السنة</label>
    <input type="month" name="monthyear" id="monthyear" required>

    <label>المبلغ</label>
    <input type="number" name="amount" id="amount" step="0.01" required>
    <!-- هاد checkbox الجديد -->
    <label>
        <input type="checkbox" name="old_credit" id="old_credit" value="1"> من الباقي القديم
    </label>

    <button type="submit">💾 تسجيل</button>
</form>
<a href="madakhil_jama3a.php" class="back-btn">🔙 الرجوع</a>

<div id="preview">
    <h3>معاينة المدخولات الحالية لهذا الرمز والشهر</h3>
    <ul id="previewList">لا توجد معاينة بعد.</ul>
</div>
<script>
const budgetData = <?php echo json_encode($budgetData, JSON_UNESCAPED_UNICODE); ?>;
const existingData = <?php echo json_encode($existingData, JSON_UNESCAPED_UNICODE); ?>;
const messageDiv = document.getElementById('message');
const previewList = document.getElementById('previewList');

document.getElementById('code').addEventListener('change', updateNatureAndPreview);
document.getElementById('nature').addEventListener('change', updateCodeAndPreview);
document.getElementById('monthyear').addEventListener('change', updatePreview);

function updateNatureAndPreview(){
    const code = this.value;
    document.getElementById('nature').value = budgetData[code] || "";
    updatePreview();
}

function updateCodeAndPreview(){
    const selectedNature = this.value;
    const codeSelect = document.getElementById('code');
    for(const code in budgetData){
        if(budgetData[code] === selectedNature){
            codeSelect.value = code;
            break;
        }
    }
    updatePreview();
}

function updatePreview(){
    const code = document.getElementById('code').value;
    const monthyear = document.getElementById('monthyear').value;

    previewList.innerHTML = '';

    if(!code || !monthyear){
        previewList.innerHTML = '<li>لا توجد معاينة بعد.</li>';
        return;
    }

    let found = false;
    const key = code + '|' + monthyear;

previewList.innerHTML = '';
if(existingData[key]){
    for(const item of existingData[key]){
        const li = document.createElement('li');
        li.textContent = `المبلغ: ${item[3]} DH | الطبيعة: ${item[2]}${item[4]==1 ? ' | من الباقي القديم' : ''}`;
        li.style.color = 'red';
        previewList.appendChild(li);
    }
} else {
    const li = document.createElement('li');
    li.textContent = 'لا توجد مدخولات مسبقة لهذا الرمز والشهر.';
    li.style.color = 'green';
    previewList.appendChild(li);
}

    if(!found){
        const li = document.createElement('li');
        li.textContent = 'لا توجد مدخولات مسبقة لهذا الرمز والشهر.';
        li.style.color = 'green';
        previewList.appendChild(li);
    }
}

function handleSubmit(e){
    e.preventDefault();

    const code = document.getElementById('code').value;
    const nature = document.getElementById('nature').value;
    const monthyear = document.getElementById('monthyear').value;
    const amount = document.getElementById('amount').value;
    const oldCredit = document.getElementById('old_credit').checked;

    if(!code || !nature || !monthyear || !amount){
        showMessage("يرجى ملء جميع الحقول!", "red");
        return false;
    }

    const key = code + "|" + monthyear;

    // الرسالة حسب checkbox
    let confirmMsg = "";
    if(oldCredit){
        confirmMsg = `هل أنت متأكد من تسجيل هذا المدخول كـ "من الباقي القديم"؟\n\nرمز: ${code}\nطبيعة: ${nature}\nالشهر/السنة: ${monthyear}\nالمبلغ: ${amount} `;
    } else {
        confirmMsg = `هل أنت متأكد من تسجيل هذا المدخول؟\n\nرمز: ${code}\nطبيعة: ${nature}\nالشهر/السنة: ${monthyear}\nالمبلغ: ${amount} `;
    }

    // إذا كان المدخول موجود مسبقًا
    if(existingData[key]){
        confirmMsg = `⚠️ هذا المدخول موجود مسبقًا!\n${oldCredit ? 'من الباقي القديم؟' : ''}\nهل تريد تسجيله مرة أخرى؟\n\nرمز: ${code}\nطبيعة: ${nature}\nالشهر/السنة: ${monthyear}\nالمبلغ: ${amount} `;
    }

    if(confirm(confirmMsg)){
        showMessage("✅ سيتم تسجيل المدخول...", "green");
        setTimeout(()=>document.querySelector('.form-box').submit(), 500);
    } else {
        showMessage("تم إلغاء التسجيل.", "red");
    }
    return false;
}

function showMessage(msg, type){
    messageDiv.textContent = msg;
    messageDiv.className = 'alert ' + type;
    messageDiv.style.display = 'block';
    setTimeout(()=>{messageDiv.style.display='none';}, 3000);
}
</script>
<script>
document.addEventListener('keydown', function(e){
    if(
        (e.ctrlKey && e.key === 'c') ||
        (e.ctrlKey && e.key === 's') ||
        (e.ctrlKey && e.key === 'u')
    ){
        e.preventDefault();
    }
});
</script>
<script>
document.addEventListener('contextmenu', function(e){
    e.preventDefault();
});
</script>
</body>
</html>
