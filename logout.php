<?php
session_start();
session_destroy(); //ล้างข้อมูลหน้าlogin
header("Location:index.php"); //กลับไปหน้าindex
?>