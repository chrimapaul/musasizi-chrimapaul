<!DOCTYPE html>
<html>
<head>
  <title>Music Academy Management</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f6f8;
      text-align: center;
      padding: 50px;
    }
    h1 {
      color: #2c3e50;
    }
    .menu {
      margin: 20px auto;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.1);
      width: 350px;
    }
    .menu h2 {
      margin-top: 20px;
      color: #34495e;
      border-bottom: 1px solid #ccc;
      padding-bottom: 5px;
    }
    .menu a {
      display: block;
      margin: 10px 0;
      padding: 10px;
      background: #3498db;
      color: #fff;
      text-decoration: none;
      border-radius: 6px;
      transition: 0.3s;
    }
    .menu a:hover {
      background: #2980b9;
    }
  </style>
</head>
<body>
  <h1>🎶 Music Academy System</h1>
  <p>Welcome! Choose an action below:</p>

  <div class="menu">
    <h2>👨‍🎓 Students</h2>
    <a href="add_student.php">➕ Add Student</a>
    <a href="view_students.php">📋 View Students</a>
    <a href="update_student.php">✏️ Update Student</a>
    <a href="delete_student.php">🗑️ Delete Student</a>

    <h2>👨‍🏫 Instructors</h2>
    <a href="add_instructor.php">➕ Add Instructor</a>
    <a href="view_instructors.php">📋 View Instructors</a>
    <a href="update_instructor.php">✏️ Update Instructor</a>
    <a href="delete_instructor.php">🗑️ Delete Instructor</a>

    <h2>📅 Classes</h2>
    <a href="add_class.php">➕ Add Class</a>
    <a href="view_classes.php">📋 View Classes</a>
    <a href="update_class.php">✏️ Update Class</a>
    <a href="delete_class.php">🗑️ Delete Class</a>

    <h2>📝 Enrollments</h2>
    <a href="add_enrollment.php">➕ Add Enrollment</a>
    <a href="view_enrollments.php">📋 View Enrollments</a>
    <a href="update_enrollment.php">✏️ Update Enrollment</a>
    <a href="delete_enrollment.php">🗑️ Delete Enrollment</a>
  </div>
</body>
</html>

