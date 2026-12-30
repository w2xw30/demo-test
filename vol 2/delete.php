<?php
	require 'connect.php';

	$loanID = filter_var($_GET['id']??'',FILTER_VALIDATE_INT);


	if($_SERVER['REQUEST_METHOD']==="POST"){

		$sql = "delete from test_loans where loanID = ?";

		$stmt = $pdo->prepare($sql);
		$stmt->execute([$loanID]);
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
	    <p>Are you sure you wanna delete?</p>
	    <input	type="submit" name="Yes">
	    <a href="index.php">Go back</a>
	</form>
</body>
</html>