<?php
session_start();
require '../config/db.php';

if (!isset($_SESSION['user'])) {
    die("Bạn chưa đăng nhập");
}

$username = $_SESSION['user'];

$sql = "
    SELECT 
        id,
        username,
        role
    FROM users
    WHERE username = :username
";

$stmt = $conn->prepare($sql);

$stmt->execute([
    ':username' => $username
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Không tìm thấy thông tin người dùng");
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">

    <title>Thông tin cá nhân</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-center mb-4">
            Thông tin người dùng
        </h2>

        <table class="table table-bordered">

            <tr>
                <th width="30%">ID</th>

                <td>
                    <?= htmlspecialchars($user['id']) ?>
                </td>
            </tr>

            <tr>
                <th>Tên đăng nhập</th>

                <td>
                    <?= htmlspecialchars($user['username']) ?>
                </td>
            </tr>

            <tr>
                <th>Quyền</th>

                <td>
                    <span class="badge bg-primary">
                        <?= htmlspecialchars($user['role']) ?>
                    </span>
                </td>
            </tr>

        </table>

        <div class="text-center mt-4">

            <a href="dashboard.php" class="btn btn-primary">
                Quay lại Dashboard
            </a>

            <a href="../auth/logout.php" class="btn btn-danger">
                Đăng xuất
            </a>

        </div>

    </div>

</div>

</body>
</html>