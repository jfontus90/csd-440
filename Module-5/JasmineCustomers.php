<?php
/*
 * Name: Jasmine Fontus
 * Course: CSD-440
 * Assignment: PHP Customer Array
 *
 * Description:
 * This program creates an array of 10 customers.
 * Each customer has a first name, last name, age,
 * and phone number. The program displays all
 * customers in an HTML table and uses PHP
 * array_filter() to search for customer records
 * by age, last name, and first name.
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jasmine's Customer Records</title>
</head>
<body>
    
<?php
// Create an array containing 10 customer records.
// Each customer has a first name, last name, age,
// and phone number.

$customers = [
    ["firstName" => "Asher", "lastName" => "Johnson", "age" => 25, "phone" => "704-555-0101"],
    ["firstName" => "Eve", "lastName" => "Williams", "age" => 30, "phone" => "704-555-0102"],
    ["firstName" => "Crysta", "lastName" => "Brown", "age" => 28, "phone" => "704-555-0103"],
    ["firstName" => "Fran", "lastName" => "Davis", "age" => 36, "phone" => "704-555-0104"],
    ["firstName" => "Keeneth", "lastName" => "Smith", "age" => 42, "phone" => "704-555-0105"],
    ["firstName" => "Jason", "lastName" => "Wilson", "age" => 30, "phone" => "704-555-0106"],
    ["firstName" => "Langston", "lastName" => "Taylor", "age" => 25, "phone" => "704-555-0107"],
    ["firstName" => "John", "lastName" => "Johnson", "age" => 45, "phone" => "704-555-0108"],
    ["firstName" => "Donnie", "lastName" => "Miller", "age" => 36, "phone" => "704-555-0109"],
    ["firstName" => "Kwame", "lastName" => "Anderson", "age" => 29, "phone" => "704-555-0110"]
];
?>
    <h1>Customer Information</h1>

    <p>This page displays customer records
using PHP arrays.</p>

<!-- Display all customer records in a table -->
<h2>All Customer Records</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Age</th>
        <th>Phone Number</th>
    </tr>

    <?php
    // Loop through the customer array to display
    // each customer's information in the table.
    foreach ($customers as $customer) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($customer["firstName"]) . "</td>";
        echo "<td>" . htmlspecialchars($customer["lastName"]) . "</td>";
        echo "<td>" . $customer["age"] . "</td>";
        echo "<td>" . htmlspecialchars($customer["phone"]) . "</td>";
        echo "</tr>";
    }
    ?>
</table>
<!-- Search customer records by age -->
<h2>Customers Who Are 30 Years Old</h2>

<?php
// Use array_filter to find customers who are 30.
$ageResults = array_filter($customers, function($customer) {
    return $customer["age"] == 30;
});

// Display matching customer information.
foreach ($ageResults as $customer) {
    echo "<p>";
    echo "First Name: " . htmlspecialchars($customer["firstName"]) . "<br>";
    echo "Last Name: " . htmlspecialchars($customer["lastName"]) . "<br>";
    echo "Age: " . $customer["age"] . "<br>";
    echo "Phone: " . htmlspecialchars($customer["phone"]);
    echo "</p>";
}
?>
<!-- Search customer records by last name -->
<h2>Customers With the Last Name Johnson</h2>

<?php
// Use array_filter to find customers with
// the last name Johnson.
$lastNameResults = array_filter($customers, function($customer) {
    return $customer["lastName"] == "Johnson";
});

// Display matching customer information.
foreach ($lastNameResults as $customer) {
    echo "<p>";
    echo "First Name: " . htmlspecialchars($customer["firstName"]) . "<br>";
    echo "Last Name: " . htmlspecialchars($customer["lastName"]) . "<br>";
    echo "Age: " . $customer["age"] . "<br>";
    echo "Phone: " . htmlspecialchars($customer["phone"]);
    echo "</p>";
}
?>

<!-- Search customer records by first name -->
<h2>Customer With the First Name Kwame</h2>

<?php
// Use array_filter to find a customer named Kwame.
$firstNameResults = array_filter($customers, function($customer) {
    return $customer["firstName"] == "Kwame";
});

// Display matching customer information.
foreach ($firstNameResults as $customer) {
    echo "<p>";
    echo "First Name: " . htmlspecialchars($customer["firstName"]) . "<br>";
    echo "Last Name: " . htmlspecialchars($customer["lastName"]) . "<br>";
    echo "Age: " . $customer["age"] . "<br>";
    echo "Phone: " . htmlspecialchars($customer["phone"]);
    echo "</p>";
}
?>
</body>
</html>

