<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'Lab_7');  // Adjust database credentials

$id = $_GET['id'];
$sql = "DELETE FROM users WHERE id='$id'";

if ($conn->query($sql) === TRUE) {
    header("Location: view_users.php"); // Redirect back to the user list after deletion
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
