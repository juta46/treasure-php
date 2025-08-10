<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <script src="js/bootstrap.min.js"></script>
    <title>JUTA</title>
</head>
<body>
    <?php
    echo "hello JUTA"; //คำสั่งแสดงผล //comment บรรทัดเดียว code ยังทำงานอยู่
    /* echo "hello juta";
       echo "hello Juta"; comment หลายบรรทัด codeไม่ทำงาน */
    #echo "hello jutA" ไม่ประมวลผล cless.con
    $name="joy";
    $number1=100;
    $number2=50.00;
    $address="229/65";
    ?>
    
    <h1 class="text-danger">
        <?php echo $name;?>
    </h1>

    <?php echo "\"\$ลุง\"" ?>

    <?php
    class say{
        function say_hello(){
            echo"good";
        }
        function say_bye(){
            echo "sad";
        }
    }
    $new = new say;
    $new ->say_bye() ;
    ?>


</body>
</html>
