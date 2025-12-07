<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Inside JavaScript</title>
</head>
<body>
    <?php
    // PHP variable
    $phpVariable = "Hello from PHP!";
    $phpArray = ["Apple", "Banana", "Cherry"];
    ?>

    <script>
        // Accessing PHP variable in JavaScript
        var jsVariable = "<?php echo $phpVariable; ?>";
        console.log(jsVariable); // Output: Hello from PHP!

        // Accessing PHP array in JavaScript
        var jsArray = <?php echo json_encode($phpArray); ?>;
        console.log(jsArray); // Output: ["Apple", "Banana", "Cherry"]
    </script>
</body>
</html>
