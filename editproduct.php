<?php
include "connect.php";

$id_product = $_POST['id_product'];
$pname = $_POST['pname'];
$price = $_POST['price'];
$detail = $_POST['detail'];
$total = $_POST['total'];

if (isset($_POST['upload'])){
    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "./img/".$filename;
}

$sql = "UPDATE `product` 
SET `pname`='$pname',`price`='$price',`total`='$total',`detail`='$detail',`pic`='$filename'
WHERE pro_id ='$id_product' ";

if(mysqli_query($connect,$sql)){
    echo "<script language=\"javascript\">";
    echo "alert ('เเก้ไขข้อมูลเรียบร้อย'); ";
    echo "window.location = 'showproduct_admin.php';";
    echo "</script>";
   
}else{
    echo "Error:update failed". mysqli_error($connect);
}
mysqli_close($connect);
?> 