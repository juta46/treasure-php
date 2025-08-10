<?php 
include "connect.php";
session_start();
$id = $_SESSION["id"];
    $sql = "SELECT * FROM user WHERE id = '$id'";
    $result = mysqli_query($connect, $sql);
    $row = mysqli_fetch_array($result);
    if (!$_SESSION["id"]){
        Header ("Location: frm_login.php");
    }else
?>
<?php
include ("connect.php");
$name=$_POST['name'];
$price=$_POST['price'];
$total=$_POST['total'];
$detail=$_POST['detail'];
$id_cate=$_POST['id_cate'];

if (isset($_POST['upload'])){
    $filename = $_FILES["uploadfile"]["name"];
    $tempname = $_FILES["uploadfile"]["tmp_name"];
    $folder = "./img/".$filename;
}

$sql="INSERT INTO `product`(`name`, `price`, `total`, `detail`, `pic`, `id_cate`) 
VALUES ('$name','$price','$total','$detail','$filename','$id_cate')" ;

if(mysqli_query($connect,$sql)){ 
    echo"YaHOO"; 
    Header("Location:showproduct_admin.php");
} else{
    echo"ERROR".mysqli_error($connect);
}
mysqli_close($connect);
?>    