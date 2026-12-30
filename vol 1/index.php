<?php
	require 'connect.php';
	try {
	  $sql = "SELECT s.studentID, s.name, s.age, c.courseName from test_students s left join test_courses c on s.courseID = c.courseID";
	  // Execute the SQL query
	  $result = $pdo->query($sql);

	  // Process the result set
	  if ($result->rowCount() > 0) {
	    echo "<table><tr><th>ID</th><th>Firstname</th><th>Course</th><th>Edit</th><th>Delete</th></tr>";
	    // Output data of each row
	    while($row = $result->fetch()) {
	      echo "<tr>";
	      echo "<td>" . htmlspecialchars($row['studentID']) . "</td>";
	      echo "<td>" . htmlspecialchars($row['name']) . "</td>";
	      echo "<td>" . htmlspecialchars($row['courseName']) . "</td>";
	      echo "<td><a href='edit.php?id=".$row['studentID']."'>Edit</a></td>";
	      echo "<td><a href='delete.php?id=".$row['studentID']."'>Delete</a></td>";
	      echo "</tr>";
	    }
	    echo "</table>";
	    unset($result);
	  } else {
	    echo "No records found.";
	  }
	} catch(PDOException $e) {
	  echo "Error: " . $e->getMessage();
	}	

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Index Page</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>2595320</h1>
	<p>Add item? <a href="add.php">Add</a></p>
	<p>View Course Details <a href="courses.php">View</a></p>
</body>
</html>