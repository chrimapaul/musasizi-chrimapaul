<!DOCTYPE html>
<html>
<head>
  <title>Delete Class</title>
</head>
<body>
  <h2>Delete Class</h2>
  <form action="delete_class.php" method="POST">
    Class ID: <input type="number" name="id" required><br><br>
    <input type="submit" value="Delete Class">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    $sql = "DELETE FROM Classes WHERE Class_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Class deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

