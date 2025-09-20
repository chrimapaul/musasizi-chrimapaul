<!DOCTYPE html>
<html>
<head>
  <title>Delete Student</title>
</head>
<body>
  <h2>Delete Student</h2>
  <form action="delete_student.php" method="POST">
    Student ID: <input type="number" name="id" required><br><br>
    <input type="submit" value="Delete Student">
  </form>

   <br><br>
<a href="index.php">🏠 Back to Home</a><br>
</body>
</html>


<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];

    $sql = "DELETE FROM Students WHERE Student_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Student deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
