<?php
require_once 'require_admin.php';
require_once 'connect.php';

$sql = "SELECT ma_nguoi_dung, ho_ten, email, vai_tro, trang_thai, ngay_tao FROM nguoi_dung ORDER BY ma_nguoi_dung DESC";
$result = mysqli_query($con, $sql);

if(!$result)
    {
        http_response_code(500);
        echo json_encode(['error'=>'Lỗi truy vấn'], JSON_UNESCAPED_UNICODE);
        exit;
    }

$users = [];
while ($row = mysqli_fetch_assoc($result))
    {
        $users[] = $row;
    }
echo json_encode([
    'success'=> true,
    'data'=> $users
], JSON_UNESCAPED_UNICODE);