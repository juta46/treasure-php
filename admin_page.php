<?php session_start();
include "connect.php";
$sql = "SELECT * FROM user" ;
$result = mysqli_query($connect,$sql);
if(!$_SESSION["userid"]){ 
    Header("Location:frm_login.php");
} else {?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.min.js"></script>
    <title>juta</title>
</head>
<body> 
<?php include "nav_admin.php"?>
<?php
    mysqli_close($connect);}
?>


<!-- SLIDE -->
<div id="carouselExampleCaptions" class="carousel slide container" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="img/13.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/11.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="img/12.jpg" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div><br>
    <!--MV Hello-->
    <div class="container">
        <h5 class="text-center">TREASURE is a South Korean boy group owned by YG Entertainment</h5><br>
        <div class="row">
            <div class="col">
                <a href="https://youtu.be/aPd9exmH17o"><img src="P/mv.png" width="550" height="300"></a>
            </div>
            <div class="col">
                <a href="https://youtu.be/aPd9exmH17o" class="nav-link text-dark" >
                    <p class="h4 mt-5">THE NEW ALBUM</p>
                    <p class="h5">Music video : HELLO</p>
                    <p class="h5">2nd Mini Album</p>
                    <p class="h5">The SECOND STEP : Chapter Two</p>
                </a><hr>
            </div>
        </div>
    </div><br>
    <!--MV Jikjin-->
    <div class="container">
        <div class="row">
            <div class="col">
                <a href="https://youtu.be/ZJaKdBBzUYk" class="nav-link text-dark" >
                    <p class="h4 mt-5">PAST ALBUM</p>
                    <p class="h5">Music video : JIKJIN</p>
                    <p class="h5">1st Mini Album</p>
                    <p class="h5">THE SECOND STEP : Chapter One</p>
                </a><hr>
            </div>
            <div class="col">
                <a href="https://youtu.be/ZJaKdBBzUYk"><img src="P/jikjin.png" width="550" height="300"></a>
            </div>
        </div>
    </div>
    <footer class="bg-light" >
    <div class="container mt-3 p-3 ">
        <div class="row">
            <div class="col">
                <p class="h4">About us</p>
                <p>YGSelect official distributor in Thailand </p>
            </div>
            <div class="col">
                <p class="h4">Get to know us</p>
                <p>
                    <a href="https://www.ygselectth.com/en/store/about" class="nav-link text-dark">Store details</a>
                    <a href="https://www.ygselectth.com/en/store/description" class="nav-link text-dark"> How to buy</a>
                    <a href="https://www.ygselectth.com/en/login" class="nav-link text-dark"> Notify payment</a>
                    <a href="https://www.ygselectth.com/en/store/customer-review" class="nav-link text-dark"> Check customer feedback</a>
                    <a href="https://www.ygselectth.com/en/store/privacy-policy" class="nav-link text-dark">  Privacy policies</a>
                </p>
            </div>
             <div class="col">
                <p class="h4">Store address</p>
                <p>YG SELECT TH</p>
                <p>213 Lat Phrao 53 (Chokchai 4) Saphansong, Wang Thonglang, Bangkok Thailand 10310</p>
                <p>0925992900</p>
            </div>
            <div class="col">
                <p  class="h5"> Modify by : <a href="https://instagram.com/ost.yoj?igshid=ZDdkNTZiNTM=" class="link-dark"> Jutathip Ausa </a></p>
            </div>
        </div>
    </div>
</footer>
<footer class="bg-dark text-light text-center">
    <div class="row"> 
        <div class="col">
            <h>Copyright &copy; compter official 2023</h>
        </div>
    </div>
</footer>