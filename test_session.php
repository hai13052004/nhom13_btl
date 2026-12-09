<?php 
session_start();

$_SESSION['user'] = [
    'ma_nguoi_dung' => 9, 
    'vai_tro' => 'admin', 
    'trang_thai'=> 0];
echo "Đã gán session test";

// $_SESSION['user'] = [
//     'ma_nguoi_dung' => $row['ma_nguoi_dung'],
//     'ho_ten'        => $row['ho_ten'],
//     'vai_tro'       => $row['vai_tro'],
//     'trang_thai'    => $row['trang_thai']
// ];