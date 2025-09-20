<?php
include "db_connect.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Students List</title>
</head>
<body>
  <h2>All Students</h2>
  <table border="1" cellpadding="5">
    <tr>
      <th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Email</th>
    </tr>
<?php
$sql = "SELECT Student_ID, First_Name, Last_Name, Age, Gender, Email FROM Students";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["Student_ID"]."</td>
                <td>".$row["First_Name"]." ".$row["Last_Name"]."</td>
                <td>".$row["Age"]."</td>
                <td>".$row["Gender"]."</td>
                <td>".$row["Email"]."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No students found</td></tr>";
}
$conn->close();
?>
  </table>

  <br><br>
  <a href="index.html">🏠 Back to Home</a>

</body>
</html>
