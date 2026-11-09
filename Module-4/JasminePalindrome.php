

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Jasmine's Palindrome Checker</title>

    <style>
        table {
            border-collapse: collapse;
            width: 70%;
        }

        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: lightgray;
        }
    </style>
</head>

<body>

    <h1>Palindrome Checker</h1>

    <p>
        This program checks whether a word
        reads the same forward and backward.
    </p>

<?php
/*
 * Program: JasminePalindrome.php
 * Author: Jasmine Fontus
 * Assignment: CSD-440 Module 4
 * Purpose: Check six strings to determine
 * whether they are palindromes.
 */

// Function to check if a word is a palindrome.
function checkPalindrome($word) {

    // Reverse the original word.
    $reversedWord = strrev($word);

    // Compare the original and reversed words.
    if ($word === $reversedWord) {
        return "Yes";
    } else {
        return "No";
    }
}

// Store six words in an array.
// The first three are palindromes.
// The last three are not palindromes.
$words = array(
    "madam",
    "racecar",
    "level",
    "makeup",
    "jasmine",
    "coding"
);
?>

    <h2>Palindrome Test Results</h2>

    <table>
        <tr>
            <th>Original Word</th>
            <th>Reversed Word</th>
            <th>Palindrome Result</th>
        </tr>

        <?php
        // Loop through each word in the array.
        foreach ($words as $word) {

            // Reverse the word for display.
            $reversedWord = strrev($word);

            // Call the palindrome function.
            $result = checkPalindrome($word);
        ?>

        <tr>
            <td><?php echo $word; ?></td>
            <td><?php echo $reversedWord; ?></td>
            <td><?php echo $result; ?></td>
        </tr>

        <?php
        }
        ?>

    </table>

</body>
</html>
