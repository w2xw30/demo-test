<?php
	require 'connect.php';
	$sql = "SELECT * FROM test_books";

	$stmt = $pdo->prepare($sql);
	$stmt->execute();
	$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

	$sql = "SELECT * FROM test_members";
	$members = $pdo->query($sql);


	$loanID = filter_var($_GET['id']??'',FILTER_VALIDATE_INT);


	$sql = "SELECT * FROM test_loans where loanID = :loanID";
	$stmt = $pdo->prepare($sql);
	$stmt->bindValue(':loanID',$loanID, PDO::PARAM_INT);
	$stmt->execute();
	$data = $stmt->fetch(PDO::FETCH_ASSOC);

	if($_SERVER['REQUEST_METHOD']==="POST"){
		$memberID = trim($_POST['memberID']??"");
		$bookID = trim($_POST['bookID']??"");
		$days = trim($_POST['days']??"");

		$sql = "update test_loans set memberID = :memberID, bookID = :bookID, days = :days where loanID = :loanID";

		$stmt = $pdo->prepare($sql);
		$stmt->bindParam(':memberID',$memberID,PDO::PARAM_INT);
		$stmt->bindParam(':bookID',$bookID,PDO::PARAM_INT);
		$stmt->bindParam(':days',$days,PDO::PARAM_INT);
		$stmt->bindParam(':loanID',$loanID,PDO::PARAM_INT);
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
		  		<option value=<?= $m['memberID'] ?> <?= ($m['memberID']==$data['memberID']?'selected':'') ?>><?= htmlspecialchars($m['memberName']) ?></option>
		  	<?php endforeach; ?>
		</select>
		<br>
		<label for="books">Books:</label><br>
	    <select name="bookID" id="books">
		  	<?php foreach($books as $b): ?>
		  		        <option value="<?= htmlspecialchars($b['bookID']) ?>" <?= ($b['bookID'] == $data['bookID']) ? 'selected' : '' ?>>  <?= htmlspecialchars($b['title']) ?></option>
		  	<?php endforeach; ?>
		</select>
		<br>
		<label for="days">Days:</label><br>
	    <input type="number" id="days" name="days" value = <?= htmlspecialchars($data['days']) ?>><br>
	    <input type="submit" name="submit">		
	</form>
</body>
</html>