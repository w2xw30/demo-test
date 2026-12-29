<?php
	require 'connect.php';
	try {
	  $sql = "SELECT COUNT(*) AS total_number, c.courseName FROM test_students s left join test_courses c on s.courseID = c.courseID GROUP BY c.courseID;";
	  // Execute the SQL query
	  $result = $pdo->query($sql);

	  // Process the result set
	  if ($result->rowCount() > 0) {
	    echo "<table><tr><th>Course</th><th>Students</th></tr>";
	    // Output data of each row
	    while($row = $result->fetch()) {
	      echo "<tr>";
	      echo "<td>" . htmlspecialchars($row['courseName']) . "</td>";
	      echo "<td>" . htmlspecialchars($row['total_number']) . "</td>";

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
	<title>Courses</title>
</head>
<body>
	<p>Go home? <a href="index.php">Here</a></p>
</body>
</html>