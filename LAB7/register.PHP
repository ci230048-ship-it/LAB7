<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        .button-container {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>

<h2>Register</h2>

<form method="POST" action="register.php">
    <label>Matric No:</label><br>
    <input type="text" name="matric" required><br><br>

    <label>Name:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Role:</label><br>
    <select name="role" required>
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
    </select><br><br>

    <div class="button-container">
        <input type="submit" value="Register">
        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Database connection
            $conn = new mysqli('localhost', 'root', '', 'Lab_7'); 

            // Sanitize and escape form data
            $matric = $conn->real_escape_string($_POST['matric']);
            $name = $conn->real_escape_string($_POST['name']);
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $role = $conn->real_escape_string($_POST['role']);

            // Insert query
            $sql = "INSERT INTO users (matric, name, password, role) 
                    VALUES ('$matric', '$name', '$password', '$role')";

            echo "<a href='login.php'><button type='button'>Login</button></a>";        

            if ($conn->query($sql) === TRUE) {
                echo "Registration successful!<br>";

                
                
            } else {
                echo "Error: " . $conn->error;
            }

            $conn->close();
        }
        ?>
    </div>
</form>

</body>
</html>
