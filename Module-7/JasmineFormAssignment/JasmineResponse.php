
<?php
// Jasmine's Customer Registration Form
// This program processes the submitted form data.

// Check if the form was submitted using POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve the seven fields submitted by the user.
    $firstName = trim($_POST["firstName"] ?? "");
    $lastName = trim($_POST["lastName"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $age = trim($_POST["age"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $contactMethod = trim($_POST["contactMethod"] ?? "");

    // Check whether the email address is valid.
    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }

    // Check whether the age is a valid number between 18 and 120.
    if ($age !== "" && filter_var(
        $age,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 18, "max_range" => 120]]
    ) === false) {
        $errors[] = "Age must be a whole number between 18 and 120.";
    }

    // Check whether the Date of Birth is valid.
    if ($dob !== "") {
        $date = DateTime::createFromFormat("!Y-m-d", $dob);

        if (
            $date === false ||
            $date->format("Y-m-d") !== $dob ||
            $date > new DateTime("today")
        ) {
            $errors[] = "Please enter a valid Date of Birth.";
        }
    }

    // Check whether the phone number has the correct format.
    if ($phone !== "" && !preg_match("/^[0-9]{3}-[0-9]{3}-[0-9]{4}$/", $phone)) {
        $errors[] = "Phone number must be in the format 123-456-7890.";
    }

    // Check whether a valid contact method was selected.
    if (
        $contactMethod !== "" &&
        !in_array($contactMethod, ["Email", "Phone"], true)
    ) {
        $errors[] = "Please select a valid contact method.";
    }

    // Check whether the form passed all validation tests.
    if (empty($errors)) {
        $formStatus = "success";
    } else {
        $formStatus = "error";
    }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jasmine's Registration Results</title>
    
<!-- CSS styling for the results page -->
<style>
    /* Style the page background */
    body {
        background-color: #fff0f5;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 40px;
    }

    /* Style the main heading */
    h1 {
        color: #c85a80;
        text-align: center;
    }

    /* Style the results container */
    .results {
        background-color: white;
        max-width: 500px;
        margin: 20px auto;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Style the text */
    p {
        color: #666666;
        font-size: 16px;
    }
</style>

</head>
<body>

    <h1>Customer Registration Results</h1>

    
<!-- Display registration information if validation succeeds -->
<div class="results">

    <?php if (isset($formStatus) && $formStatus === "success"): ?>

        <h2>Registration Successful!</h2>
        <p>Thank you for completing the registration form.</p>

        <p><strong>First Name:</strong>
            <?= htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Last Name:</strong>
            <?= htmlspecialchars($lastName, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Email Address:</strong>
            <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Age:</strong>
            <?= htmlspecialchars($age, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Date of Birth:</strong>
            <?= htmlspecialchars($dob, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Phone Number:</strong>
            <?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <p><strong>Preferred Contact Method:</strong>
            <?= htmlspecialchars($contactMethod, ENT_QUOTES, 'UTF-8') ?>
        </p>

    <?php else: ?>

        <!-- Display errors when validation fails -->
        <h2>Registration Error</h2>

        <p>Please correct the following problems:</p>

        <ul>
            <?php if (isset($errors) && !empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <li>
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Please submit the registration form first.</li>
            <?php endif; ?>
        </ul>

        <p>
            <a href="JasmineForm.html">Return to Registration Form</a>
        </p>


    <?php endif; ?>

</div>


</body>
</html>
