<?php
    session_start();
    // Initialize the session array
    if(! isset($_SESSION['submited_data'])){
        $_SESSION['submited_data']= [];
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        table{
            border-collapse: collapse;
        }
        td{
            border: 1px solid black;
            padding:5px;
        }
        th{
            border: 1px solid black;
            padding:5px;
        }
    </style>
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        Name: <input type="text" name="name" id=""><br>
        Email: <input type="email" name="email" id="" required><br>
        Number: <input type="number" name="number" id=""><br>
        <input type="submit" name="submit" value='Submit' id="">
    </form>
    <?php
        if (isset($_POST['submit'])) {
            $name= $_POST['name'];
            $email= $_POST['email'];
            $number= $_POST['number'];
            $_SESSION['submited_data'][]= [
                'name' => $name,
                'email' => $email,
                'number' => $number,
            ];
        }
    ?>
    <div style=''>
        <table class='border'>
            <head>
                <tr>
                    <th>Name:</th>
                    <th>Email:</th>
                    <th>Number:</th>
                </tr>
            </head>
            <body>
                <tr>
                <?php
                    if (isset($_POST['name'])) {
                        echo "<td>". $_POST['name']. "</td>";
                        echo "<td>". $_POST['email']. "</td>";
                        echo "<td>". $_POST['number']. "</td>";
                    }
                ?>
                </tr>
            </body>
        </table> <br><br><br>
    </div>
    <?php
    
    ?>
    <table class='border'>
            <head>
                <tr>
                    <th>Name:</th>
                    <th>Email:</th>
                    <th>Number:</th>
                </tr>
            </head>
            <body>
                
                <?php
                    if (($_SESSION['submited_data'])) {
                        $arr= $_SESSION['submited_data'];
                        foreach( $arr as $data){
                            echo "<tr>";
                            echo "<td>". $data['name']. "</td>";
                            echo "<td>". $data['email']. "</td>";
                            echo "<td>". $data['number']. "</td>";
                            echo "</tr>";
                        }
                    }
                    
                ?>
            </body>
        </table>

    
</body>
</html>