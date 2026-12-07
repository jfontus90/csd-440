<?php
/*
 * Author: Jasmine Fontus
 * Course: CSD-440
 * Assignment: Module 9
 * File: JasmineIndex.php
 * Purpose: Provide a central navigation page for
 * the makeup inventory management system.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasmine's Makeup Inventory</title>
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

    nav {
        background-color: white;
        max-width: 600px;
        margin: 25px auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 10px #e8c5d2;
    }

    ul {
        list-style-type: none;
        padding: 0;
    }

    li {
        margin: 15px 0;
    }

    a {
        display: block;
        background-color: #fce4ec;
        color: #a84d70;
        padding: 15px;
        text-decoration: none;
        border-radius: 8px;
        font-weight: bold;
    }

    a:hover {
        background-color: #b85c80;
        color: white;
    }

    nav p {
        color: #a83232;
        font-size: 14px;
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

    <h2>Welcome to the Inventory Management System</h2>

    <p>Use the links below to manage, search,
        and update the makeup inventory.</p>
<!-- Main inventory navigation -->
<nav>
    <h2>Inventory Management</h2>

    <ul>
        <li>
            <a href="JasmineQuery.php">Search Inventory</a>
        </li>
        <li>
            <a href="JasmineForms.php">Add New Product</a>
        </li>
        <li>
            <a href="JasmineQueryTable.php">View All Products</a>
        </li>
    </ul>

    <!-- Database maintenance navigation -->
    <h2>Database Maintenance</h2>

    <ul>
        <li>
            <a href="JasmineCreateTable.php">Create Table</a>
        </li>
        <li>
            <a href="JasminePopulateTable.php">Populate Table</a>
        </li>
        <li>
            <a href="JasmineDropTable.php">Drop Table</a>
        </li>
    </ul>

    <p>Warning: Dropping the table deletes the inventory.</p>
</nav>

<footer>
    <p>Jasmine Fontus | CSD-440 | Module 9</p>
</footer>
</body>
</html>