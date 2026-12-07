<?php
/*
 * Author: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 8
 * File: JasmineDropTable.php
 * Purpose: Remove the makeup inventory table
 * from the baseball_01 database using MySQLi.
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Drop Makeup Inventory Table</title>
    <style>
    body {
        background-color: #fff5f8;
        font-family: Arial, sans-serif;
        text-align: center;
        color: #444444;
        margin: 0;
        padding: 30px;
    }

    h1 {
        background-color: #b85c80;
        color: white;
        padding: 25px;
        border-radius: 10px;
    }

    h2 {
        color: #a84d70;
    }

    p {
        background-color: white;
        max-width: 600px;
        margin: 20px auto;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 10px #e8c5d2;
    }

    a {
        color: #a84d70;
        font-weight: bold;
    }
</style>
</head>
<body>

    <h1>Makeup Inventory</h1>
    <h2>Drop Database Table</h2>
    <?php
// Database connection information.
$host = "localhost";
$username = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$database = "baseball_01";

// Establish a database connection.
$conn = mysqli_connect($host, $username, $password, $database);

// Check the database connection.
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL statement to remove the makeup inventory table.
$sql = "DROP TABLE IF EXISTS makeup_inventory";

// Execute the SQL statement.
if (mysqli_query($conn, $sql)) {
    echo "<p>Makeup inventory table dropped successfully!</p>";
} else {
    echo "<p>Error dropping table: " . mysqli_error($conn) . "</p>";
}

// Close the database connection.
mysqli_close($conn);
?>

</body>
</html>