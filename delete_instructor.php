<!DOCTYPE html>
<html>
<head>
  <title>Delete Instructor</title>
</head>
<body>
  <h2>Delete Instructor</h2>
  <form action="delete_instructor.php" method="POST">
    Instructor ID: <input type="number" name="id" required><br><br>
    <input type="submit" value="Delete Instructor">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    $sql = "DELETE FROM Instructors WHERE Instructor_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Instructor deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

