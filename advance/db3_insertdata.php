<?php  
    include('db1_mysqli_connection.php');
    $sql= "INSERT INTO student (name, roll, address) VALUES ('meheboob', 33, 'vss nagar')";
    if (mysqli_query($conn, $sql)) {
        echo "New Row inserted Successfully";
    }else{
        echo "Unable to inssert record";
    }
?>
<br>
<a href="db2_retrievedata.php">Table View</a>