<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $mobile = $_POST["mobile"];
    $project = $_POST["project"];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Project Competition Registration</title>
</head>
<body>

<h2>Project Competition Registration Form</h2>

<form method="post" action="">
    Name: <input type="text" name="name" required><br><br>
    Email: <input type="text" name="email" required><br><br>
    Mobile: <input type="text" name="mobile" required><br><br>
    Project Title: <input type="text" name="project" required><br><br>
    
    <input type="submit" value="Register">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h3>Submitted Details:</h3>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Mobile: " . $mobile . "<br>";
    echo "Project Title: " . $project . "<br>";
}
?>

</body>
</html>