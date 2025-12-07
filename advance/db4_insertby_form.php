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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST['name']) || empty($_POST['roll']) || empty($_POST['address'])) {
        $errorMessage = "Please fill all the fields.";
    } else {
        $name = $_POST['name'];
        $roll = $_POST['roll'];
        $address = $_POST['address'];

        $sql = "INSERT INTO student (name, roll, address) VALUES ('$name', '$roll', '$address')";
        if (mysqli_query($conn, $sql)) {
            $successMessage = "Data Inserted Successfully.";
            // Redirect to clear form fields
            // header("Location: db4_insertby_form.php");
            // exit();
        } else {
            $errorMessage = "Data Unable to insert.";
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
    <div class='text-center'>
        <?php
            if (!empty($errorMessage)) {
                // echo "<small class='alert alert-warning text-center text-danger'>$errorMessage</small>";

                echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
                    <strong>$errorMessage</strong> You should check in on some of those fields below.
                    <button type='button' class='close' data-dismiss='alert' aria-label='Close>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                    </div>";
            }
            if (!empty($successMessage)) {
                // echo "<small class='alert alert-warning text-center text-success'>$successMessage</small>";
                echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                    <strong>Congrats...</strong> $successMessage
                    <button type='button' class='close' data-dismiss='alert' aria-label='Close>
                        <span aria-hidden='true'>&times;</span>
                    </button>
                    </div>";
            }
        ?>
    </div>

    <div class='d-flex justify-content-center'>
        <form action='' class='col-6 shadow p-5' method='POST'>
            <h5 class='alert alert-success text-center'>Insert Data</h5>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name='name' placeholder="Enter Name">
            </div><br>
            <div class="form-group">
                <label for="roll">Roll No:</label>
                <input type="text" class="form-control" id="roll" name='roll' placeholder="Enter roll">
            </div><br>
            <div class="form-group">
                <label for="address">Address</label>
                <textarea class="form-control" id="address" name='address' cols='3' rows="2"></textarea>
            </div><br>
            <div class='form-group text-center'>
                <button type="submit" class="btn btn-outline-success" name='submit'>Submit</button>
            </div>
        </form>
    </div>

    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
