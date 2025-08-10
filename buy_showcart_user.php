<?php session_start();?>
<?php
include "connect.php";
$sql = "SELECT * FROM product";
$result = mysqli_query($connect,$sql);
$rs=mysqli_fetch_array($result);
$totalamount=0;
$totalprice=0;

if (!$_SESSION["id"]){
    Header("Location:frm.login.php");
}else{
include "nav._user.php"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.min.js"></script>
    <title>User Page</title>
</head>
<body>
<div class="container">
<?php
if(isset($_SESSION["cartnumber"])){
?>
<table class="table">
  <thead>
    <tr>
      <th scope="col"></th>
      <th scope="col">ลำดับ</th>
      <th scope="col">ชื่อสินค้า</th>
      <th scope="col">ราคา/หน่วย</th>
      <th scope="col">จำนวน</th>
      <th scope="col">รวมเงิน</th>
      <th scope="col"></th>
    </tr>
<?php
}
?>
</thead>
<?php 
if(isset($_SESSION["cartnumber"])){ 
?>
<form action="buy_editcart_user.php" id="form1" name="form1" method="post">
<?php foreach($_SESSION['cartnumber'] as $rowcount){
$sql1="select * from product where pro_id=".$_SESSION[$rowcount][0]."";
$result1=mysqli_query($connect,$sql1) or die("5.").mysqli_error();
$rs1=mysqli_fetch_array($result1);
if("$rs1[total]"<1){
    echo"<script>";
    echo"alert('ขออภัย"."$rs1[pname]"."หมดแล้ว');
    window.location='buy_editcart_user.php?recdel=".$rowcount."';";
    echo"</script>";
    exit(); } else
if($_SESSION[$rowcount][1] > "$rs1[total]"){
    echo"<script>";
    echo"alert('สินค้า"."$rs1[pname]"."คงเหลือไม่พอ');";
    echo"</script>";
    $_SESSION[$rowcount][1 ]> "$rs1[total]";
}
?>
<tbody>
    <tr>
      <th scope="row"></th> 
      <input type="hidden" name="cartrows[]" id="cartrows[]" value="<?php echo"$rowcount";?>"/>
      <input type="hidden" name="pd_id[]" id="pd_id[]" value="<?php echo"$rs1[pro_id]";?>"/>
      <td><?php echo "$rs1[pro_id]";?></td>
      <td><?php echo "$rs1[pname]";?></td>
      <td><?php echo "$rs1[price]";?></td>
<td >
      <input class="form-control"name="pd_amount[]" type="text" id="pd_amount[]"
      value="<?php echo $_SESSION[$rowcount][1];?>" onKeyUp="if(isNaN(this.value))
      { alert('กรุณากรอกตัวเลข'); this.value='';}" />
      </td>
      <td >
      <div><?php echo number_format($totalpriceamount=$rs1['price']*$_SESSION[$rowcount][1],2,".",",")?></div>  
      </td>
      <td><a href="buy_editcart_user.php?recdel=<?php echo"$rowcount";?>"><button type="button" class="btn btn-outline-danger">ลบ</button></a></td>
    </tr></tbody>
<?php
$totalamount+=$_SESSION[$rowcount][1];
$totalprice+=$totalpriceamount;
}?>
<tr class="table-dark">
    <td>&nbsp;</td>
    <td>&nbsp;</td> 
    <td colspan="2"><div>รวมเงินทั้งสิ้น</div></td>
    <td></td>
    <td ><div><?php echo number_format($totalprice,2,".",",")?></div></td>
    <td><input type="submit" class="btn btn-outline-warning me-md-2" name="bt_edit" id="bt_edit" value="Update"/></td>
</tr>
</form>
        <?php }else{ ?>
            <br>
            <h1 class="text-center">ขณะนี้ยังไม่มีสินค้าในตะกร้า</h1>
            
<div class="d-grid gap-2 d-md-flex justify-content-md-end ">
<a href="user_page.php"><button class="btn btn-outline-success me-md-2" type="button">เลือกซื้อสินค้า</button></a>
</div><br>
        <?php } ?>    
</table>
<?php
        if(isset($_SESSION["cartnumber"])){ ?>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end ">    
            <?php  echo "<a class=\"btn btn-outline-info\" href=\"user_page.php\">เลือกซื้อสินค้าเพิ่มเติม</a>"; ?>
            <a href="buy_complete_orderuser.php?<?php echo "sale_total=$totalprice";?>"
                
            OnClick="return chkconfirm();"><button type="button" class="btn btn-outline-success">ยืนยันการสั่งซื้อสินค้า</button></a>
            <a href="buy_cleacartuser.php"
            OnClick="return chkdel();"><button type="button" class="btn btn-outline-danger">ยกเลิกการซื้อสินค้าทั้งหมด</button></a><br/></p>
        </div><br>    
        <?php } ?>
</div><br><br><br><br><br><br><br><br><br><br><br>
<?php include "footer.php"?>
</body>
</html>
<?php }?>
<script language="JavaScript">
    function chkdel(){if(confirm('คุณต้องการยกเลิกรายสินค้าทั้งหมดใช่หรือไม่')){
        return true; }else{
        return false;    
    }}
    function chkconfirm(){if(confirm('คุณต้องการยืนยันรายสินค้าทั้งหมดใช่หรือไม่')){
        return true; }else{
        return false;
    }}
    </script>