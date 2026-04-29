<!DOCTYPE html>
<html>
<head>
    <title>Marks Calculation</title>
</head>
<body>

<h2>Enter Marks</h2>

<form method="post">
    Subject 1: <input type="number" name="m1" required><br><br>
    Subject 2: <input type="number" name="m2" required><br><br>
    Subject 3: <input type="number" name="m3" required><br><br>
    Subject 4: <input type="number" name="m4" required><br><br>
    Subject 5: <input type="number" name="m5" required><br><br>

    <input type="submit" value="Calculate">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Store marks in array
    $marks = array(
        $_POST["m1"],
        $_POST["m2"],
        $_POST["m3"],
        $_POST["m4"],
        $_POST["m5"]
    );

    // Maximum marks
    $max = max($marks);

    // Total and Percentage
    $total = array_sum($marks);
    $percentage = $total / count($marks);

    echo "<h3>Results:</h3>";
    echo "Maximum Marks: " . $max . "<br>";
    echo "Percentage: " . $percentage . "%";
}
?>

</body>
</html>