<!DOCTYPE html>
<html>
<head>
  <title>Add Student</title>
</head>
<body>
  <h2>Add New Student</h2>
  <form action="add_student.php" method="POST">
    First Name: <input type="text" name="fname" required><br><br>
    Last Name: <input type="text" name="lname" required><br><br>
    Age: <input type="number" name="age"><br><br>
    Gender: 
    <select name="gender">
      <option>Male</option>
      <option>Female</option>
    </select><br><br>
    Phone: <input type="text" name="phone"><br><br>
    Email: <input type="email" name="email"><br><br>
    Address: <input type="text" name="address"><br><br>
    Date Enrolled: <input type="date" name="date_enrolled"><br><br>
    <input type="submit" value="Add Student">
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
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $date_enrolled = $_POST['date_enrolled'];

    $stmt = $conn->prepare("INSERT INTO Students (First_Name, Last_Name, Age, Gender, Phone_Number, Email, Address, Date_Enrolled) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisssss", $fname, $lname, $age, $gender, $phone, $email, $address, $date_enrolled);

    if ($stmt->execute()) {
        echo "New student added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
    $stmt->close();
}
$conn->close();
?>
