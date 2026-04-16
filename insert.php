<?php
$conn = mysqli_connect("localhost", "root", "", "form");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$name = $_POST['name'];
$password = $_POST['password'];

$sql = "INSERT INTO students (name, password) VALUES ('$name', '$password')";

if (mysqli_query($conn, $sql)) {
    echo "Data inserted successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>