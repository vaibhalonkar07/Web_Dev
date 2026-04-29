<!DOCTYPE html>
<html>
<head>
    <title>String Operations</title>
</head>
<body>

<h2>String Operations</h2>

<form method="post">
    Enter String: <input type="text" name="str" required><br><br>
    <input type="submit" value="Process">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $str = $_POST["str"];

    echo "<h3>Results:</h3>";

    // a) Uppercase
    echo "Uppercase: " . strtoupper($str) . "<br>";

    // b) Lowercase
    echo "Lowercase: " . strtolower($str) . "<br>";

    // c) First character uppercase
    echo "First Char Uppercase: " . ucfirst($str) . "<br>";

    // d) First character of all words uppercase
    echo "All Words Capitalized: " . ucwords($str) . "<br>";

    // e) Remove leading zeroes
    echo "Remove Leading Zeroes: " . ltrim($str, "0") . "<br>";

    // f) Reverse, Length, Substring
    echo "Reverse: " . strrev($str) . "<br>";
    echo "Length: " . strlen($str) . "<br>";
    echo "Substring (first 5 chars): " . substr($str, 0, 5) . "<br>";
}
?>

</body>
</html>