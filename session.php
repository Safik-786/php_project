<?php
// Start the session to store submitted data
session_start();

// Initialize the data array if not already set
if (!isset($_SESSION['submitted_data'])) {
    $_SESSION['submitted_data'] = [];
}

if (isset($_POST['submit'])) {
    // Get form data and sanitize it
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);

    // Add the submitted data to the session array
    $_SESSION['submitted_data'][] = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission</title>
    <style>
        table {
            width: 50%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
    </style>
</head>
<body>

<h2>Submit Your Data</h2>
    <form method="post" action="session2.php">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="phone">Phone Number:</label><br>
        <input type="text" id="phone" name="phone" required><br><br>

        <input type="submit" name="submit" value="Submit">
    </form>



</body>
</html>
