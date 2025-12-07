<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'Lab_7'); 

    $matric = $conn->real_escape_string($_POST['matric']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    if ($row && password_verify($password, $row['password'])) {
        $_SESSION['matric'] = $matric;
        header("Location: view_users.php");
        exit();
    } else {
        
        $error_message = "Invalid username or password, try <a href='login.php' style='color: purple;'>login</a> again.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        .error-message {
            color: red;
            font-size: 14px;
        }
        .error-message a {
            text-decoration: underline;
            color: purple;
        }
    </style>
</head>
<body>

<h2>Login</h2>

<form method="POST" action="login.php">
    <label>Matric No:</label><br>
    <input type="text" name="matric" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>

<p><a href="register.php">Register here</a> if you don't have an account.</p>

<?php
if (isset($error_message)) {
    echo "<p class='error-message'>$error_message</p>";
}
?>

</body>
</html>
