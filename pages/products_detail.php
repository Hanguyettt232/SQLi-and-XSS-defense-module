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

if (!isset($_GET['id'])) {
    die("Không có mã sản phẩm");
}

$id = $_GET['id'];

$sql = "SELECT *
        FROM products
        WHERE id = $id";

$result = mysqli_query($conn, $sql);

if (!$result) {

    die("SQL Error: " . mysqli_error($conn));
}

$product = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>

<head>

    <title>Chi tiết sản phẩm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>

                Thông tin sản phẩm

            </h3>

        </div>

        <div class="card-body">

            <?php if($product){ ?>

                <p>

                    <strong>Mã sản phẩm:</strong>
                    <?= $product['id'] ?>

                </p>

                <p>

                    <strong>Tên sản phẩm:</strong>
                    <?= $product['name'] ?>

                </p>

                <p>

                    <strong>Giá:</strong>
                    $<?= $product['price'] ?>

                </p>

                <p>

                    <strong>Mô tả:</strong>
                    <?= $product['description'] ?>

                </p>

            <?php } else { ?>

                <div class="alert alert-danger">

                    Không tìm thấy sản phẩm

                </div>

            <?php } ?>

            <a href="products.php"
               class="btn btn-secondary">

                Quay lại

            </a>

        </div>

    </div>

</div>

</body>
</html>