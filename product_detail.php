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
<?php
 include "connect.php";
 include "nav._user.php";
$cartid=$_GET['cartid'];
$sql="SELECT * FROM product WHERE pro_id='$cartid'";
$result = mysqli_query($connect,$sql);
$row = mysqli_fetch_array($result);
?>

<form action = "buy_chkcart_user.php" method="post" enctype="multipart/form-data">

<div class="container col-6 mx-auto">

    <input type="hidden" name="cartid" id="cartid" class="form-control"
    value ="<?php echo"$row[pro_id]"; ?>"/>

    <div class="container">
    <br>
    <img src="img/<?= $row['pic'];?>" class="card-img-top  w-100" height="550 ">
    </div>
    <br><br>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="name" id="name"value ="<?php echo"$row[pname]"; ?>"disabled="disabled"
        class="form-control" > 
        <label for="name">ชื่อสินค้า: </label>
    </div>  
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="price" id="price"value ="<?php echo"$row[price]"; ?>"disabled="disabled"
        class="form-control" >
        <label for="price">ราคาสินค้า: </label>
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="total" id="total"value ="<?php echo"$row[total]"; ?>"disabled="disabled"
        class="form-control" >
        <label for="total">จำนวนสินค้า: </label>
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="detail" id="detail"value ="<?php echo"$row[detail]"; ?>"disabled="disabled"
        class="form-control" >
        <label for="detail">รายละเอียดสินค้า: </label>
    </div>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end ">
    <a href="<?php echo"buy_chkcart_user.php?cartid=$row[pro_id]";?>" class="btn btn-outline-danger me-md-2 ">สั่งซื้อสินค้า</a>
    </div>  
    <br><br><br><br>
</div>
</form>
</body>
</html>
</body>
</html>