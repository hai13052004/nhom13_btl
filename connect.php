<?php
    $host= 'localhost';
    $db= 'quan_ly_tai_lieu';
    $user='root';
    $pass= '';
    
$con = mysqli_connect("localhost", "root", "", "quan_ly_tai_lieu");
if(mysqli_connect_errno()){
    echo "không thể kết nối đến csdl: ".mysqli_connect_error();
    exit;
}
mysqli_set_charset($con, "utf8mb4");