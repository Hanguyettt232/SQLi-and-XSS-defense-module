<?php
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://cdn.jsdelivr.net; script-src 'self'; object-src 'none';");
$conn = mysqli_connect("db", "root", "root_pass", "sqli_db");


if (!$conn) {
    die("Kết nối thất bại");
}

/* Kiểm tra tham số ID */

if (!isset($_GET['id'])) {

    die("Không có mã sản phẩm");
}

/* Validate ID */

$id = $_GET['id'];

if (!ctype_digit($id)) {

    die("ID không hợp lệ");

}

/* Prepared Statement */

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, price, description
     FROM products
     WHERE id = ?"
);

if (!$stmt) {

    die("Lỗi truy vấn");
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$product = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

mysqli_close($conn);

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Chi tiết sản phẩm</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>Thông tin sản phẩm</h3>

        </div>

        <div class="card-body">

            <?php if ($product) { ?>

                <p>
                    <strong>Mã sản phẩm:</strong>
                    <?= (int)$product['id'] ?>
                </p>

                <p>
                    <strong>Tên sản phẩm:</strong>
                    <?= htmlspecialchars(
                        $product['name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Giá:</strong>
                    $<?= htmlspecialchars(
                        $product['price'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

                <p>
                    <strong>Mô tả:</strong>
                    <?= htmlspecialchars(
                        $product['description'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </p>

            <?php } else { ?>

                <div class="alert alert-danger">

                    Không tìm thấy sản phẩm

                </div>

            <?php } ?>

            <a href="prepared_timkiem.php"
               class="btn btn-secondary">

                Quay lại

            </a>

        </div>

    </div>

</div>

</body>
</html>