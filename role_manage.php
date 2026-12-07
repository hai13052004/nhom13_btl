<?php
//quản lý vai trò admin/user
require_once 'require_admin.php';
require_once 'connect.php';

$id = (int)($_POST['ma_nguoi_dung'] ?? 0);
$vai_tro = $_POST['vai_tro'] ?? '';

if($id<=0 || !in_array($vai_tro,['admin','user']))
    {
        http_response_code(400);
        echo json_encode(['error' => 'Không hợp lệ'], JSON_UNESCAPED_UNICODE);
        exit;
    }
$vai_tro_safe  = mysqli_real_escape_string($con,$vai_tro);
$sql = "UPDATE nguoi_dung SET vai_tro = '$vai_tro_safe' WHERE ma_nguoi_dung= $id";
$result = mysqli_query($con, $sql);

if(!$result)
    {
        http_response_code(500);
        echo json_encode(['error'=> 'Lỗi khi đổi vai trò'], JSON_UNESCAPED_UNICODE);
        exit;
    }

echo json_encode([
    'success'=> true,
    'message'=>'Đã cập nhật vai trò'
], JSON_UNESCAPED_UNICODE);