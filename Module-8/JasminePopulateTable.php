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