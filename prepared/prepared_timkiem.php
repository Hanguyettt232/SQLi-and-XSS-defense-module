<?php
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

$keyword = trim($_GET['keyword'] ?? '');

if ($keyword == '') {

    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM products"
    );

} else {

    if (is_numeric($keyword)) {

        $stmt = mysqli_prepare(
            $conn,
            "SELECT *
             FROM products
             WHERE id = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $keyword
        );

    } else {

        $search = "%" . $keyword . "%";

        $stmt = mysqli_prepare(
            $conn,
            "SELECT *
             FROM products
             WHERE name LIKE ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "s",
            $search
        );
    }
}

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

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

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Nhập ID hoặc tên sản phẩm"
                            value="<?= htmlspecialchars($keyword) ?>"
                        >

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
            while($row = mysqli_fetch_assoc($result)){
            ?>

                <div class="card mb-3">

                    <div class="card-body">

                        <h4>
                           <?= htmlspecialchars($row['name']) ?>
                        </h4>

                        <p>
                            <?= htmlspecialchars($row['description']) ?>
                        </p>

                        <h5 class="text-success">
                            <?= htmlspecialchars($row['price']) ?>
                        </h5>

                        <a href="prepared_detail.php?id=<?= $row['id'] ?>"
                           class="btn btn-info">

                            Xem chi tiết

                        </a>

                    </div>

                </div>

            <?php
            }
            ?>

            <a href="prepared_dashboard.php"
               class="btn btn-secondary">

                Quay lại

            </a>

        </div>

    </div>

</div>

</body>
</html>