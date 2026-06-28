<?php

include 'db.php';

$name = $_POST['fullname'];
$email = $_POST['email'];

$sql = "INSERT INTO students (fullname, email) VALUES ('$name', '$email')";

if (mysqli_query($conn, $sql)) {
    echo "<h2>Student Registered Successfully!</h2>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);

?>