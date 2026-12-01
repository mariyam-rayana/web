<?php
$name = $_POST['name'];
$age = $_POST['age'];
$dept = $_POST['dept'];
$email = $_POST['email'];
echo "<h2>Student Details</h2>";
echo "Name: " . htmlspecialchars($name) . "<br>";
echo "Age: " . htmlspecialchars($age) . "<br>";
echo "Department: " . htmlspecialchars($dept) . "<br>";
echo "Email: " . htmlspecialchars($email) . "<br>";
echo "<h3>Registration Successful!</h3>";
?>