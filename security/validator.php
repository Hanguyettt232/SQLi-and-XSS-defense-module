<?php
// FILE: validation.php

// 1. BỘ LỌC LÀM SẠCH DỮ LIỆU ĐẦU VÀO / ĐẦU RA
if (!function_exists('clean_input')) {
    function clean_input($data)
    {
        $data = trim($data);
        $data = stripslashes($data);
        return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    }
}

// 2. CÁC HÀM XÁC THỰC (VALIDATION)
if (!function_exists('validate_username')) {
    function validate_username($username)
    {
        if (empty($username)) {
            return "Username không được để trống";
        }
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            return "Username không hợp lệ (Chỉ chấp nhận chữ, số, dấu_ )";
        }
        return "";
    }
}

if (!function_exists('validate_password')) {
    function validate_password($password)
    {
        if (empty($password)) {
            return "Password không được để trống";
        }
        if (strlen($password) < 3) {
            return "Password tối thiểu 6 ký tự";
        }
        if (preg_match('/<script\b[^>]*>(.*?)<\/script>/is', $password) || preg_match('/javascript:/i', $password)) {
            return "Mật khẩu chứa mã thực thi độc hại (XSS)";
        }
        return "";
    }
}

// 3. KIỂM TRA CỔNG ĐẦU VÀO
if (getenv('VALIDATION_ENABLED') === 'true') {

    // ==========================================
    // 4. TỰ ĐỘNG CHẶN VÀ LÀM SẠCH TOÀN BỘ FORM (POST METHOD)
    // ==========================================
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        $user_err = "";
        $pass_err = "";

        if (isset($_POST['username'])) {
            $user_err = validate_username(clean_input($_POST['username']));
        }
        if (isset($_POST['password'])) {
            $pass_err = validate_password($_POST['password']);
        }
        
        if (!empty($user_err) || !empty($pass_err)) {
            http_response_code(403);
            echo "<div style='color: red; font-family: Arial; text-align: center; margin-top: 50px;'>";
            echo "<h2> [CẢNH BÁO BẢO MẬT] Đăng nhập không thành công!</h2>";
            echo "<p>Dữ liệu tài khoản hoặc mật khẩu không hợp lệ.</p>";
            echo "</div>";
            exit(); 
        }

        // VÒNG LẶP QUÉT TẤT CẢ CÁC TRƯỜNG POST (Chặn đứng Stored XSS ô bình luận)
        foreach ($_POST as $key => $value) {
            if (is_string($value)) {
                if (preg_match('/[<>\"\'`]/', $value)) {
                    http_response_code(403);
                    
                    // Sửa lỗi vỡ chuỗi nối biến ở đây để giao diện không bị in thô text code
                    $safe_key = htmlspecialchars($key, ENT_QUOTES, 'UTF-8');
                    
                    echo "<div style='color: red; font-family: Arial; text-align: center; margin-top: 50px;'>";
                    echo "<h2> [BẢO MẬT CỔNG 8082] Tấn công Stored XSS bị chặn đứng!</h2>";
                    echo "<p>Dữ liệu tại trường dữ liệu [<b>" . $safe_key . "</b>] chứa ký tự độc hại cấu thành mã độc HTML/Script.</p>";
                    echo "</div>";
                    exit(); 
                }
                $_POST[$key] = clean_input($value);
            }
        }
    }

    // ==========================================
    // 5. TỰ ĐỘNG CHẶN VÀ LÀM SẠCH THANH URL (GET METHOD)
    // ==========================================
    if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
        $clean_keyword = clean_input($_GET['keyword']);
        if (!preg_match('/^[a-zA-Z0-9\s_]+$/', $_GET['keyword']) || $clean_keyword !== $_GET['keyword']) {
            http_response_code(403);
            echo "<h2 style='color:red; text-align:center;'> [BẢO MẬT] Từ khóa chứa ký tự nguy hiểm (XSS/SQLi bị chặn)!</h2>";
            exit();
        }
    }

    if (isset($_GET['id'])) {
        if (!filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
            $safe_id = clean_input($_GET['id']);
            http_response_code(403);
            echo "<div style='background-color:#ffe6e6; color:red; border:2px solid red; padding:20px; text-align:center; margin:50px auto; max-width:600px; font-family:Arial;'>";
            echo "<h2> [BẢO MẬT] Tấn công nguy hiểm bị chặn đứng bởi Validation File! </h2>";
            echo "<p>Phát hiện tham số (ID) chứa ký tự độc hại: <b>" . $safe_id . "</b></p>";
            echo "</div>";
            exit(); 
        }
    }
}
?>