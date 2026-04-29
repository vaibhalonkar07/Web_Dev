<!DOCTYPE html>
<html>
<head>
    <title>Search Roll Number</title>
</head>
<body>

<h2>Search Student Roll Number</h2>

<form method="post">
    Enter Roll Number: <input type="number" name="roll" required>
    <input type="submit" value="Search">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Array of roll numbers
    $rolls = array(101, 102, 103, 104, 105);

    $search = $_POST["roll"];

    // Search using in_array()
    if (in_array($search, $rolls)) {
        echo "<h3>Roll Number Found!</h3>";
    } else {
        echo "<h3>Roll Number Not Found!</h3>";
    }
}
?>

</body>
</html>