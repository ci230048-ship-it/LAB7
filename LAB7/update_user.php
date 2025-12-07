<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'Lab_7');  // Adjust database credentials

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $sql = "UPDATE users SET matric='$matric', name='$name', role='$role' WHERE id='$id'";

    if ($conn->query($sql) === TRUE) {
        echo "User updated successfully!";
        header("Location: view_users.php");
    } else {
        echo "Error: " . $conn->error;
    }
}

$id = $_GET['id'];
$sql = "SELECT * FROM users WHERE id='$id'";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update User</title>
    <style>
        .button-container {
            display: flex;
            gap: 10px; /* Space between buttons */
        }
    </style>
</head>
<body>

<h2>Update User</h2>

<form method="POST" action="update_user.php">
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    
    <label>Matric No:</label><br>
    <input type="text" name="matric" value="<?php echo $row['matric']; ?>" required><br><br>

    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $row['name']; ?>" required><br><br>

    <label>Role:</label><br>
    <select name="role" required>
        <option value="student" <?php if($row['role'] == 'student') echo 'selected'; ?>>Student</option>
        <option value="lecturer" <?php if($row['role'] == 'lecturer') echo 'selected'; ?>>Lecturer</option>
    </select><br><br>

    <div class="button-container">
        <input type="submit" value="Update">
        <a href="view_users.php"><button type="button">Cancel</button></a>
    </div>
</form>

</body>
</html>
