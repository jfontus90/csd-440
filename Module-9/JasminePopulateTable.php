<?php
/*
 * Author: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 8
 * File: JasminePopulateTable.php
 * Purpose: Populate the makeup inventory
 * table with product records using MySQLi.
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Populate Makeup Inventory</title>
</head>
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
<body>

    <h1>Makeup Inventory</h1>
    <h2>Populate Database Table</h2>
    <?php
// Database connection information.
$host = "localhost";
$username = getenv("DB_USER");
$password = getenv("DB_PASSWORD");
$database = "baseball_01";

// Connect to the database.
$conn = mysqli_connect($host, $username, $password, $database);

// Check the database connection.
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL statement to insert makeup products.
$sql = "INSERT INTO makeup_inventory
    (product_name, brand, category, price, quantity)
    VALUES
    ('Foundation', 'NARS', 'Face', 52.00, 5),
    ('Lip Gloss', 'Fenty Beauty', 'Lips', 22.00, 8),
    ('Concealer', 'Tarte', 'Face', 32.00, 4),
    ('Blush', 'Rare Beauty', 'Cheeks', 25.00, 6),
    ('Mascara', 'MAC', 'Eyes', 28.00, 3)";

// Execute the SQL statement.
if (mysqli_query($conn, $sql)) {
    echo "<p>Makeup products added successfully!</p>";
} else {
    echo "<p>Error adding products: " . mysqli_error($conn) . "</p>";
}

// Close the database connection.
mysqli_close($conn);
?>

</body>
</html>