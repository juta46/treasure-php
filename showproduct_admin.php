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
    include "connect.php";
    $sql = "SELECT * FROM product" ;
    $result = mysqli_query($connect,$sql); //เก็บผลลับไว้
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
<br>
<div class="container">
<div class="d-grid gap-2 d-md-flex justify-content-md-end ">
<a href="frm_product.php"><button class="btn btn-outline-success me-md-2" type="button">เพิ่มข้อมูล</button></a>
</div><br>
<table class="table table-success table-striped">
  <thead> 
    <tr>
      <th scope="col">รหัสสินค้า</th>
      <th scope="col">ชื่อสินค้า</th>
      <th scope="col">ราคาสินค้า</th>
      <th scope="col">รายละเอียดสินค้า</th>
      <th scope="col">จำนวนสินค้า</th>
      <th scope="col">รูปภาพ</th>
      <th scope="col">แก้ไข</th>
      <th scope="col">ลบ</th>
      
    </tr>
  </thead>
  <tbody>
    <?php while($row=  mysqli_fetch_array($result )){?>
    <tr>
      <td><?php echo "$row[pro_id]";?></td>
      <td><?php echo "$row[pname]";?></td>
      <td><?php echo "$row[price]";?></td>
      <td><?php echo "$row[detail]";?></td>
      <td><?php echo "$row[total]";?></td>
      <td><img src="img/<?php echo $row["pic"];?>" width= "80px" ></td>
      <td><?php echo "<a href=\"frm_editproduct.php?id_product=$row[pro_id]\">";?><button class="btn btn-outline-success me-md-2" type="button">แก้ไข</button><?php echo"</a>";?></td>
      <td><?php echo "<a href=\"frm_deleteproduct.php?id_product=$row[pro_id]\">";?><button class="btn btn-outline-danger me-md-2" type="button">ลบ</button><?php echo"</a>";?></td>
    </tr>
        <?php
        }
        mysqli_close($connect);
        ?>
  </tbody>
</table>
</div>
</body>
</html>
