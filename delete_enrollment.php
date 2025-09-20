<!DOCTYPE html>
<html>
<head>
  <title>Delete Enrollment</title>
</head>
<body>
  <h2>Delete Enrollment</h2>
  <form action="delete_enrollment.php" method="POST">
    Enrollment ID: <input type="number" name="id" required><br><br>
    <input type="submit" value="Delete Enrollment">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    $sql = "DELETE FROM Enrollments WHERE Enrollment_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Enrollment deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

