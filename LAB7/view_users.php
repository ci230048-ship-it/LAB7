<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli('localhost', 'root', '', 'Lab_7');  // Adjust database credentials

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>User List</title>";
echo "<style>";
echo "table { width: 100%; border-collapse: collapse; }";
echo "th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }";
echo "th { background-color: #f2f2f2; }";
echo "a { text-decoration: none; color: blue; }";
echo "a:hover { text-decoration: underline; }";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<h2>User List</h2>";
echo "<table>";
echo "<tr><th>Matric</th><th>Name</th><th>Level</th><th>Action</th></tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['matric']}</td>
            <td>{$row['name']}</td>
            <td>{$row['role']}</td>
            <td>
                <a href='update_user.php?id={$row['id']}'>Update</a> | 
                <a href='#' onclick='confirmDelete({$row['id']})'>Delete</a>
            </td>
          </tr>";
}

echo "</table>";
echo "</body>";
echo "</html>";

$conn->close();
?>

<script>
function confirmDelete(userId) {
    // JavaScript confirmation dialog
    var confirmDelete = confirm("Are you sure you want to delete this user?");
    if (confirmDelete) {
        // If the user confirms, redirect to the delete page
        window.location.href = "delete_user.php?id=" + userId;
    }
}
</script>
