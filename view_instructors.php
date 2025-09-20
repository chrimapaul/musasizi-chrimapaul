<?php
include "db_connect.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Instructors List</title>
</head>
<body>
  <h2>All Instructors</h2>
  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th><th>Name</th><th>Specialization</th><th>Phone</th><th>Email</th>
    </tr>
<?php
$sql = "SELECT * FROM Instructors";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["Instructor_ID"]."</td>
                <td>".$row["First_Name"]." ".$row["Last_Name"]."</td>
                <td>".$row["Specialization"]."</td>
                <td>".$row["Phone_Number"]."</td>
                <td>".$row["Email"]."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No instructors found</td></tr>";
}
$conn->close();
?>
  </table>
  <br>
  <a href="index.php">🏠 Back to Home</a><br>
</body>
</html>
