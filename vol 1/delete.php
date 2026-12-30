<?php
	require 'connect.php';

	$id = filter_var($_GET['id']??'', FILTER_VALIDATE_INT);

	if($id === false || $id<1){
		header("Location: index.php");
		exit;
	}
	
	if($_SERVER["REQUEST_METHOD"]==="POST"){
		try {
			$sql = "delete from test_students where studentID = ?";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([$id]);
			header("Location: index.php");
			exit;

		} catch (PDOException $e) {
			echo "$e";
		}
	}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<p>Go back <a href="index.php">Click Here</a></p>
	<form method="post">
		<p>Click on confirm to delete:</p>
		<input type="submit" value="DELETE">
	</form>
</body>
</html>