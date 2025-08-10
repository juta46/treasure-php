<?php session_start();
include "connect.php";
if (!$_SESSION["id"]){
    Header("Location: frm_login.php");
  }else{
$sale_total=$_GET['sale_total'];
$id=$_SESSION["id"];
$vat=$sale_total+($sale_total*7/100);
$sql="INSERT INTO `bill`(`id`, `total`, `dis`, `vat`) 
VALUES ('$id','$sale_total','0','$vat')";
mysqli_query($connect,$sql);
$sale_id=mysqli_insert_id($connect);
  }
	
	if(isset($_SESSION['cartnumber'])){	
		foreach($_SESSION['cartnumber'] as $rowcount){
			$pro_id=$_SESSION[$rowcount][0];
			$quantity=$_SESSION[$rowcount][1];
			$price=$_SESSION[$rowcount][2];
			$sql1="select * from product where pro_id=".$pro_id."";
			$result1=mysqli_query($connect,$sql1) or die("1.ERROR").mysqli_error();
			$rs1=mysqli_fetch_array($result1);
										
			$total=$quantity*$rs1['price'];
			$sql2="INSERT INTO `bill_detail`(`bill_id`, `pro_id`, `de_total`, `de_num`) 
			VALUES ('$sale_id','$pro_id','$total','$quantity')";
			mysqli_query($connect,$sql2) or die("2.ERROR").mysqli_error();

			$sql3="select * from product where pro_id='$pro_id'";
			$result3=mysqli_query($connect,$sql3) or die ("3.ERROR").mysqli_error();
			$rs3=mysqli_fetch_array($result3);
			$total="$rs3[total]"-$quantity;

			$sql4="update product set total='$total' where pro_id='$pro_id'";
			mysqli_query($connect,$sql4) or die("4.ERROR").mysqli_error();
		}

	mysqli_close($connect);
	foreach($_SESSION["cartnumber"] as $delcart){
		unset($_SESSION[$delcart]);
	}
	unset($_SESSION['cartnumber']);
	}
echo "<script language=\"javascript\">";
echo "alert('การซื้อเสร็จเรียบร้อยแล้ว');";
echo "window.location = 'user_page.php';";
echo "</script>";
?>


