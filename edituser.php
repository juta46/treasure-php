<?php
include "connect.php";

$user_id = $_POST['user_id'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$user = $_POST['user'];

$sql = "UPDATE `user` 
SET `firstname`='$firstname',`lastname`='$lastname'
,`password`='$password',`phone`='$phone' ,`email`='$email' ,`address`='$address' 
,`user`='$user'WHERE id ='$user_id' ";

if(mysqli_query($connect,$sql)){
    echo "<script language=\"javascript\">";
    echo "alert ('เเก้ไขข้อมูลเรียบร้อย');  ";
    echo "window.location = 'showuser_admin.php';";
    echo "</script>";
        
}else{
    echo "Error:update failed". mysqli_error($connect);
}
mysqli_close($connect);
?>                                                                                                 