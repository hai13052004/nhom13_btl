<?php
require 'config.php';
$uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 2;
$admin = ($uid == 1);

$thongke = mysqli_query($con, "SELECT t.tieu_de, COUNT(l.ma_luot_tai) AS so_luot
                               FROM tai_lieu t LEFT JOIN luot_tai l ON t.ma_tai_lieu = l.ma_tai_lieu
                               GROUP BY t.ma_tai_lieu, t.tieu_de ORDER BY so_luot DESC");

$sql = "SELECT l.ma_luot_tai, l.ma_nguoi_dung, l.ngay_tai, t.tieu_de
        FROM luot_tai l LEFT JOIN tai_lieu t ON l.ma_tai_lieu = t.ma_tai_lieu";
if ($admin) {
    $lichsu = mysqli_query($con, $sql . " ORDER BY l.ngay_tai DESC");
} else {
    $st = mysqli_prepare($con, $sql . " WHERE l.ma_nguoi_dung=? ORDER BY l.ngay_tai DESC");
    mysqli_stmt_bind_param($st, "i", $uid);
    mysqli_stmt_execute($st);
    $lichsu = mysqli_stmt_get_result($st);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử tải</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h2>Quản lý và chia sẻ tài liệu</h2>
    <nav>
        <a href ="index.php">Trang chủ</a>
        <a href="tailieu.php?uid=<?= $uid ?>">Tài liệu</a>
        <a href="binhluan.php?uid=<?= $uid ?>">Kiểm duyệt bình luận</a>
        <a href="lichsutai.php?uid=<?= $uid ?>">Lịch sử tải</a>
    </nav>
    <hr>
</header>
<main>
    <?php if ($admin) { ?>
    <div class="card">
        <h3>Thống kê lượt tải</h3>
        <table border="1" cellpadding="8" width="100%">
            <tr><th>Tài liệu</th><th>Số lượt tải</th></tr>
            <?php while ($r = mysqli_fetch_assoc($thongke)) { ?>
                <tr>
                    <td><?= htmlspecialchars($r['tieu_de']) ?></td>
                    <td><?= $r['so_luot'] ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
    <?php } ?>

    <div class="card">
        <h3>Lịch sử tải</h3>
        <table border="1" cellpadding="8" width="100%">
            <tr><th>Mã</th><th>Tài liệu</th><th>Người dùng</th><th>Ngày tải</th></tr>
            <?php while ($r = mysqli_fetch_assoc($lichsu)) { ?>
                <tr>
                    <td><?= $r['ma_luot_tai'] ?></td>
                    <td><?= htmlspecialchars($r['tieu_de']) ?></td>
                    <td>#<?= $r['ma_nguoi_dung'] ?></td>
                    <td><?= $r['ngay_tai'] ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>
</main>
</body>
</html>
