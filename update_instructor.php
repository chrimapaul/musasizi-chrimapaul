<!DOCTYPE html>
<html>
<head>
  <title>Update Instructor</title>
</head>
<body>
  <h2>Update Instructor Specialization</h2>
  <form action="update_instructor.php" method="POST">
    Instructor ID: <input type="number" name="id" required><br><br>
    New Specialization: <input type="text" name="specialization" required><br><br>
    <input type="submit" value="Update Instructor">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $specialization = $_POST['specialization'];

    $sql = "UPDATE Instructors SET Specialization=? WHERE Instructor_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $specialization, $id);

    if ($stmt->execute()) {
        echo "Instructor updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>


