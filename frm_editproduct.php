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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TREASURE SHOP</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oxanium:wght@600&display=swap" rel="stylesheet">
    
    <style>
        body{
            font-family: 'Oxanium', cursive;
        }
    </style>
</head>
<body>
<?php include "nav_admin.php"?>
<?php 
    include "connect.php" ; 
    $id_product = $_GET['id_product'];
    $sql="SELECT*FROM product WHERE pro_id ='$id_product' ";
    $result = mysqli_query($connect,$sql);
    $row=mysqli_fetch_array($result);
?> 
<form action="editproduct.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id_product" id="id_product" class="form-control" 
    value="<?php echo"$row[pro_id]";?>"/>

        <h3 class="text-center">แก้ไข</h3>
        <div class="container col-md-3">
            <div class="mb-3 row">
                <label for="name">ชื่อสินค้า</label>
                <input type="text" name="name" id="name" class="form-control"
                value="<?php echo"$row[name]";?>"/>
            </div>
            <div class="mb-3 row">
                <label for="price">ราคาสินค้า</label>
                <input type="name" name="price" id="price" class="form-control"
                value="<?php echo"$row[price]";?>"/>
            </div>
            <div class="mb-3 row">
                <label for="total">จำนวนสินค้า</label>
                <input type="text" name="total" id="total" class="form-control"
                value="<?php echo"$row[total]";?>"/>
            </div>
            <div class="mb-3 row">
                <label for="detail">รายละเอียดสินค้า</label>
                <input type="text" name="detail" id="detail" class="form-control"
                value="<?php echo"$row[detail]";?>"/>
            </div>
            <div class="mb-3 row">
                <label for="formfile">รูปภาพสินค้า</label>
                <input type="file" name="uploadfile" id="uploadfile" class="form-control"/>
            </div>
            <label>ประเภทสินค้า</label>
            <select name="id_cate" id="id_cate" class="form-control">
                <?php
                include "connect.php";
                $sql = "select * from category" ;
                $result = mysqli_query($connect,$sql);
                while($row = mysqli_fetch_array($result)){
                echo"<option value=$row[id_cate]>$row[name]</option>";
                }
                ?>
            </select>
            <button type="submit" name="upload" class="btn btn-warning mx-2 my-2">OK</button>
            <a href="showproduct_admin.php" class="btn btn-danger mx-2 my-2">CANCEL</a>
        </div>
</form>
</body>
</html>