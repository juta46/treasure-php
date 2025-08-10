<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "juta06";
$connect = mysqli_connect($host,$user,$pass,$dbname);
mysqli_query($connect,"SET NAMES UTF8");
if(!$connect){
    die("Failed".mysqli_connect_error());
}else{
    //echo "Succesful";
}
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@100;500&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Noto Sans Thai', sans-serif;
     }
</style>