<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h2>Dashboard</h2>

<?php
// Set timezone
date_default_timezone_set("Asia/Kolkata");

// Get current date and time
$date = date("d-m-Y");
$time = date("H:i:s");

// Display message
echo "<h3>Welcome to Dashboard!</h3>";
echo "Current Date: " . $date . "<br>";
echo "Current Time: " . $time;
?>

</body>
</html>