<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
header('Content-Type: application/json; charset=utf-8');
//chua login
if(empty($_SESSION['user']))
{
    http_response_code(401);
    echo json_encode(['error'=> 'chưa đăng nhập']);
    exit;
}
//tk user bi ban
if(!empty($_SESSION['user']['trang_thai']) &&  $_SESSION['user']['trang_thai']==1)
{
    http_response_code(403);
    echo json_encode(['error'=>'tài khoản này bị khóa']);
    exit;
}   

if(($_SESSION['user']['vai_tro'] ?? '') !=='admin')
    {
        http_response_code(403);
        echo json_encode(['error'=> 'Không có quyền truy cập'], JSON_UNESCAPED_UNICODE);
        exit;
    }

