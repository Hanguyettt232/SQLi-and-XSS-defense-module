<?php
session_start();
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://cdn.jsdelivr.net; script-src 'self'; object-src 'none';");

$conn = mysqli_connect(
    "db",
    "root",
    "root_pass",
    "sqli_db"
);

if (!$conn) {

    die("Kết nối thất bại");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare(
        $conn,
        "SELECT *
         FROM users
         WHERE username = ?
         AND password = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $username,
        $password
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {

        $_SESSION['user'] = $username;

        header("Location: ../prepared/prepared_dashboard.php");
        exit;

    } else {

        echo "Sai tài khoản hoặc mật khẩu";
    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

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

                    <?php if(isset($error)): ?>

                        <div class="alert alert-danger">
                            <?= $error ?>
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