<?php
include "connect.php";

$ID = $_POST['ID'];
$id = $_POST['id'];
$name = $_POST['name'];

$sql = "UPDATE `category` 
SET `id`='$id',`name`='$name' 
WHERE id_cate ='$ID' ";

if(mysqli_query($connect,$sql)){
    echo "<script language=\"javascript\">";
    echo "alert ('เเก้ไขข้อมูลเรียบร้อย');  ";
    echo "window.location = 'showcategory_admin.php';";
    echo "</script>";
        
}else{
    echo "Error:update failed". mysqli_error($connect);
}
mysqli_close($connect);
?> 