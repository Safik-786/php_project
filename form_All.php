
<?php  
    if(isset($_POST['submit'])){
        $username= $_POST['name'];
        $password= $_POST['pass'];
        if (strlen($username) <= 6 ) {
            echo "<span style='color:red;'>". 'Username must be more than 6 character...'. "</span>";
        }
        

    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        <label for="">Name:</label>
        <input type="text" required name='name'><br><br>
        <label for="">Email:</label>
        <input type="email" name='email' required><br><br>
        <label for="">Password:</label>
        <input type="password" name='pass' required><br><br>
        <label for="">Course:</label>
        <select name="course[]" id="" multiple>
            <option value="Java">java</option>
            <option value="python">python</option>
            <option value="Js">Js</option>
            <option value="php">php</option>
            <option value="React">React</option>
        </select><br><br>
        <input type="submit" name="submit" value='submit' id="">

    </form>
</body>
</html>