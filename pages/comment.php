<?php

$conn = mysqli_connect(
    "db",
    "root",
    "root_pass",
    "sqli_db"
);

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

/*
|--------------------------------------------------------------------------
| Lưu bình luận
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'] ?? '';
    $content  = $_POST['content'] ?? '';

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO comments(username, content)
         VALUES (?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ss",
        $username,
        $content
    );

    if(mysqli_stmt_execute($stmt)){

        echo "<div class='alert alert-success'>
                Bình luận đã được lưu
              </div>";

    } else {

        echo "<div class='alert alert-danger'>
                Lỗi: " . mysqli_error($conn) . "
              </div>";
    }

    mysqli_stmt_close($stmt);
}

/*
|--------------------------------------------------------------------------
| Lấy danh sách bình luận
|--------------------------------------------------------------------------
*/

$result = mysqli_query(
    $conn,
    "SELECT * FROM comments
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>Stored XSS Demo</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2 class="mb-4">

                Bình luận sản phẩm

            </h2>

            <form method="POST">

                <div class="mb-3">

                    <label class="form-label">

                        Tên người dùng

                    </label>

                    <input
                        type="text"
                        name="username"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Nội dung bình luận

                    </label>

                    <textarea
                        name="content"
                        class="form-control"
                        rows="4"
                        required></textarea>

                </div>

                <button
                    type="submit"
                    class="btn btn-primary">

                    Gửi bình luận

                </button>

            </form>

            <hr>

            <h4>

                Danh sách bình luận

            </h4>

            <?php
            while($row = mysqli_fetch_assoc($result)){
            ?>

                <div class="card mb-3">

                    <div class="card-body">

                        <strong>

                            <?= $row['username'] ?>

                        </strong>

                        <hr>

                        <?php
                        /*
                        =====================================================
                        CỐ Ý KHÔNG DÙNG htmlspecialchars()
                        ĐỂ MÔ PHỎNG STORED XSS
                        =====================================================
                        */
                        ?>

                        <?= $row['content'] ?>

                    </div>

                </div>

            <?php
            }
            ?>

        </div>

    </div>

</div>

</body>
</html>