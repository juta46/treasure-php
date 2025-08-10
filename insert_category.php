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
$id=$_POST['id'];
$name=$_POST['name'];

$sql="INSERT INTO `category`(`id`,`name`)VALUES ('$id','$name')" ;

if(mysqli_query($connect,$sql)){ 
    echo"YaHOO"; 
    Header("Location:showcategory_admin.php");
} else{
    echo"ERROR".mysqli_error($connect);
}
mysqli_close($connect);
?>
 