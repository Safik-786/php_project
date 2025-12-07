<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Hello</h2>
    <?php
        echo "Hello";
        $name= "Safik";
        echo "<h1>". $name. "</h1>";
        $arr= ["safik" => 28, "Rahul"=> 30];
        echo $arr['safik']."<br>";
        echo gettype($arr)."<br>";;
        $a= function ()  {
            echo "Hello";
        };
        $a()
    ?>

</body>
</html>