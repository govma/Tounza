<?php
// النسخة الصحيحة مع معاملات اختيارية
function logActivity($user, $action, $nature = "", $amount = ""){
    $dataDir = __DIR__ . "/../data"; 
    if(!is_dir($dataDir)) mkdir($dataDir, 0777, true);
    
    $file = $dataDir . "/historique.txt";
    $line = date("Y-m-d H:i:s") . "|" . $user . "|" . $action . "|" . $nature . "|" . $amount . "\n";
    
    file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}