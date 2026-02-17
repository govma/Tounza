<?php
function logActivity($user, $action, $nature, $amount){
    $file = "activity_log.txt";
    $line = date("Y-m-d H:i:s")
          . "|" . $user
          . "|" . $action
          . "|" . $nature
          . "|" . $amount;

    file_put_contents($file, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
}
