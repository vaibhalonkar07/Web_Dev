<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>
</head>
<body>

<h2>Feedback Form</h2>

<form method="post">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    Feedback:<br>
    <textarea name="feedback" required></textarea><br><br>

    <input type="submit" value="Submit">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $feedback = $_POST["feedback"];

    // Set timezone (important)
    date_default_timezone_set("Asia/Kolkata");

    $date = date("d-m-Y");
    $time = date("H:i:s");

    echo "<h3>Submitted Feedback:</h3>";
    echo "Name: $name <br>";
    echo "Email: $email <br>";
    echo "Feedback: $feedback <br><br>";

    echo "Date: $date <br>";
    echo "Time: $time <br>";
}
?>

</body>
</html>