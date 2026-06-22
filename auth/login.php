<?php

session_start();


$conn = mysqli_connect(  // Kết nối tới MySQL
    "db",          // Địa chỉ server MySQL
    "root",              // Username MySQL
    "root_pass",                   // Password MySQL
    "sqli_db"          // Tên database
);


// Kiểm tra kết nối database
if (!$conn) {

    die("Kết nối thất bại");     // Nếu lỗi thì dừng chương trình
}

// Kiểm tra xem form có được submit bằng POST không
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST["username"];
    $password = $_POST["password"];
 

    $sql = "SELECT * FROM users                
            WHERE username='$username'
            AND password='$password'";
  // DỄ BỊ SQL INJECTION vì nối trực tiếp dữ liệu người dùng

    //echo $sql;
    //echo "<hr>";
// Thực thi câu lệnh SQL
    $result = mysqli_query($conn, $sql);

    if (!$result) {

        die("SQL Error: " . mysqli_error($conn));
    }
// Kiểm tra có tài khoản phù hợp không
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $row['username'];

        header("Location: ../pages/dashboard.php");
        exit;

    } else {

        $error = "Sai tài khoản hoặc mật khẩu. Vui lòng nhập lại!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-dark">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-body">

                    <h2 class="text-center mb-4">
                        Đăng nhập
                    </h2>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label>Username</label>

                            <input type="text"
                                   name="username"
                                   class="form-control">

                        </div>

                        <div class="mb-3">

                            <label>Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control">

                        </div>

                        <button class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                    <div class="mt-3 text-center">

                        <a href="register.php">
                            Đăng ký tài khoản
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>