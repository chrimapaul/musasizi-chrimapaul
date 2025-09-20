<!DOCTYPE html>
<html>
<head>
  <title>Update Enrollment</title>
</head>
<body>
  <h2>Update Enrollment Status</h2>
  <form action="update_enrollment.php" method="POST">
    Enrollment ID: <input type="number" name="id" required><br><br>
    New Status: 
    <select name="status">
      <option>Active</option>
      <option>Completed</option>
      <option>Dropped</option>
    </select><br><br>
    <input type="submit" value="Update Enrollment">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $sql = "UPDATE Enrollments SET Status=? WHERE Enrollment_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo "Enrollment updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

