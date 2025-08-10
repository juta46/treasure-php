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
    <!--navber-->
    <nav class="navbar navbar-expand-lg navbar-dark ">
        <div class="container">  
            <a class="navbar-brand text-h1 text-dark" href="mane.user.php">
                <img src="img\nnnn.jpg" height="40" width="40">&nbsp;&nbsp;TREASURE SHOP
            </a>
            <button class="navbar-toggler bg-dark" type="button" data-bs-toggle="collapse" data-bs-target="#n1" aria-controls="n1" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="n1">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                        <a class="nav-link text-dark" href="user_page.php">สินค้า</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="buy_showcart_user.php">ตะกร้า</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark " aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#c"> ติดต่อเรา </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link text-dark" href="logout.php">ออกจากระบบ</a>
                    </li>
                    <li class="nav-item">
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
                        <form action="user_page.php" method="post">
                            <div class="input-group" style="width:10rem;">
                                <input type="text" name="Keywoed" id="Keywoed" class="form-control input-lg "
                                value="<?php echo $Keywoed;?>">
                                <span class="input-group-btn">                                                   
                                    <button class="btn btn-info" type="submit"><i class="bi bi-search"></i></button>
                                </span>
                            </div>
                        </form> 
                    </li>
                </ul> 
            </div> 
        </div>
    </nav><br>
    
<!-- ติดต่อเรา -->
<form action="login.php" method="post">
<div class="modal fade" id="c" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="mt-2">ติดต่อสอบถาม</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div><br>
                <div class="form-floating mb-3 mx-2">
                    <input type="text" class="form-control" id="n" placeholder="ชื่อ-นามสกุล">
                    <label for="n">ชื่อ-นามสกุล</label>
                </div>
                <div class="form-floating mb-3 mx-2">
                    <input type="text" class="form-control" id="p" placeholder="เบอร์ติดต่อ">
                    <label for="p">เบอร์ติดต่อ</label>
                </div>
                <div class="form-floating mb-3 mx-2">
                    <input type="password" class="form-control" id="password" placeholder="เลือกสาขา">
                    <label for="password">เลือกสาขา</label>
                </div>
                <div class="form-floating mb-3 mx-2">
                    <input type="password" class="form-control" id="password" placeholder="สอบถามเกี่ยวกับ">
                    <label for="password">สอบถามเกี่ยวกับ</label>
                </div>
                <button class="btn btn-outline-warning mb-3 mx-auto" >
                    <a class="nav-link text-dark" aria-current="page" href="#" data-bs-toggle="modal" data-bs-target="#a"> สมัครสมาชิก </a>
                </button>
                <div id="LOGIN" class="carousel slide" data-bs-touch="false" data-bs-interval="false">
                    <div class="modal-footer">
                        <button class="btn btn-outline-success" type="submit">OK</button>
                        <a href="user_page.php" class="btn btn-danger mx-2 my-2">CANCEL</a>
                    </div>
                </div>
            </div>  
        </div>    
    </div>
</div>
</form>
   <!-- สมัครสมาชิก -->
   <form action="register.php" method="post">
<div class="modal fade" id="a" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="mt-2">REGISTER</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div><br>
            <div class="form-floating mb-3 mx-2">
        <input type="text" name="firstname" id="firstname" class="form-control" placeholder="ชื่อจริง">
        <label for="firstname">Firstname</label> 
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="lastname" id="lastname" class="form-control" placeholder="นามสกุล">
        <label for="lastname">Lastname </label>
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="phone" id="phone" class="form-control" placeholder="เบอร์ติดต่อ">
        <label for="phone">Phone</label>
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="email" id="email" class="form-control" placeholder="E-mail">
        <label for="email">E-mail</label>
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="address" id="address" class="form-control" placeholder="ที่อยู่">
        <label for="address">Address</label>
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="text" name="user" id="user" class="form-control" placeholder="ชื่อผู้ใช้">
        <label for="user">User</label>
    </div>
    <div class="form-floating mb-3 mx-2">
        <input type="password" name="password" id="password" class="form-control" placeholder="รหัสผ่าน">
        <label for="password">Password</label>
    </div>
                <div id="A" class="carousel slide" data-bs-touch="false" data-bs-interval="false">
                    <div class="modal-footer">
                        <button class="btn btn-outline-success" type="submit">OK</button>
                        <a href="user_page.php" class="btn btn-danger mx-2 my-2">CANCEL</a>
                    </div>
                </div>
        </div>    
    </div>
</div>
</form>
</body>
</html>