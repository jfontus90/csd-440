<?php
/*
 * Author: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 8
 * File: JasmineCreateTable.php
 * Purpose: Create a makeup inventory table
 * in the baseball_01 database using MySQLi.
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Makeup Inventory Table</title>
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
    <h2>Create Database Table</h2>
    <?php
// Database connection information.
$host = "localhost";
$username = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$database = "baseball_01";

// Establish a connection to the database.
$conn = mysqli_connect($host, $username, $password, $database);

// Check if the connection was successful.
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<p>Database connection successful!</p>";
// SQL statement to create the makeup inventory table.
$sql = "CREATE TABLE IF NOT EXISTS makeup_inventory (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(6,2) NOT NULL,
    quantity INT NOT NULL
)";

// Execute the SQL statement.
if (mysqli_query($conn, $sql)) {
    echo "<p>Makeup inventory table created successfully!</p>";
} else {
    echo "<p>Error creating table: " . mysqli_error($conn) . "</p>";
}

// Close the database connection.
mysqli_close($conn); 
?>
<!-- Navigation back to the homepage -->
<p>
    <a href="JasmineIndex.php">Return to Homepage</a>
</p>

<footer>
    <p>Jasmine Fontus | CSD-440 | Module 9</p>
</footer>
</body>
</html>