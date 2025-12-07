<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Form Submitted Successfully</h2>
    <?php
        // if($_GET){
        //     echo  "<span style='color:red'>". $_GET['name']."</span>". '<br>';
        //     echo $_GET['email']. '<br>';
        // }

        // if($_POST){
        //     echo $_POST['name']. '<br>';
        //     echo $_POST['email']. '<br>';
        // }
        
        echo  "<span style='color:red'>". $_REQUEST['name']."</span>". '<br>';
        echo    $_REQUEST['email'].'<br>';
        echo    $_REQUEST['pass'].'<br>';
        $pass='safik@786';
        if($pass == $_REQUEST['pass']){
            echo "<h2 style='color:green'> Login Successfully </h2>";
        }
        else{
            echo "<h2 style='color:red'>"."your Password ". $_REQUEST['pass'] ." is wrong"."</h2>";
        }
    ?>


    <!-- <h2>Diaplay in php</h2>
    <h3 style='color: green'> <?php echo $_REQUEST['name'] ?></h3> -->
</body>
</html>