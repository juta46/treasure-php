<?php 
include "nav_admin.php";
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
<body> 
<?php  
  $sale_date = null;
if(isset($_POST["sale_date"])){
  $sale_date = $_POST["sale_date"];
} 
include "connect.php";
  $sql = "SELECT distinct bill_detail.bill_id,bill_detail.de_num,
  bill_detail.pro_id,bill_detail.de_total,
  bill.bill_id, bill.id,bill.total,bill.time,
  product.pro_id,product.pname,product.price,user.id,user.firstname,user.user 
  FROM user,bill,bill_detail,product 
  where bill.bill_id=bill_detail.bill_id 
  and product.pro_id = bill_detail.pro_id 
  and bill.id=user.id and bill.time LIKE '%".$sale_date."%'";
  $result = mysqli_query($connect,$sql); 
  $Num_Rows = mysqli_num_rows($result);
?>
  <div class="container">
  <form action="reportsale.php" method="POST" >
  <br>
  <div class="mb-3 row">
  <label>วันที่ต้องการตรวจสอบ</label><br>
  <div class="input-group" style="width: 70rem;">
  <input  name="sale_date" id="sale_date" class="form-control input-lg" 
  type="date" value="<?= date("Y-m-d")?>">
  <span class="input-group-btn">
  <button class="btn btn-info" type="submit">ตรวจสอบ</button>
  </span>              
  </div>   
  </div>  
  <div class="container">
  <table class="table table-striped table-hover">
    <thead class="table-danger">
      <tr>
        <th scope="col">ใบเสร็จเลขที่</th>
        <th scope="col">วันที่ซื้อ</th>
        <th scope="col">ชื่อลูกค้า</th>
        <th scope="col">รายการสินค้า</th>
        <th scope="col">ราคาสินค้า</th>
        <th scope="col">รวมจำนวนสั่งซื้อ</th>
        <th scope="col">ราคารวม/รายการ</th>
        
      </tr>
    </thead>
    <tbody >
<?php
$total=0;
if ($result->num_rows > 0) {
while($row = $result->fetch_assoc()) {
echo "<tr>";
echo "<td>" .$row["bill_id"]. "</td>";
echo "<td>" . substr($row["time"],8,2)."-".substr($row["time"],5,2)."-".substr($row["time"],0,4)."</td>";
echo "<td>" . $row["firstname"]. "</td>";
echo "<td>" . $row["pname"]. "</td>";
echo "<td>" . $row["price"]. "</td>";
echo "<td>" . $row["de_num"]. "</td>";
echo "<td>" . $row["de_total"]. "</td>";
$total += ($row["de_total"]);
echo "</tr>";
}
  }
    $connect->close();
        ?> 
</tbody>
</table>
    ยอดรวมทั้งหมด <?= $Num_Rows;?> รายการ
    <label><?php echo "รวมยอดสั่งซื้อทั้งสิ้น: "?><?php echo $total;?><?php echo "บาท"?></label> <br>
</div>
</div> 
</form>
</body>
</html>