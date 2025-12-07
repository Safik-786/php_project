<!-- Handle Delete Code -->
<?php 
    include('db1_mysqli_connection.php'); 
    if(isset($_REQUEST['delete'])){
        //Access the id
        $id= $_POST['id'];
        echo $id;
        // $sql= "DELETE FROM student where id= '$id' ";         or 
        $sql= "DELETE FROM student where id= {$id} ";
        if(mysqli_query($conn, $sql)){
            echo "Deleted Successfully";
        }else{
            echo "Something Went Wrong";
        }
    }
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
<?php  
    
    $sql= "SELECT * FROM student";
        $result= mysqli_query($conn, $sql);
        if (mysqli_num_rows($result )> 0) {
                echo "<table class='table strip table-striped  table-bordered'>";
                echo    "<thead class='thead-dark'>";
                echo        "<tr>";
                echo            "<th>ID</th>";
                echo            "<th>Name</th>";
                echo            "<th>Roll</th>";
                echo            "<th>Address</th>";
                echo            "<th>Operation</th>";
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
                echo            "<td>"."<form action='' class='d-inline' method='POST'>
                                            <input type='hidden' name='id' value=".$one_row['id']." >
                                            <input type='submit' class='btn btn-danger' name='delete' value='Delete'>
                                        </form>&nbsp; "."</td>";
                echo        "</tr>";
            }
                echo    "</tbody>";
                echo "</table>";
        }
        else{
            echo "0 row Available";
        }
    ?>
    
    <!-- <form action="" method='POST'>
        <input type="hidden"  value='' name='id'>
        <input type="submit" class='btn btn-danger ' value='Delete' name='delete'>
    </form> -->

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>