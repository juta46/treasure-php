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
    $ID = $_GET['ID'];
    $sql="SELECT*FROM category WHERE id_cate ='$ID' ";
    $result = mysqli_query($connect,$sql);
    $row=mysqli_fetch_array($result);
?> 
<form action="deletecategory.php" method="post">
    <input type="hidden" name="ID" id="ID" class="form-control" 
    value="<?php echo"$row[id_cate]";?>"/>

        <h3 class="text-center">แก้ไข</h3>
        <div class="container col-md-3">
            <label for="id">รหัสประเภทสินค้า</label>
            <div class="col-sm-10">
                <input type="text" name="id" id="id" class="form-control" disabled="disabled"
                value="<?php echo"$row[id]";?>"/>
            </div>
            <label for="name">ชื่อประเภทสินค้า</label>
                <div class="col-sm-10">
                <input type="name" name="name" id="name" class="form-control"  disabled="disabled"
                value="<?php echo"$row[name]";?>"/>
            </div>
            <button type="submit" class="btn btn-warning mx-2 my-2">OK</button>
            <a href="showcategory_admin.php" class="btn btn-danger mx-2 my-2">CANCEL</a>
            <!-- <button type="cancel" class="btn btn-danger mx-2 my-2">CANCEL</button> -->
        </div>
</form>
</body>
</html>