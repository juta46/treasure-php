<?php session_start();
include "connect.php"; //ใช้ติดต่อฐานข้อมูล
if(!$_SESSION["id"]){     //ถ้าไม่ล๊อกอินจะเต้งกลับไป
    Header("location:frm_login.php");
}else{
if(isset($_SESSION['cartnumber'])){
    if(count($_SESSION["cartnumber"])!=0){
        foreach($_SESSION["cartnumber"] as $delcart){
            unset($_SESSION[$delcart]);
        }    
        unset($_SESSION["cartnumber"]);
    }
echo"<script>";
echo"alert('*** ยกเลิกสินค้าในตะกร้าเรียบร้อยแล้ว ***'); window.location='user_page.php?';</script>";
echo"</script>";
}
else{
    echo"<script>";
    echo"alert('*** ไม่มีสินค้าให้ยกเลิกในระบบ ***'); window.location=buy_chkcart_user.php?';</script>";
    echo"</script>";
}
}
?> 