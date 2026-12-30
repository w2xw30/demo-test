<?php
	require 'connect.php';

	//getting id from get request
	$id = filter_var($_GET['id']??'',FILTER_VALIDATE_INT);

	if($id === false || $id < 1){
		header("Location: index.php");
		exit;
	}

	//form submission handling
	if($_SERVER['REQUEST_METHOD']==="POST"){
		try {
			$sql = "delete from test_products where productID = ?";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([$id]);
			header("Location: index.php");
			exit;
		} catch (PDOException $e) {
			echo "error";
		}

	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Delete Page</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	
	<form method="post">
		<p>Are you sure you wanna delete?</p>
		<input type="submit" value="Yes">
	</form>
	<a href="index.php">Return Home</a>
</body>
</html>