<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>2595320 Index</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>Data from database:</h1>
	<?php
		require 'connect.php';
		try {
		  $sql = "SELECT id, author, title, category, price FROM testbook";
		  // Execute the SQL query
		  $result = $pdo->query($sql);
		  // Process the result set
		  if ($result->rowCount() > 0) {
		    echo "<table><tr><th>ID</th><th>Firstname</th><th>Lastname</th></tr>";
		    // Output data of each row
		    while($row = $result->fetch()) {
		      echo "<tr>";
		      echo "<td>" . htmlspecialchars($row['id']) . "</td>";
		      echo "<td>" . htmlspecialchars($row['title']) . "</td>";
		      echo "<td>" . htmlspecialchars($row['author']) . "</td>";
		      echo "<td>" . htmlspecialchars($row['price']) . "</td>";
		      echo "<td> <a href='edit.php?id=".$row['id']."'>Edit</td>";
		      echo "<td> <a href='delete.php?id=".$row['id']."'>Delete</td>";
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

	<p>Enter books</p>
	<a href="add.php">Add</a>
	<h1>Our Courses</h1>
	<div class="container">

	   <div class="card">
	  <div class="container">
	    <h4><b>Title</b></h4>
	    <p>Short description</p>
	    <button>Click Me</button>
	  </div>
	</div>

	  <div class="card">
	  <div class="container">
	    <h4><b>Title</b></h4>
	    <p>Short description</p>
	    <button>Click Me</button>
	  </div>
	</div>

	   <div class="card">
	  <div class="container">
	    <h4><b>Title</b></h4>
	    <p>Short description</p>
	    <button>Click Me</button>
	  </div>
	</div>

	  <div class="card">
	  <div class="container">
	    <h4><b>Title</b></h4>
	    <p>Short description</p>
	    <button>Click Me</button>
	  </div>
	</div>

	  <div class="card">
	  <div class="container">
	    <h4><b>Title</b></h4>
	    <p>Short description</p>
	    <button>Click Me</button>
	  </div>
	</div>

</div>
</div>
</body>
</html>