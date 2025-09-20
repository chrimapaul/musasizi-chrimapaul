<!DOCTYPE html>
<html>
<head>
  <title>Update Student</title>
</head>
<body>
  <h2>Update Student Address</h2>
  <form action="update_student.php" method="POST">
    Student ID: <input type="number" name="id" required><br><br>
    New Address: <input type="text" name="address" required><br><br>
    <input type="submit" value="Update Student">
  </form>

   <br><br>
<a href="index.php">🏠 Back to Home</a><br>
</body>
</html>


<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $address = $_POST['address'];

    $sql = "UPDATE Students SET Address=? WHERE Student_ID=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $address, $id);

    if ($stmt->execute()) {
        echo "Student updated successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
