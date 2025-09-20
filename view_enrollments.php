<?php
include "db_connect.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Enrollments List</title>
</head>
<body>
  <h2>All Enrollments</h2>
  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th><th>Student ID</th><th>Class ID</th><th>Date Joined</th><th>Status</th>
    </tr>
<?php
$sql = "SELECT * FROM Enrollments";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["Enrollment_ID"]."</td>
                <td>".$row["Student_ID"]."</td>
                <td>".$row["Class_ID"]."</td>
                <td>".$row["Date_Joined"]."</td>
                <td>".$row["Status"]."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No enrollments found</td></tr>";
}
$conn->close();
?>
  </table>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>
