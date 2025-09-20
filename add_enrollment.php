<!DOCTYPE html>
<html>
<head>
  <title>Add Enrollment</title>
</head>
<body>
  <h2>Add New Enrollment</h2>
  <form action="add_enrollment.php" method="POST">
    Student ID: <input type="number" name="student_id" required><br><br>
    Class ID: <input type="number" name="class_id" required><br><br>
    Date Joined: <input type="date" name="date_joined"><br><br>
    Status: 
    <select name="status">
      <option>Active</option>
      <option>Completed</option>
      <option>Dropped</option>
    </select><br><br>
    <input type="submit" value="Add Enrollment">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $class_id = $_POST['class_id'];
    $date_joined = $_POST['date_joined'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO Enrollments (Student_ID, Class_ID, Date_Joined, Status) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $student_id, $class_id, $date_joined, $status);

    if ($stmt->execute()) {
        echo "New enrollment added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

