<?php
    $con = mysqli_connect ("localhost", "root", "", "nhom13") ; 
    if (mysqli_connect_errno()) {
        echo "Không thể kể nối đến CSDL:" .mysql_connect_error($con);
    } else {
        echo "Kết nối thành công<br>"; 
    }
?>