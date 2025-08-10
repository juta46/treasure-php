<?php session_start();?>
<?php 
include "connect.php";
if(isset($_GET['recdel'])){
    $recdel=$_GET["recdel"];
    foreach($_SESSION["cartnumber"] as $reccart){
        if($reccart== $recdel){
            $cnum=preg_replace("/[^0-9]/",'',$reccart);
            unset($_SESSION['cartnumber'][$cnum]);
        }
    }
    if(count($_SESSION["cartnumber"])==0){
        unset($_SESSION['cartnumber']);
    }
}

if(isset($_POST['bt_edit'])){
    for($i=0;$i<=(count($_POST['cartrows'])-1);$i++){
        $cartrows=$_POST['cartrows'][$i];
        $pd_amount=$_POST['pd_amount'][$i];
        $pd_id=$_POST['pd_id'][$i];

        if($pd_amount>0){
            $_SESSION[$cartrows][1]=$pd_amount;
        }
    }
}
echo"<script> window.location='buy_showcart_user.php';</script>";
?>