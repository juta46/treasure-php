<?php
include ("connect.php");
$firstname=$_POST['firstname']; //ตัวหลังใช้เก็บ
$lastname=$_POST['lastname'];
$password=$_POST['password'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$address=$_POST['address'];
$status="u";
$user=$_POST['user'];

$sql = "INSERT INTO `user`( `firstname`, `lastname`, `password`, `phone`, `email`, `address`, `status`,`user`) 
VALUES ('$firstname','$lastname','$password','$phone','$email','$address','$status','$user')" ;

//if   ถ้าใช้คำสั่งประมวลผล(mysql_query) ติดต่อฐานข้อมูล sql ให้แสดงข้อความ
//else ถ้าใช้คำสั่งประมวลผล(mysql_query) ติดต่อฐานข้อมูล sql ให้แสดงข้อความ

if(mysqli_query($connect,$sql)){ 
    echo"YaHOO"; 
    Header("Location:frm_login.php");
} else{
    echo"ERROR".mysqli_error($connect);
}

//ปิดการเชื่อมต่อกับฐานข้อมูล

mysqli_close($connect);
?>