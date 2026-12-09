<?php
session_start();
require 'config.php';

// Lấy quyền từ session (1 = Admin, 2 = Người dùng)
if (!isset($_SESSION['role'])) {
    $_SESSION['role'] = '1'; // mặc định Admin
}
$role = $_SESSION['role'];
$uid  = $role; // để tương thích với các link cũ

// Chỉ Admin mới được vào trang này
if ($role != '1') {
    die("Chỉ Admin mới được kiểm duyệt bình luận. <a href='tailieu.php'>Quay lại</a>");
}

// Xử lý xóa bình luận
if (isset($_GET['xoa'])) {
    $mb = (int)$_GET['xoa'];
    $st = mysqli_prepare($con, "DELETE FROM binh_luan WHERE ma_binh_luan = ?");
    mysqli_stmt_bind_param($st, "i", $mb);
    mysqli_stmt_execute($st);
    header("Location: binhluan.php");
    exit;
}

// Lấy danh sách bình luận
$rs = mysqli_query($con, "SELECT b.ma_binh_luan, b.ma_nguoi_dung, b.noi_dung, b.ngay_binh_luan, t.tieu_de
                          FROM binh_luan b 
                          LEFT JOIN tai_lieu t ON b.ma_tai_lieu = t.ma_tai_lieu
                          ORDER BY b.ngay_binh_luan DESC");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kiểm duyệt bình luận</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Quản lý và chia sẻ tài liệu</h2>
    <nav>
        <a href="index.php">Trang chủ</a>
        <a href="tailieu.php">Tài liệu</a>
        
        <!-- Chỉ hiện khi là Admin -->
        <?php if ($role == '1'): ?>
            <a href="binhluan.php">Kiểm duyệt bình luận</a>
        <?php endif; ?>
        
        <a href="lichsutai.php">Lịch sử tải</a>
    </nav>

    <!-- Form chọn quyền -->
    <form method="post" action="index.php" style="display:inline;">
        <label class="row mut">
            Đăng nhập với: 
            <select name="role" onchange="this.form.submit()">
                <option value="1" <?= $role == '1' ? 'selected' : '' ?>>Admin</option>
                <option value="2" <?= $role == '2' ? 'selected' : '' ?>>Người dùng</option>
            </select>
        </label>
    </form>
    <hr>
</header>

<main>
    <div class="card">
        <h3>Kiểm duyệt bình luận</h3>
        <table border="1" cellpadding="8" width="100%">
            <tr>
                <th>Mã</th>
                <th>Tài liệu</th>
                <th>Người dùng</th>
                <th>Nội dung</th>
                <th>Ngày</th>
                <th>Thao tác</th>
            </tr>
            <?php while ($r = mysqli_fetch_assoc($rs)): ?>
            <tr>
                <td><?= $r['ma_binh_luan'] ?></td>
                <td><?= htmlspecialchars($r['tieu_de'] ?? '') ?></td>
                <td><?= $r['ma_nguoi_dung'] ?></td>
                <td><?= nl2br(htmlspecialchars($r['noi_dung'])) ?></td>
                <td><?= $r['ngay_binh_luan'] ?></td>
                <td>
                    <a href="binhluan.php?xoa=<?= $r['ma_binh_luan'] ?>" 
                       onclick="return confirm('Bạn có chắc muốn xóa bình luận này?')">Xóa</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</main>

</body>
</html>