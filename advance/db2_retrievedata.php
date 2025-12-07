<?php  
    include 'db1_mysqli_connection.php';

    $sql= "SELECT * FROM student";
    $result= mysqli_query($conn, $sql);
    // $one_row= mysqli_fetch_assoc($result);
    if (mysqli_num_rows($result )> 0) {
        while($one_row= mysqli_fetch_assoc($result)){
            // print_r( $one_row );
            echo "ID=  ".$one_row['id'] ."Name= ". $one_row['name']."Address= ". $one_row['address'];
            echo "<br>";
        }
    }
    else{
        echo "0 row Available";
    }
    
    echo "<hr>"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Table</title>
</head>
<body>
    <div class="container">
        <h2 class='text-center'>Design in Table Format</h2>
        <?php  
            $sql= "SELECT * FROM student";
            $result= mysqli_query($conn, $sql);
            if (mysqli_num_rows($result )> 0) {
                    echo "<table class='table'>";
                    echo    "<thead>";
                    echo        "<tr>";
                    echo            "<th>ID</th>";
                    echo            "<th>Name</th>";
                    echo            "<th>Roll</th>";
                    echo            "<th>Address</th>";
                    echo        "</tr>";
                    echo    "</thead>";
                    echo    "<tbody>";
                while($one_row= mysqli_fetch_assoc($result))
                {
                    echo        "<tr>";
                    echo            "<td>".$one_row['id'] ."</td>";
                    echo            "<td>".$one_row['name'] ."</td>";
                    echo            "<td>".$one_row['roll'] ."</td>";
                    echo            "<td>".$one_row['address'] ."</td>";
                    echo        "</tr>";
                }
                    echo    "</tbody>";
                    echo "</table>";
            }
            else{
                echo "0 row Available";
            }
        ?>
    </div>

    


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

