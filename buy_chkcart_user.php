<?php session_start();?>
<?php
include "connect.php";
$cartid=$_GET['cartid'];
if (!$_SESSION["id"]){
    Header ("Location:login.php");
 }else{
if(isset($cartid)){
   if(!isset($_SESSION["cartcount"])) {
    $_SESSION["cartcount"]=0;
   } 
   $_SESSION["cartcount"]++;
   $cartcount=$_SESSION["cartcount"];
   $citemcount="cart$cartcount";
   $cartstatus="";
   $sql="select * from product where pro_id='$cartid'";
   $result=mysqli_query($connect,$sql);
   $rs=mysqli_fetch_array($result);
   if(isset($_SESSION["cartnumber"])){
   if(count($_SESSION["cartnumber"])!=0){
    foreach($_SESSION["cartnumber"] as $reccart){
    if($_SESSION[$reccart][0]==$cartid){ //หากสินค้าซ้ำกับของเดิม โดยตรวจสอบจาก id สินค้า
        $_SESSION[$reccart][1]++;//เพิ่มจำนวนสินค้า  
        $cartstatus="double";//เปลี่ยนสถานะ

    }
    }
   }
   }
   if($cartstatus==""){//แสดงเป็นค่าว่าง แสดงว่าสินค้าไม่ซ้ำกับของเดิม
    $_SESSION[$citemcount][0]=$cartid; /*ประกาศ SESSION ชื่อเดียวกันกับ citemcount และกำหนดเป็น array 0 จะเก็บเป็นcartid ที่ส่งมา */
    $_SESSION[$citemcount][1]=1; /*ประกาศ SESSION ชื่อเดียวกันกับ citemcount และกำหนดเป็น array  โดยลำดับ 1 จะเก็บเป็น 1 ที่ส่งมา */
    $_SESSION[$citemcount][2]="$rs[pro_id]";/*ประกาศ SESSION ชื่อเดียวกันกับ citemcount และกำหนดเป็น array  โดยลำดับ 2 จะเก็บเป็น ราคา  */
    $_SESSION["cartnumber"][$cartcount]=$citemcount;/*ประกาศตัวแปล SESSION ชื่อเดียวกันกับ cartnumber เก็บตำแหน่งของแต่ละรายการของสินค้า */
   }
}    
echo"<script> window.location='buy_showcart_user.php';</script>";
?>
<?php }?>