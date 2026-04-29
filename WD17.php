<!DOCTYPE html>
<html>
<head>
    <title>Student Marks</title>
</head>
<body>

<h2>Student Details Form</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Marks 1: <input type="number" name="m1" required><br><br>
    Marks 2: <input type="number" name="m2" required><br><br>
    Marks 3: <input type="number" name="m3" required><br><br>

    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get name and process using string functions
    $name = $_POST["name"];
    $upper = strtoupper($name);
    $length = strlen($name);

    // Store marks in array
    $marks = array(
        $_POST["m1"],
        $_POST["m2"],
        $_POST["m3"]
    );

    // Calculate total and average
    $total = array_sum($marks);
    $average = $total / count($marks);

    echo "<h3>Result:</h3>";
    echo "Original Name: " . $name . "<br>";
    echo "Uppercase Name: " . $upper . "<br>";
    echo "Name Length: " . $length . "<br><br>";

    echo "Total Marks: " . $total . "<br>";
    echo "Average Marks: " . $average . "<br>";
}
?>

</body>
</html>