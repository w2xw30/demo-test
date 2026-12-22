<?php
	require 'connect.php';

	$id = filter_var($_GET['id']??'',FILTER_VALIDATE_INT);
	if($id === false || $id<0){
		header('Location: index.php');
		exit;
	}

	if($_SERVER['REQUEST_METHOD']==="POST"){
		$sql = "Delete from testbook where id = ?";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([$id]);

		header('Location: index.php');
		exit;
	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Delete 2595320</title>
</head>
<body>
	<p>Are you sure you want to delete?</p>
	<a href="index.php">No</a>
	<form method="post">
		<input type="submit" value="YES">
	</form>
</body>
</html>