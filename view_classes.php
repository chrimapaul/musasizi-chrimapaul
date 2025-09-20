<?php
include "db_connect.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Classes List</title>
</head>
<body>
  <h2>All Classes</h2>
  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th><th>Class Name</th><th>Instructor ID</th><th>Schedule</th><th>Room</th>
    </tr>
<?php
$sql = "SELECT * FROM Classes";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["Class_ID"]."</td>
                <td>".$row["Class_Name"]."</td>
                <td>".$row["Instructor_ID"]."</td>
                <td>".$row["Schedule"]."</td>
                <td>".$row["Room_Number"]."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No classes found</td></tr>";
}
$conn->close();
?>
  </table>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>
