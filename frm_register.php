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
<body><?php include "nav_index.php"?>  
<!-- REGISTER -->
<br> 
<form action="register_process.php" method="post">
    <h3 class="text-center">สมัครสมาชิก</h3><br>
  <div class="container col-md-4">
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
    <div class = "d-grid gap-2 d-md-flex justify-content-md-end">
        <button type="submit" class="btn btn-warning mx-2 my-2">OK</button>
        <a href="frm_register.php" class="btn btn-danger mx-2 my-2">CANCEL</a>
    </div>
    </div>
    </form>
    <br><br><br><br>
</body>
</html>