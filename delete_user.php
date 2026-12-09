<?php
require_once 'require_admin.php';
require_once 'connect.php';
//http://localhost/ABTL/fake_login.php
//$ma_nguoi_dung = 7;
$ma_nguoi_dung = (int)($_POST['ma_nguoi_dung'] ?? 0);
$current_id = (int)($_SESSION['user']['ma_nguoi_dung']?? 0);

if($ma_nguoi_dung <= 0 || ($current_id > 0 && $ma_nguoi_dung === $current_id))
    {
        http_response_code(400);
        echo json_encode(['error'=>'Vui lòng chọn mã người dùng cần xóa, vui lòng không tự xóa chính mình!'], JSON_UNESCAPED_UNICODE);
        exit;        
    }

$sql = "DELETE FROM nguoi_dung WHERE ma_nguoi_dung= $ma_nguoi_dung";
$result = mysqli_query($con, $sql);
if(!$result)
    {
        http_response_code(500);
        echo json_encode(['error'=>'Lỗi khi xóa người dùng'], JSON_UNESCAPED_UNICODE);
        exit;        
    }
if(mysqli_affected_rows($con)===0)
    {
        http_response_code(400);
        echo json_encode(['error'=>'User này không tồn tại'], JSON_UNESCAPED_UNICODE);
        exit;      
    }
echo json_encode([
    'success'=> true,
    'message' =>'Xóa người dùng thành công'
], JSON_UNESCAPED_UNICODE);