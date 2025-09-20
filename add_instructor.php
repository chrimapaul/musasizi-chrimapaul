<!DOCTYPE html>
<html>
<head>
  <title>Add Instructor</title>
</head>
<body>
  <h2>Add New Instructor</h2>
  <form action="add_instructor.php" method="POST">
    First Name: <input type="text" name="fname" required><br><br>
    Last Name: <input type="text" name="lname" required><br><br>
    Specialization: <input type="text" name="specialization"><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Email: <input type="email" name="email"><br><br>
    <input type="submit" value="Add Instructor">
  </form>
 <br><br>
<a href="index.php">🏠 Back to Home</a><br>
</body>
</html>

<?php
include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO Instructors (First_Name, Last_Name, Specialization, Phone_Number, Email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fname, $lname, $specialization, $phone, $email);

    if ($stmt->execute()) {
        echo "New instructor added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>

