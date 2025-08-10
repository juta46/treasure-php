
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
?><!DOCTYPE html>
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
    $user_id = $_GET['user_id'];
    $sql="SELECT*FROM user WHERE id ='$user_id' ";
    $result = mysqli_query($connect,$sql);
    $row=mysqli_fetch_array($result);
?>                 
<form action="edituser.php" method="post">

<input type="hidden" name="user_id" id="user_id" class="form-control" 
    value="<?php echo"$row[id]";?>"/>


    <h3 class="text-center">แก้ไข้ข้อมูลสมาชิก</h3>
    <div class="container col-md-3">

        <div class="mb-3 row">
            <label for="firstname">Firstname</label>
            <div class="col-sm-10">
                <input type="text" name="firstname" id="firstname" class="form-control" 
                value="<?php echo"$row[firstname]";?>"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="lastname">Lastname </label>
            <div class="col-sm-10">
                <input type="text" name="lastname" id="lastname" class="form-control"
                value="<?php echo"$row[lastname]";?>"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="user">user</label>
            <div class="col-sm-10">
                <input type="text" name="user" id="user" class="form-control" 
                value="<?php echo"$row[user]";?>"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="password">Password</label>
            <div class="col-sm-10">
                <input type="password" name="password" id="password" class="form-control" 
                value="<?php echo"$row[password]";?>"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="phone">Phone</label>
            <div class="col-sm-10">
            <input type="text" name="phone" id="phone" class="form-control"
            value="<?php echo"$row[phone]";?>"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="email">E-mail</label>
            <div class="col-sm-10">
            <input type="text" name="email" id="email" class="form-control"
            value="<?php echo"$row[email]";?>"/>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="address">Address</label>
            <div class="col-sm-10">
            <input type="text" name="address" id="address" class="form-control"
            value="<?php echo"$row[address]";?>"/>
            </div>
        </div>
        <button type="submit" name="upload" class="btn btn-warning mx-2 my-2">OK</button>
        <a href="showuser_admin.php" class="btn btn-danger mx-2 my-2">CANCEL</a>
    </div>
    </form>
</body>
</html>