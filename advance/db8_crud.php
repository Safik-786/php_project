<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "demo_db";
$port = "3308";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Define the error message variable
$errorMessage = "";
$successMessage = "";

if (isset($_POST['submit'])) {
    if (empty($_POST['name']) || empty($_POST['roll']) || empty($_POST['address'])) {
        $errorMessage = "Please fill all the fields.";
    } else {
        $name = $_POST['name'];
        $roll = $_POST['roll'];
        $address = $_POST['address'];

        $sql = "INSERT INTO student (name, roll, address) VALUES ('$name', '$roll', '$address')";
        if (mysqli_query($conn, $sql)) {
            $successMessage = "Data Inserted Successfully 😍😍";
            // Redirect to clear form fields
            // header("Location: db4_insertby_form.php");
            // exit();
        } else {
            $errorMessage = "Data Unable to insert 😒😒";
        }
        notification();
    }
}


//      Handle Delete Operation
    if(isset($_POST['delete'])){
        // if($_REQUEST[delete]== "delete"){
            $id= $_POST['id'];
            // $sql= "DELETE FROM student where id= '$id' ";         or 
            $sql= "DELETE FROM student where id= {$id} ";
            if(mysqli_query($conn, $sql)){
                $successMessage= "Data Deleted Successfully 😍😍";
            }else{
                echo  $errorMessage= "Something Went Wrong 😒😒";
            }
            notification();
        // }
    }

    // update functionality- Display in the form.
        if (isset($_POST['edit'])) {
            $sql= "SELECT * FROM student where id={$_POST['id']}";
            $result= mysqli_query($conn, $sql);
            $row= mysqli_fetch_assoc($result);
        }

        if (isset($_POST['update'])) {
        
            if (  empty($_POST['name']) || empty($_POST['roll']) || empty($_POST['address'])  ) {
                echo "<small style='color:red;'>Fill All Field...</small>";
            }else{
                $name= $_POST['name'];
                $roll= $_POST['roll'];
                $address= $_POST['address'];
                $sql= "UPDATE student SET name= '$name', roll='$roll' ,address='$address' WHERE id= {$_POST['id']}";
                if (mysqli_query($conn, $sql)) {
                    $successMessage= "Data Updated Successfully 😍😍";
                }else{
                    echo  $errorMessage= "Something Went Wrong 😒😒";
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
    <title>Document</title>
</head>
<body>
    <div class='container'>
    <div class='text-center'>
        <?php
        function notification(){
            global $errorMessage;
            global $successMessage;
            if (!empty($errorMessage)) {
                // echo "<small class='alert alert-warning text-center text-danger'>$errorMessage</small>";

                echo "<div class='alert alert-warning alert-dismissible fade show text-center' role='alert'>
                    <strong>$errorMessage</strong> You should check in on some of those fields below.
                    <button type='button' class='btn-close' data-dismiss='alert' aria-label='Close>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                    </div>";
                $errorMessage="";
            }
            if (!empty($successMessage)) {
                // echo "<small class='alert alert-warning text-center text-success'>$successMessage</small>";
                echo "<div class='alert alert-success alert-dismissible fade show text-center' role='alert'>
                    <strong>Congrats...</strong> $successMessage
                    <button type='button' class='btn-close' data-dismiss='alert' aria-label='Close>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                    </div>";
                $successMessage="";
            }
        }    
        ?>
    </div>

    <div class='row'>
        <div class="col-5 ">
            <form action='' class=' shadow p-5' method='POST'>
                <h5 class='alert alert-primary text-center'>INSERT </h5>
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" class="form-control" id="name" name='name' placeholder="Enter Name" value="<?php if(isset($row['name'])){echo $row['name'];} ?>">
                </div><br>
                <div class="form-group">
                    <label for="roll">Roll No:</label>
                    <input type="text" class="form-control" id="roll" name='roll' placeholder="Enter roll" value="<?php if(isset($row['roll'])){echo $row['roll'];} ?>">
                </div><br>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea class="form-control" id="address" name='address' cols='3' rows="2"> <?php if(isset($row['address'])){echo $row['address'];} ?> </textarea>
                </div><br>
                <input type="hidden" name="id" value="<?php if(isset($row['id'])){echo $row['id'];} ?>" id="">
                <div class='form-group text-center'>
                    <input type="submit" class="btn btn-outline-success"  value='Add New' name='submit'>
                    <input type="submit" class="btn btn-outline-primary"  value='Update' name='update'>
                </div>
            </form>
        </div>

        <div class="col-7">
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
                                                <input type='submit' class='btn btn-danger' name='delete' value='delete'>"."<form action='' class='d-inline' method='POST'>
                                                <input type='hidden' name='id' value=".$one_row['id']." >
                                                <input type='submit' class='btn btn-primary' name='edit' value='Edit'>".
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
                <!-- <form action='' method='POST'>
                    <input type='submit' class='btn btn-danger'>
                </form> -->
    </div>
    </div>
</div>

    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
