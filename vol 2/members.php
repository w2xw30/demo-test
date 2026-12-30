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
		  $sql = "SELECT m.memberName, COUNT(l.memberID) as LOANS from test_members as m left join test_loans as l on m.memberID=l.memberID group by m.memberID";
		  // Execute the SQL query
		  $result = $pdo->query($sql);
		  $data = $result->fetchAll(PDO::FETCH_ASSOC);
		  // Process the result set
		  if ($result->rowCount() > 0) {
		    echo "<table><tr><th>Member</th><th>Loans</th></tr>";?>
			 <?php foreach($data as $d): ?>
			 <tr>
			 	<td><?= htmlspecialchars($d['memberName'])?></td>
			 	<td><?= htmlspecialchars($d['LOANS'])?></td>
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
	<a href="index.php">home</a>
	<a href="books.php">books</a>

</body>
</html>