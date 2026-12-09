<?php
require 'config.php';
$uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 2;
$admin = ($uid == 1);
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nd = trim($_POST['noi_dung']);
    if ($nd != '') {
        if (!empty($_POST['ma_binh_luan'])) {
            $mb = (int)$_POST['ma_binh_luan'];
            $st = mysqli_prepare($con, "UPDATE binh_luan SET noi_dung=? WHERE ma_binh_luan=? AND ma_nguoi_dung=?");
            mysqli_stmt_bind_param($st, "sii", $nd, $mb, $uid);
        } else {
            $st = mysqli_prepare($con, "INSERT INTO binh_luan (ma_tai_lieu, ma_nguoi_dung, noi_dung, ngay_binh_luan) VALUES (?,?,?,NOW())");
            mysqli_stmt_bind_param($st, "iis", $id, $uid, $nd);
        }
        mysqli_stmt_execute($st);
    }
    header("Location: tailieu.php?id=$id&uid=$uid");
    exit;
}

if (isset($_GET['xoa'])) {
    $mb = (int)$_GET['xoa'];
    if ($admin) {
        $st = mysqli_prepare($con, "DELETE FROM binh_luan WHERE ma_binh_luan=?");
        mysqli_stmt_bind_param($st, "i", $mb);
    } else {
        $st = mysqli_prepare($con, "DELETE FROM binh_luan WHERE ma_binh_luan=? AND ma_nguoi_dung=?");
        mysqli_stmt_bind_param($st, "ii", $mb, $uid);
    }
    mysqli_stmt_execute($st);
    header("Location: tailieu.php?id=$id&uid=$uid");
    exit;
}

$thongbao = '';
if (isset($_GET['tai'])) {
    $st = mysqli_prepare($con, "INSERT INTO luot_tai (ma_tai_lieu, ma_nguoi_dung, ngay_tai) VALUES (?,?,NOW())");
    mysqli_stmt_bind_param($st, "ii", $id, $uid);
    mysqli_stmt_execute($st);
    $thongbao = 'Đã ghi nhận lượt tải.';
}

$docs = mysqli_query($con, "SELECT ma_tai_lieu, tieu_de FROM tai_lieu");
$sua = isset($_GET['sua']) ? (int)$_GET['sua'] : 0;
$st = mysqli_prepare($con, "SELECT ma_binh_luan, ma_nguoi_dung, noi_dung, ngay_binh_luan FROM binh_luan WHERE ma_tai_lieu=? ORDER BY ngay_binh_luan DESC");
mysqli_stmt_bind_param($st, "i", $id);
mysqli_stmt_execute($st);
$cmts = mysqli_stmt_get_result($st);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tài liệu</title>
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
    <form method="get" style="display:inline">
        <input type="hidden" name="id" value="<?= $id ?>">
        <label>Đăng nhập với:
            <select name="uid" onchange="this.form.submit()">
                <option value="1" <?= $uid == 1 ? 'selected' : '' ?>>Admin</option>
                <option value="2" <?= $uid == 2 ? 'selected' : '' ?>>Người dùng</option>
            </select>
        </label>
    </form>
    <hr>
</header>
<main>
    <div class="card">
        <div class="row sp">
            <form method="get">
                <input type="hidden" name="uid" value="<?= $uid ?>">
                <select id="docSel" name="id" onchange="this.form.submit()">
                    <?php while ($d = mysqli_fetch_assoc($docs)) { ?>
                        <option value="<?= $d['ma_tai_lieu'] ?>" <?= $d['ma_tai_lieu'] == $id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($d['tieu_de']) ?>
                        </option>
                    <?php } ?>
                </select>
            </form>
            <a href="tailieu.php?id=<?= $id ?>&uid=<?= $uid ?>&tai=1"><button class="pri" type="button">Tải xuống</button></a>
        </div>
        <?php if ($thongbao) echo "<p>$thongbao</p>"; ?>
    </div>

    <div class="card">
        <h3>Bình luận</h3>
        <form method="post" action="tailieu.php?id=<?= $id ?>&uid=<?= $uid ?>">
            <textarea name="noi_dung" placeholder="Viết bình luận của bạn..." required></textarea>
            <div class="row" style="justify-content:flex-end">
                <button class="pri" type="submit">Gửi bình luận</button>
            </div>
        </form>
    </div>

    <?php while ($c = mysqli_fetch_assoc($cmts)) { ?>
        <div class="card">
            <b>Người dùng #<?= $c['ma_nguoi_dung'] ?></b> - <?= $c['ngay_binh_luan'] ?>
            <?php if ($sua == $c['ma_binh_luan'] && $c['ma_nguoi_dung'] == $uid) { ?>
                <form method="post" action="tailieu.php?id=<?= $id ?>&uid=<?= $uid ?>">
                    <input type="hidden" name="ma_binh_luan" value="<?= $c['ma_binh_luan'] ?>">
                    <textarea name="noi_dung" required><?= htmlspecialchars($c['noi_dung']) ?></textarea>
                    <div class="row"><button class="pri" type="submit">Lưu</button></div>
                </form>
            <?php } else { ?>
                <p><?= nl2br(htmlspecialchars($c['noi_dung'])) ?></p>
                <?php if ($c['ma_nguoi_dung'] == $uid) { ?>
                    <a href="tailieu.php?id=<?= $id ?>&uid=<?= $uid ?>&sua=<?= $c['ma_binh_luan'] ?>">Sửa</a>
                <?php } ?>
                <?php if ($c['ma_nguoi_dung'] == $uid || $admin) { ?>
                    <a href="tailieu.php?id=<?= $id ?>&uid=<?= $uid ?>&xoa=<?= $c['ma_binh_luan'] ?>" onclick="return confirm('Xóa bình luận này?')">Xóa</a>
                <?php } ?>
            <?php } ?>
        </div>
    <?php } ?>
</main>
</body>
</html>
