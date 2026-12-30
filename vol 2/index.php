<?php
	require 'connect.php';
	$sql = "SELECT * FROM test_books";
	$stmt = $pdo->prepare($sql);
	$stmt->execute();
	$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

	$sql = "SELECT * FROM test_members";
	$members = $pdo->query($sql);

	if($_SERVER['REQUEST_METHOD']==="POST"){
		$memberID = trim($_POST['memberID']??"");
		$bookID = trim($_POST['bookID']??"");
		$days = trim($_POST['days']??"");

		$sql = "insert into test_loans(memberID, bookID, days) values(:memberID,:bookID,:days)";
		$stmt = $pdo->prepare($sql);
		$stmt->bindParam(':memberID',$memberID,PDO::PARAM_INT);
		$stmt->bindParam(':bookID',$bookID,PDO::PARAM_INT);
		$stmt->bindParam(':days',$days,PDO::PARAM_INT);
		$stmt->execute();
		header("Location: index.php");
		exit;
	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>INDEX</title>
</head>
<body>
	<h1>2595320 TEST EXAM</h1>
	<form method="post">
	    <label for="memberName">Members:</label><br>
	    <select name="memberID" id="memberName">
			<?php foreach($members as $m): ?>
		  		<option value=<?= $m['memberID'] ?>><?= htmlspecialchars($m['memberName']) ?></option>
		  	<?php endforeach; ?>
		</select>
		<br>
		<label for="books">Books:</label><br>
	    <select name="bookID" id="books">
		  	<?php foreach($books as $b): ?>
		  		<option value=<?= $b['bookID'] ?>><?= htmlspecialchars($b['title']) ?></option>
		  	<?php endforeach; ?>
		</select>
		<br>
		<label for="days">Days:</label><br>
	    <input type="number" id="days" name="days"><br>
	    <input type="submit" name="submit">		
	</form>
	<h1>Current loans</h1>
	<?php

		try {
		  $sql = "SELECT l.loanID, m.memberName, b.title, l.days from test_loans as l inner join test_members as m on l.memberID = m.memberID  inner join test_books as b on l.bookID = b.bookID order by l.loanID";
		  // Execute the SQL query
		  $result = $pdo->query($sql);
		  $data = $result->fetchAll(PDO::FETCH_ASSOC);
		  // Process the result set
		  if ($result->rowCount() > 0) {
		    echo "<table><tr><th>LoanID</th><th>Member</th><th>Book</th><th>Days</th></tr>";?>
			 <?php foreach($data as $d): ?>
			 <tr>
			 	<td><?= htmlspecialchars($d['loanID'])?></td>
			 	<td><?= htmlspecialchars($d['memberName'])?></td>
			 	<td><?= htmlspecialchars($d['title'])?></td>
			 	<td><?= htmlspecialchars($d['days'])?></td>
			 	<td><a href="edit.php?id=<?= $d['loanID']?>">Edit</a><a href="delete.php?id=<?= $d['loanID'] ?>"> Delete</a><td>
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