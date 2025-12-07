<?php  
    $conn= mysqli_connect("localhost", "root", "", "demo_db", "3308");
    if(!$conn){
        die('Connection Failed');
    }
    echo "Connected Successfully<br>";

    // $sql= "UPDATE student SET name= 'Safik Mahammad', roll='111' WHERE id= 1";
    // if (mysqli_query($conn, $sql)) {
    //     echo 'Success<br>';
    // }else{
    //     echo 'failed<br>';
    // }

    // Validation
    if (isset($_POST['update'])) {
        
        if (  empty($_POST['name']) || empty($_POST['roll']) || empty($_POST['address'])  ) {
            echo "<small style='color:red;'>Fill All Field...</small>";
        }else{
            $name= $_POST['name'];
            $roll= $_POST['roll'];
            $address= $_POST['address'];
            $sql= "UPDATE student SET name= '$name', roll='$roll' ,address='$address' WHERE id= {$_POST['id']}";
            if (mysqli_query($conn, $sql)) {
                echo 'Success<br>';
            }else{
                echo 'failed<br>';
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Update</title>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-4">

            <?php  
                if (isset($_POST['edit'])) {
                    $sql= "SELECT * FROM student where id={$_POST['id']}";
                    $result= mysqli_query($conn, $sql);
                    $row= mysqli_fetch_assoc($result);
                }
            ?>
                <form action='' class=' shadow p-5' method='POST'>
                    <h5 class='alert alert-primary text-center'>Update </h5>
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" class="form-control" id="name" name='name' placeholder="Enter Name" value="<?php if(isset($row['name'])){echo $row['name'];}   ?>">
                    </div><br>
                    <div class="form-group">
                        <label for="roll">Roll No:</label>
                        <input type="text" class="form-control" id="roll" name='roll' placeholder="Enter roll" value="<?php if(isset($row['roll'])){echo $row['roll'];}   ?>">
                    </div><br>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name='address' cols='3' rows="2" ><?php if(isset($row['address'])){echo $row['address'];}   ?></textarea>
                    </div><br>
                    <input type="hidden" name='id', value="<?php echo $row['id']; ?>">
                    <div class='form-group text-center'>
                        <input type="submit" class="btn btn-outline-primary" value='Save' name='update'>
                    </div>
                </form>
            </div>
            <div class="col-8">
            <h2 class='text-center'>Data in Table </h2>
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
                                                <input type='submit' class='btn btn-warning' name='edit' value='Edit'>".
                                                "</form>&nbsp; "."</td>";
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
        </div>
    </div>




    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>