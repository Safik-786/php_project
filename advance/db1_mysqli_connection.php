<?php  
    // $conn= mysqli_connect('localhost', 'root', '', '', '3308');
    $conn= mysqli_connect('localhost', 'root', '', 'demo_db', '3308');
    if ($conn) {
        echo "<span style='color:green;'>"."Connected Successfully"."</span> <hr>";
    }else{
        // echo mysqli_connect_error();
        die('Connection Failed.....');
        echo "<br> Something Went Wrong";
    }

    //Recommended

    // if (!$conn) {
    //     die("Connection failed: " . mysqli_connect_error());
    // }
?>

