<?php

$conn = mysqli_connect(
    "db",
    "root",
    "root_pass",
    "sqli_db"
);

if (!$conn) {

    die("Kết nối database thất bại");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];

    //Vulnerable Version.KHÔNG dùng password_hash()
    

    $password = $_POST['password'];

    //SQL Vulnerable


    $sql = "INSERT INTO users(username, password)
            VALUES('$username', '$password')";

    $result = mysqli_query($conn, $sql);

    if ($result) {

        $success = "Đăng ký thành công";

    } else {

        $error = "Lỗi SQL: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Register</title>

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
                        Đăng ký tài khoản
                    </h2>

                    <?php if(isset($success)): ?>

                        <div class="alert alert-success">

                            <?= $success ?>

                        </div>

                    <?php endif; ?>

                    <?php if(isset($error)): ?>

                        <div class="alert alert-danger">

                            <?= $error ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Username
                            </label>

                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>

                        </div>

                        <button class="btn btn-success w-100">

                            Register

                        </button>

                    </form>

                    <div class="mt-3 text-center">

                        <a href="login.php">

                            Quay lại đăng nhập

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>