<!DOCTYPE html>
<html>
<head>
    <title>String Manipulation</title>
</head>
<body>

<h2>String Manipulation Program</h2>

<form method="post">
    Enter String: <input type="text" name="str" required>
    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $str = $_POST["str"];

    echo "<h3>Results:</h3>";

    // Length
    echo "Length: " . strlen($str) . "<br>";

    // Reverse
    echo "Reverse: " . strrev($str) . "<br>";

    // Substring (first 5 characters)
    echo "Substring (first 5 chars): " . substr($str, 0, 5) . "<br>";
}
?>

</body>
</html>