<?php
/*
 * Author: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 9
 * File: JasmineForms.php
 * Purpose: Allow users to add new makeup products
 * to the inventory database using MySQLi
 * prepared statements and form validation.
 */

// Initialize the message variable.
$message = "";
$success = false;

// Enable MySQLi exception reporting.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Check whether the form was submitted.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve the information entered by the user.
    $product_name = trim($_POST["product_name"] ?? "");
    $brand = trim($_POST["brand"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $price = $_POST["price"] ?? "";
    $quantity = $_POST["quantity"] ?? "";

    // Validate all form fields.
    if (
        $product_name === "" ||
        $brand === "" ||
        $category === "" ||
        strlen($product_name) > 100 ||
        strlen($brand) > 100 ||
        strlen($category) > 50 ||
        !is_numeric($price) ||
        $price < 0 ||
        $price > 9999.99 ||
        filter_var($quantity, FILTER_VALIDATE_INT) === false ||
        $quantity < 0 ||
        $quantity > 2147483647
    ) {
        $message = "Please enter valid information in all fields.";
    } else {

        // Database connection information.
        $host = "localhost";
        $username = getenv("DB_USER");
        $password = getenv("DB_PASSWORD");
        $database = "baseball_01";

        try {

            // Connect to the existing database.
            $conn = new mysqli(
                $host,
                $username,
                $password,
                $database
            );

            $conn->set_charset("utf8mb4");

            // Prepare the SQL statement to insert a product.
            $sql = "INSERT INTO makeup_inventory
                    (product_name, brand, category, price, quantity)
                    VALUES (?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);

            // Bind the user's input to the prepared statement.
            $stmt->bind_param(
                "sssdi",
                $product_name,
                $brand,
                $category,
                $price,
                $quantity
            );

            // Execute the SQL statement.
            $stmt->execute();

            $message = "New makeup product added successfully!";
            $success = true;

            // Close the statement and database connection.
            $stmt->close();
            $conn->close();

        } catch (mysqli_sql_exception $e) {

            // Display a message if the database operation fails.
            $message = "Unable to add the product to the database.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Add Makeup Product</title>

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

        form {
            background-color: white;
            max-width: 500px;
            margin: 25px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px #e8c5d2;
            text-align: left;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #a84d70;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #e8c5d2;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            background-color: #b85c80;
            color: white;
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #a84d70;
        }

        .success {
            color: #287a42;
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            max-width: 500px;
            margin: 20px auto;
        }

        .error {
            color: #a83232;
            background-color: #ffe5e5;
            padding: 15px;
            border-radius: 8px;
            max-width: 500px;
            margin: 20px auto;
        }

        a {
            color: #a84d70;
            font-weight: bold;
        }

        footer {
            color: #777777;
            font-size: 14px;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <h1>Jasmine's Makeup Inventory</h1>

    <h2>Add New Makeup Product</h2>

    <p>Enter the product information below to update the inventory.</p>

    <!-- Display the success or error message -->
    <?php if ($message !== ""): ?>

        <p class="<?= $success ? "success" : "error" ?>">
            <?= htmlspecialchars($message) ?>
        </p>

    <?php endif; ?>

    <!-- Form for adding a new makeup product -->
    <form method="post" action="JasmineForms.php">

        <label for="product_name">Product Name:</label>
        <input type="text"
               id="product_name"
               name="product_name"
               placeholder="Enter product name"
               maxlength="100"
               required>

        <label for="brand">Brand:</label>
        <input type="text"
               id="brand"
               name="brand"
               placeholder="Enter makeup brand"
               maxlength="100"
               required>

        <label for="category">Category:</label>
        <input type="text"
               id="category"
               name="category"
               placeholder="Foundation, Lipstick, Concealer, etc."
               maxlength="50"
               required>

        <label for="price">Price ($):</label>
        <input type="number"
               id="price"
               name="price"
               placeholder="0.00"
               min="0"
               max="9999.99"
               step="0.01"
               required>

        <label for="quantity">Quantity:</label>
        <input type="number"
               id="quantity"
               name="quantity"
               placeholder="Enter quantity"
               min="0"
               max="2147483647"
               step="1"
               required>

        <button type="submit">Add Product</button>

    </form>

    <!-- Navigation links -->
    <p>
        <a href="JasmineQuery.php">Search Inventory</a>
        |
        <a href="JasmineQueryTable.php">View All Products</a>
        |
        <a href="JasmineIndex.php">Return to Homepage</a>
    </p>

    <footer>
        <p>Jasmine Fontus | CSD-440 | Module 9</p>
    </footer>

</body>
</html>