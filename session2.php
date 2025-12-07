<?php

session_start();

if (!empty($_SESSION['submitted_data'])) {
    echo "<h2>Submitted Data</h2>";
    echo "<table>";
    echo "<tr><th>Name</th><th>Email</th><th>Phone</th></tr>";

    // Loop through each submitted entry and display it in the table
    foreach ($_SESSION['submitted_data'] as $data) {
        echo "<tr>";
        echo "<td>" . $data['name'] . "</td>";
        echo "<td>" . $data['email'] . "</td>";
        echo "<td>" . $data['phone'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}
?>