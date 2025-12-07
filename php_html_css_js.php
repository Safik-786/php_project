<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        
    <?php
        $name= "safik";
        echo " <h2> Hello Safik <br>  </h2>";
        echo " <input  type='text' value='$name' placeholder='Rahul'  id=''> <br><br>";

        // echo "<script> alert('Hello Safik') </script>"
    ?>

    <!-- php inside html -->
    <h2>php inside html</h2>

        <?php $a= "Rahul"; ?>
        <p style=>
            <?php
                echo "hello....................................$a";
            ?>
        </p>

        <input type="text" value="<?php echo $name ?>" id="">

        
    </body>
</html>