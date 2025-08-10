<?php
include "connect.php";

$ID = $_POST['ID'];

$sql = "DELETE FROM `category` WHERE id_cate ='$ID' ";


if(mysqli_query($connect,$sql)){
    echo "<script language=\"javascript\">";
    echo "alert ('ลบข้อมูลเรียบร้อย');  ";
    echo "window.location = 'showcategory_admin.php';";
    echo "</script>";
        
}else{
    echo "Error:update failed". mysqli_error($connect);
}
mysqli_close($connect);
?> 