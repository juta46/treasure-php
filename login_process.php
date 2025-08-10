<?php 
session_start();
if(isset($_POST['user'])){
    include("connect.php");
    $user=$_POST['user'];
    $password=$_POST['password'];
    $sql="SELECT * FROM user where user ='".$user."'
    and password = '".$password."' ";

    $result = mysqli_query($connect,$sql);
    if (mysqli_num_rows($result)==1){
        $row = mysqli_fetch_array($result);
        $_SESSION["userid"]=$row["id"];
        $_SESSION["id"]=$row["id"];
        $_SESSION["name"]=$row["firstname"]."".$row["lastname"];
        $_SESSION["user"]=$row["user"];
        $_SESSION["pess"]=$row["pess"];
        $_SESSION["userstatus"]=$row["status"];
        if ($_SESSION["userstatus"]=="a"){ 
            Header("Location:admin_page.php");
        }
        if ($_SESSION["userstatus"]=="u"){
            Header("Location:mane.user.php");
        }
    }else{
        echo"<script>";
        echo"alert(\" ชื่อผู้ใช้ หรือ รหัสผ่านไม่ถูกต้อง\");";
        echo"window.history.back()";
        echo"</script>";
    }
}else{
    Header("Location:login_process.php");
}
?>