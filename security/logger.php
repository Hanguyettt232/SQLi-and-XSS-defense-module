<?php
function writeLog($attackType, $payload)
{
    $logFile = __DIR__ . "/../logs/waf.log";

    $logDir = dirname($logFile);
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }

    $time   = date("Y-m-d H:i:s");
    $ip     = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $method = $_SERVER['REQUEST_METHOD'] ?? 'Unknown';
    $url    = $_SERVER['REQUEST_URI'] ?? 'Unknown';

    $logEntry =
        "[" . $time . "]" .
        " | IP: " . $ip .
        " | METHOD: " . $method .
        " | URL: " . $url .
        " | ATTACK: " . $attackType .
        " | PAYLOAD: " . $payload .
        PHP_EOL;

    file_put_contents(
        $logFile,
        $logEntry,
        FILE_APPEND
    );
}
?>