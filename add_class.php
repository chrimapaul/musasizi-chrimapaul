<!DOCTYPE html>
<html>
<head>
  <title>Add Class</title>
</head>
<body>
  <h2>Add New Class</h2>
  <form action="add_class.php" method="POST">
    Class Name: <input type="text" name="class_name" required><br><br>
    Instructor ID: <input type="number" name="instructor_id"><br><br>
    Schedule: <input type="text" name="schedule"><br><br>
    Room Number: <input type="text" name="room"><br><br>
    <input type="submit" value="Add Class">
  </form>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $class_name = $_POST['class_name'];
    $instructor_id = $_POST['instructor_id'];
    $schedule = $_POST['schedule'];
    $room = $_POST['room'];

    $stmt = $conn->prepare("INSERT INTO Classes (Class_Name, Instructor_ID, Schedule, Room_Number) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $class_name, $instructor_id, $schedule, $room);

    if ($stmt->execute()) {
        echo "New class added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

