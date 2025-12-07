<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Form Example</h2>
    <form action="backend.php" method="GET">
        User Name: <input type="text" name="name" id=""><br><br>
        Email: <input type="email" name="email"  id=""><br><br>
        <input type="submit" value="submit" id="">
    </form>
    <h2>Post</h2>
    <form action="backend.php" method="POST">
        User Name: <input type="text" name="name" id=""><br><br>
        Email: <input type="email" name="email"  id=""><br><br>
        <input type="submit" value="submit" id="">
    </form>

</body>
</html>