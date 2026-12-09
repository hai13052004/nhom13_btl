<?php
require_once 'require_admin.php';
require_once 'connect.php';

$ho_ten = trim($_POST['ho_ten'] ?? '');
$email = trim($_POST['email'] ?? '');
$mat_khau = $_POST['mat_khau'] ?? '';
$vai_tro = $_POST['vai_tro'] ?? 'user';


if($ho_ten === '' || $email ==='' || $mat_khau === '')
    {
        http_response_code(400);
        echo json_encode(['error'=>'Vui lòng nhập đủ thông tin'], JSON_UNESCAPED_UNICODE);
        exit;
    }

if(!in_array($vai_tro,['admin', 'user']))
    {
        http_response_code(400);
        echo json_encode(['error'=>'Vai trò không hợp lệ'], JSON_UNESCAPED_UNICODE);
        exit;
    }

//check live 
$email_safe = mysqli_real_escape_string($con, $email);
$check_sql = "SELECT ma_nguoi_dung FROM nguoi_dung WHERE email = '$email_safe' ";
$check_res = mysqli_query($con, $check_sql);

if(!$check_res)
    {
        http_response_code(500);
        echo json_encode(['error'=>'Lỗi'], JSON_UNESCAPED_UNICODE);
        exit;

    }
if(mysqli_num_rows($check_res) > 0)
    {
        http_response_code(400);
        echo json_encode(['error'=>'Email đã tồn tại'], JSON_UNESCAPED_UNICODE);
        exit;
    }

$ho_ten_safe = mysqli_real_escape_string($con, $ho_ten);
$vai_tro_safe = mysqli_real_escape_string($con, $vai_tro);
$mat_khau_hash = password_hash($mat_khau, PASSWORD_DEFAULT);
$mat_khau_safe = mysqli_real_escape_string($con, $mat_khau_hash);

$sql= "INSERT INTO nguoi_dung (ho_ten, email, mat_khau, vai_tro, trang_thai) VALUES ('$ho_ten_safe','$email_safe','$mat_khau_safe','$vai_tro_safe',0)";
$result = mysqli_query($con,$sql);
if(!$result)
    {
        http_response_code(500);
        echo json_encode(['error'=>'Lỗi khi thêm'], JSON_UNESCAPED_UNICODE);
        exit;

    }
echo json_encode([
    'success'=>true,
    'message'=>'Thêm người dùng thành công',
    'ma_nguoi_dung'=> mysqli_insert_id($con)
], JSON_UNESCAPED_UNICODE);