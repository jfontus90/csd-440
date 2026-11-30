<?php
/*
 * Author: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 8
 * File: JasmineQueryTable.php
 * Purpose: Retrieve and display makeup inventory
 * records from the database using MySQLi.
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Makeup Inventory Records</title>
    <style>
    body {
        background-color: #fff0f5;
        font-family: Arial, sans-serif;
        text-align: center;
        padding: 30px;
        color: #633046;
    }

    h1 {
        color: #b84c7d;
    }

    table {
        width: 90%;
        margin: 25px auto;
        border-collapse: collapse;
        background-color: white;
    }

    th {
        background-color: #f4c2d7;
        color: #633046;
        padding: 15px;
    }

    td {
        padding: 12px;
        border: 1px solid #e8b4cb;
    }

    tr:nth-child(even) {
        background-color: #fce4ec;
    }

    tr:hover {
        background-color: #f8d0e0;
    }
</style>
</head>
<body>

    <h1>Makeup Inventory</h1>
    <h2>Product Records</h2>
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

// SQL statement to retrieve all makeup products.
$sql = "SELECT * FROM makeup_inventory";

// Execute the SQL query.
$result = mysqli_query($conn, $sql);

// Display the total number of products.
echo "<p>Total products: " . mysqli_num_rows($result) . "</p>";
?>
<!-- Display makeup inventory records. -->
<table>
    <thead>
        <tr>
            <th>Product ID</th>
            <th>Product Name</th>
            <th>Brand</th>
            <th>Category</th>
            <th>Price</th>
            <th>Quantity</th>
        </tr>
    </thead>

    <tbody>
        <?php
        // Loop through each makeup product.
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <tr>
                <td><?php echo $row["product_id"]; ?></td>
                <td><?php echo htmlspecialchars($row["product_name"]); ?></td>
                <td><?php echo htmlspecialchars($row["brand"]); ?></td>
                <td><?php echo htmlspecialchars($row["category"]); ?></td>
                <td>$<?php echo number_format($row["price"], 2); ?></td>
                <td><?php echo $row["quantity"]; ?></td>
            </tr>
        <?php
        }
        ?>
    </tbody>
</table>

<?php
// Release the results and close the database connection.
mysqli_free_result($result);
mysqli_close($conn);
?>

</body>
</html>