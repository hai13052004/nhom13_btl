<?php
session_start();


if (isset($_POST['role'])) {
    $_SESSION['role'] = $_POST['role'];
}


if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = '1';
}

$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý và chia sẻ tài liệu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
        <h2>Quản lý và chia sẻ tài liệu</h2>
        <nav>
            <a href ="index.php">Trang chủ</a>
            <a href ="tailieu.php">Tài liệu</a>
            <?php if ($role == '1'): ?>
                <a href ="binhluan.php">Kiểm duyệt bình luận</a>
            <?php endif; ?>
            <a href ="lichsutai.php">Lịch sử tải</a>
        </nav>
        <form method="post" style="display:inline;">
            <label class ="row mut">
                Đăng nhập với: 
                <select name="role" id="user" onchange="this.form.submit()">
                    <option value="1" <?= $role == '1' ? 'selected' : '' ?>>Admin</option>
                    <option value="2" <?= $role == '2' ? 'selected' : '' ?>>Người dùng</option>
                </select>
            </label>
        <hr>
</header>
</body>


</html>