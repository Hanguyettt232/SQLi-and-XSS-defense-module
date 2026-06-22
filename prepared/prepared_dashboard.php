<?php
session_start();

if (!isset($_SESSION['user'])) {

    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h1>
                Xin chào:
                <?= $_SESSION['user'] ?>
            </h1>

            <hr>

            <a href="prepared_timkiem.php"
               class="btn btn-primary">

                Xem sản phẩm

            </a>

            <a href="prepared_comments.php"
               class="btn btn-primary">

                Nhập và xem comment

            </a>           

            <a href="../auth/logout.php"
               class="btn btn-danger">

                Logout

            </a>

        </div>

    </div>

</div>

</body>
</html>