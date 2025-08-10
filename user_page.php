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
<?php include "nav._user.php"?>
<div class="container">
        <div class="row">
        <?php
            include "connect.php";
            $Keywoed = null;
            if(isset($_POST["Keywoed"])){
                $Keywoed = $_POST["Keywoed"];
            }
            $sql = "SELECT * FROM product
            WHERE product.pname LIKE '%".$Keywoed."%'";
            $result = mysqli_query($connect,$sql); //เก็บผลลับไว้
        ?>  
       <h1>PRODUCE</h1> 
        <?php foreach( $result as $row) {?>
            <div class="card mx-3 my-3" style="width: 18rem;">
                <img src="img/<?=$row['pic'];?>" class="card-img-top " alt="...">
                <div class="card-body">
                    <h5 class="card-title">ชื่อสินค้า<?=$row['pname'];?></h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">ราคา  :  <?= number_format($row['price'],2);?>บาท</li>
                    <li class="list-group-item">จำนวนสินค้า  :  <?=$row['total'];?></li>
                    <li class="list-group-item text-truncate">รายละเอียดสินค้า  :  <?=$row['detail'];?></li>
                </ul>
                <div class="card-body">
                    <a href="<?php echo "product_detail.php?cartid=$row[pro_id]";?>" class="btn btn-outline-secondary btn-sm">รายละเอียดสินค้า</a>
                    <a href="<?php echo "buy_chkcart_user.php?cartid=$row[pro_id]";?>" class="btn btn-outline-success  btn-sm" > สั่งซื้อสินค้า </a>
                </div>
            </div>
            <?php
            }
            ?>     
        </div>
    </div>
    <?php include "footer.php"?>
</body>
</html>