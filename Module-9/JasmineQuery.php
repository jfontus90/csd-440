<?php
/*
 * Author: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 9
 * File: JasmineQuery.php
 * Purpose: Allow users to search the makeup
 * inventory database using form input and
 * MySQLi prepared statements.
 */

// Initialize variables for search results and messages.
$results = [];
$message = "";
$search = "";

// Enable MySQLi exception reporting.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Check whether the user submitted the search form.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Retrieve and validate the user's search input.
    $search = trim($_POST["search"] ?? "");

    if ($search === "" || strlen($search) > 100) {
        $message = "Please enter a valid search term.";
    } else {

        // Database connection information.
        $host = "localhost";
        $username = getenv("DB_USER");
        $password = getenv("DB_PASSWORD");
        $database = "baseball_01";

        try {
            // Connect to the existing database using MySQLi.
            $conn = new mysqli(
                $host,
                $username,
                $password,
                $database
            );

            $conn->set_charset("utf8mb4");

            // Prepare the SQL search statement.
            $sql = "SELECT * FROM makeup_inventory
                    WHERE product_name LIKE ?
                    OR brand LIKE ?
                    OR category LIKE ?
                    ORDER BY product_name";

            $stmt = $conn->prepare($sql);

            // Allow partial matches.
            $searchTerm = "%" . $search . "%";

            // Bind user input to the prepared statement.
            $stmt->bind_param(
                "sss",
                $searchTerm,
                $searchTerm,
                $searchTerm
            );

            // Execute the search and retrieve records.
            $stmt->execute();
            $result = $stmt->get_result();

            // Store matching records in the results array.
            while ($row = $result->fetch_assoc()) {
                $results[] = $row;
            }

            // Display a message if no products match.
            if (empty($results)) {
                $message = "No matching products found.";
            }

            // Close the statement and database connection.
            $stmt->close();
            $conn->close();

        } catch (mysqli_sql_exception $e) {
            $message = "Unable to search the database.";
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

    <title>Search Makeup Inventory</title>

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
            max-width: 600px;
            margin: 25px auto;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px #e8c5d2;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
        }

        input {
            width: 90%;
            padding: 12px;
            border: 1px solid #e8c5d2;
            border-radius: 8px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        button {
            background-color: #b85c80;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background-color: #a84d70;
        }

        table {
            width: 95%;
            margin: 25px auto;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #e8c5d2;
            padding: 12px;
        }

        th {
            background-color: #b85c80;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #fce4ec;
        }

        .message {
            color: #a84d70;
            font-weight: bold;
        }

        .table-container {
            overflow-x: auto;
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

    <h2>Search Makeup Products</h2>

    <p>Search by product name, brand, or category.</p>

    <!-- Search form for user input -->
    <form method="post" action="JasmineQuery.php">

        <label for="search">Search Inventory:</label>

        <input type="text"
               id="search"
               name="search"
               placeholder="Enter product, brand, or category"
               value="<?= htmlspecialchars($search) ?>"
               maxlength="100"
               required>

        <button type="submit">Search</button>

    </form>

    <!-- Display search messages -->
    <?php if ($message !== ""): ?>

        <p class="message">
            <?= htmlspecialchars($message) ?>
        </p>

    <?php endif; ?>

    <!-- Display matching inventory records -->
    <?php if (!empty($results)): ?>

        <h2>Search Results</h2>

        <p>
            <?= count($results) ?> matching product(s) found.
        </p>

        <div class="table-container">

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

                    <?php foreach ($results as $row): ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($row["product_id"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["product_name"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["brand"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["category"]) ?>
                            </td>

                            <td>
                                $<?= number_format($row["price"], 2) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["quantity"]) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>

    <?php endif; ?>

    <!-- Navigation back to the index page -->
    <p>
        <a href="JasmineIndex.php">Return to Homepage</a>
    </p>

    <footer>
        <p>Jasmine Fontus | CSD-440 | Module 9</p>
    </footer>

</body>
</html>