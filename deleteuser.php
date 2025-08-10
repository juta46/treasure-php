<?php
include "connect.php";

$user_id = $_POST['user_id'];

$sql = "DELETE FROM `user` WHERE id ='$user_id' ";

if(mysqli_query($connect,$sql)){
    echo "<script language=\"javascript\">";
    echo "alert ('ลบข้อมูลเรียบร้อย');  ";
    echo "window.location = 'showuser_admin.php';";
    echo "</script>";
        
}else{
    echo "Error:update failed". mysqli_error($connect);
}
mysqli_close($connect);
?>