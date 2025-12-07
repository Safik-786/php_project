<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php  
        if (isset($_REQUEST['ch1'])) {
            echo $_REQUEST['ch1'].'<br>';
        }
        if (isset($_REQUEST['ch2'])) {
            echo $_REQUEST['ch2'].'<br>';
        }
        if (isset($_REQUEST['ch3'])) {
            echo $_REQUEST['ch3'].'<br>';
        }
        if (isset($_REQUEST['ch4'])) {
            echo $_REQUEST['ch4'].'<br>';
        }


        if (isset($_REQUEST['radio'])) {
            echo $_REQUEST['radio'].'<br>';
        }

        
    ?>
</body>
</html>