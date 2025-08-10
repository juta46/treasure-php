<?php
include "connect.php"; 

$id_product = $_POST['id_product'];

$sql = "DELETE FROM `product`
WHERE pro_id ='$id_product' ";

if(mysqli_query($connect,$sql)){
    echo "<script language=\"javascript\">";
    echo "alert ('ลบข้อมูลเรียบร้อย');  ";
    echo "window.location = 'showproduct_admin.php';";
    echo "</script>";
        
}else{
    echo "Error:update failed". mysqli_error($connect);
}
mysqli_close($connect);
?>