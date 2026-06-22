<?php

require_once __DIR__ . '/logger.php';
 
function detectSQLi($input) {
    $patterns = [
        '/UNION/i',
        '/SELECT/i',
        '/INSERT/i',
        '/DELETE/i',
        '/UPDATE/i',
        '/DROP/i',
        '/--/',
        '/#/',
        '/\b(AND|OR)\b/i',
        '/\b(AND|OR)\b\s*\(.+\)/i',
        '/\/\*/',
        '/[\x00-\x1F\x7F]/'
    ];
 
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $input)) {
            return true;
        }
    }
    return false;
}

function detectXSS($input)
{
    // Đệ quy decode để chống kỹ thuật Double URL Encode bypass qua Regex
    $input_decoded = urldecode($input);
    while (preg_match('/%[0-9a-fA-F]{2}/', $input_decoded)) {
        $input_decoded = urldecode($input_decoded);
    }
    $input_decoded = html_entity_decode($input_decoded, ENT_QUOTES, 'UTF-8');

    $patterns = [
        '/\bon[a-zA-Z]+\s*=\s*/i',
        '/<(script|iframe|svg|img|body|object|embed|audio|video|meta|link|style)\b/i',
        '/(javascript|javascript\s*:|vbscript\s*:|data\s*:\s*text\/html)/i',
        '/(alert|confirm|prompt|eval|setTimeout|setInterval|Function)\b/i',
        '/(document\.cookie|window\.location|document\.write|innerHTML)/i'
    ];

    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $input_decoded)) {
            return true;
        }
    }
    return false;
}

// Hàm scanArray cải tiến: Trả về một mảng chứa cả loại Attack và nội dung Payload
function scanArray(array $data, string $source = ''): ?array {
    foreach ($data as $key => $value) {
        // Kiểm tra Key của mảng
        if (is_string($key)) {
            if (detectSQLi($key)) {
                return ['type' => 'SQL Injection', 'payload' => "[{$source} key] " . $key];
            }
            if (detectXSS($key)) {
                return ['type' => 'Cross-Site Scripting (XSS)', 'payload' => "[{$source} key] " . $key];
            }
        }
        
        // Kiểm tra Value (Hỗ trợ mảng lồng nhau)
        if (is_array($value)) {
            $found = scanArray($value, $source);
            if ($found !== null) return $found;
        } elseif (is_string($value)) {
            if (detectSQLi($value)) {
                return ['type' => 'SQL Injection', 'payload' => "[{$source}] " . $value];
            }
            if (detectXSS($value)) {
                return ['type' => 'Cross-Site Scripting (XSS)', 'payload' => "[{$source}] " . $value];
            }
        }
    }
    return null;
}

// =========================================================
// CƠ CHẾ PROXY TỰ ĐỘNG QUÉT TOÀN BỘ CHUỖI REQUEST
// =========================================================
 
$is_attack       = false;
$attack_type     = '';
$trapped_payload = '';
 
// 🚨 CHỈ KÍCH HOẠT BẢO VỆ NẾU CÓ BIẾN MÔI TRƯỜNG WAF_ENABLED
if (getenv('WAF_ENABLED') === 'true') {
 
    // 1. Quét GET, POST, COOKIE — bao gồm key + value + array lồng nhau
    $result = scanArray($_GET,    'GET')
           ?? scanArray($_POST,   'POST')
           ?? scanArray($_COOKIE, 'COOKIE');
 
    if ($result !== null) {
        $is_attack       = true;
        $attack_type     = $result['type'];
        $trapped_payload = $result['payload'];
    }
 
    // 2. Quét chuỗi cookie RAW
    if (!$is_attack && !empty($_SERVER['HTTP_COOKIE'])) {
        $raw_cookie = urldecode($_SERVER['HTTP_COOKIE']);
        if (detectSQLi($raw_cookie)) {
            $is_attack       = true;
            $attack_type     = 'SQL Injection (Raw Cookie)';
            $trapped_payload = "[COOKIE raw] " . $_SERVER['HTTP_COOKIE'];
        } elseif (detectXSS($raw_cookie)) {
            $is_attack       = true;
            $attack_type     = 'Cross-Site Scripting (Raw Cookie)';
            $trapped_payload = "[COOKIE raw] " . $_SERVER['HTTP_COOKIE'];
        }
    }
 
    // 3. Quét chuỗi URL thô
    if (!$is_attack && isset($_SERVER['REQUEST_URI'])) {
        $raw_url = urldecode($_SERVER['REQUEST_URI']);
        if (detectSQLi($raw_url)) {
            $is_attack       = true;
            $attack_type     = 'SQL Injection (URL)';
            $trapped_payload = "[URL] " . $_SERVER['REQUEST_URI'];
        } elseif (detectXSS($raw_url)) {
            $is_attack       = true;
            $attack_type     = 'Cross-Site Scripting (URL)';
            $trapped_payload = "[URL] " . $_SERVER['REQUEST_URI'];
        }
    }
 
    // 4. Nếu phát hiện tấn công → chặn và ghi log
    if ($is_attack) {
        // Đã sửa từ logAttack sang đúng tên hàm writeLog định nghĩa ở trên
        if (function_exists('writeLog')) {
            writeLog($attack_type, $trapped_payload);
        }
 
        http_response_code(403);
 
        echo "<div style='background-color:#3a0000;color:#ff9999;font-family:monospace;
                          padding:20px;border:3px solid red;margin:50px auto;
                          max-width:600px;border-radius:8px;'>";
        echo "<h2>🚨 [KMA FIREWALL SYSTEM] - ATTACK DETECTED 🚨</h2>";
        echo "<p><b>Hành vi:</b> Phát hiện dấu hiệu tấn công thông qua WAF Proxy.</p>";
        echo "<p><b>Loại tấn công:</b> <span style='color:yellow;'>" . htmlspecialchars($attack_type) . "</span></p>";
        echo "<p><b>IP Nguồn:</b> " . htmlspecialchars($_SERVER['REMOTE_ADDR']) . "</p>";
        echo "<p><b>Payload bị chặn:</b> <span style='color:white;'>" . htmlspecialchars($trapped_payload) . "</span></p>";
        echo "<p style='color:gray;font-size:12px;'>Yêu cầu đã bị hủy bỏ bởi tầng bảo vệ vòng ngoài độc lập.</p>";
        echo "</div>";
 
        exit();
    }
}
// Nếu là cổng 8081 hoặc request an toàn, code chạy tiếp vào ứng dụng gốc...
?>