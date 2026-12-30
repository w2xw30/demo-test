<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Members</title>
</head>
<body>
	<h1>Members</h1>

	<?php
		require 'connect.php';
		try {
		  $sql = "select b.title, count(l.bookID) as Times from test_loans as l right join test_books as b on l.bookID = b.bookID group by l.bookID";


		  // Execute the SQL query
		  $result = $pdo->query($sql);
		  $data = $result->fetchAll(PDO::FETCH_ASSOC);
		  // Process the result set
		  if ($result->rowCount() > 0) {
		    echo "<table><tr><th>Books</th><th>Times</th></tr>";?>
			 <?php foreach($data as $d): ?>
			 <tr>
			 	<td><?= htmlspecialchars($d['title'])?></td>
			 	<td><?= htmlspecialchars($d['Times'])?></td>
			 </tr>
			 <?php endforeach; ?> 
			 <?php
		    echo "</table>";
		    unset($result);
		  } else {
		    echo "No records found.";
		  }
		} catch(PDOException $e) {
		  echo "Error: " . $e->getMessage();
		}
	?>
	<a href="members.php">members</a>
	<a href="books.php">books</a>

</body>
</html>