<?php
//phụ trách khóa/ mở khóa tài khoản
require_once 'require_admin.php';
require_once 'connect.php';

$id = (int)($_POST['ma_nguoi_dung'] ?? 0);
$trang_thai = isset ($_POST['trang_thai']) ? (int)$_POST['trang_thai']:-1;

if($id<=0 || ($trang_thai !==0 && $trang_thai !==1))
    {
        http_response_code(400);
        echo json_encode(['error'=>'Dữ liệu không hợp lệ'], JSON_UNESCAPED_UNICODE);
        exit;
    }

$sql = "UPDATE nguoi_dung SET trang_thai = $trang_thai WHERE ma_nguoi_dung = $id";
$result = mysqli_query($con,$sql);

if(!$result)
    {
        http_response_code(500);
        echo json_encode(['error'=>'Lỗi'], JSON_UNESCAPED_UNICODE);
        exit;
    }
echo json_encode([
    'success'=>true,
    'message'=>$trang_thai === 1 ? 'Tài khoản đã bị khóa' : 'Tài khoản không bị khóa'
], JSON_UNESCAPED_UNICODE);