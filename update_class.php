<!DOCTYPE html>
<html>
<head>
  <title>Update Class</title>
</head>
<body>
  <h2>Update Class Schedule</h2>
  <form action="update_class.php" method="POST">
    Class ID: <input type="number" name="id" required><br><br>
    New Schedule: <input type="text" name="schedule" required><br><br>
    <input type="submit" value="Update Class">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $schedule = $_POST['schedule'];

    $sql = "UPDATE Classes SET Schedule=? WHERE Class_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $schedule, $id);

    if ($stmt->execute()) {
        echo "Class updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

