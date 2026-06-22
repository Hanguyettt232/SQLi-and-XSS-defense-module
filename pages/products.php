<?php

$conn = mysqli_connect(
    "db",
    "root",
    "root_pass",
    "sqli_db"
);

if (!$conn) {

    die("Kết nối thất bại");
}
mysqli_set_charset($conn, "utf8mb4");
$keyword = $_GET['keyword'] ?? '';

/* Tham số dùng cho Reflected XSS */

$xss = $_GET['xss'] ?? '';

/* Chức năng tìm kiếm sản phẩm dễ bị SQL Injection */

$sql = "SELECT *
        FROM products
        WHERE id = '$keyword'
        OR name LIKE '%$keyword%'";

$result = mysqli_query($conn, $sql);

if (!$result) {

    die("SQL Error: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h1 class="mb-4">

                Tìm kiếm sản phẩm

            </h1>

            <form method="GET">

                <div class="row">

                    <div class="col-md-8">

                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Nhập ID hoặc tên sản phẩm"
                            value="<?= $keyword ?>">

                    </div>

                    <div class="col-md-2">

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            Search

                        </button>

                    </div>

                </div>

            </form>

            <hr>

            <?php
            if (!empty($keyword)) {
            ?>

                <div class="alert alert-info">

                    <strong>

                        Kết quả tìm kiếm cho:

                    </strong>

                    <?= $keyword ?>

                </div>

            <?php
            }
            ?>

            <hr>
            <hr>

            <?php
            while ($row = mysqli_fetch_assoc($result)) {
            ?>

                <div class="card mb-3">

                    <div class="card-body">

                        <h4>

                            <?= $row['name'] ?>

                        </h4>

                        <p>

                            <?= $row['description'] ?>

                        </p>

                        <h5 class="text-success">

                            $<?= $row['price'] ?>

                        </h5>

                        <a
                            href="products_detail.php?id=<?= $row['id'] ?>"
                            class="btn btn-info">

                            Xem chi tiết

                        </a>

                    </div>

                </div>

            <?php
            }
            ?>

            <a href="dashboard.php"
               class="btn btn-secondary">

                Quay lại

            </a>

        </div>

    </div>

</div>

</body>
</html>