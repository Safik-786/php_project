<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php  
        if(isset($_REQUEST['loc'])){
            foreach ($_REQUEST['loc'] as $a ){
                echo $a .'<br>';
            }

        } '<br><br>';
        
        if(isset($_REQUEST['loc2'])){
            foreach ($_REQUEST['loc2'] as $a ){
                echo $a. '<br>';
            }

        }

        if(isset($_REQUEST['textarea'])){
            echo $_REQUEST['textarea'];
        }
    ?>
</body>
</html>