<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="backend3.php" method="POST">
      
        <select name="loc[]" id="" multiple>
            <option value="Delhi">Delhi</option>
            <option value="Bhubaneswar">Bhubaneswar</option>
            <option value="Goa">Goa</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Kolkata">Kolkata</option>
        </select><br><br>

        <select name="loc2[]" id="" >
            <option value="Delhi">Delhi</option>
            <option value="Bhubaneswar">Bhubaneswar</option>
            <option value="Goa">Goa</option>
            <option value="Mumbai">Mumbai</option>
            <option value="Kolkata">Kolkata</option>
        </select><br><br>

        <textarea name="textarea" cols='40' rows='3' id="">
1.
2.
3.
        </textarea><br><br>
        <input type="submit" value="submit" id="">


    </form>
</body>
</html>