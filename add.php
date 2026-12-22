<?php
	require 'connect.php';

	if($_SERVER['REQUEST_METHOD']==='POST'){
		$title=trim($_POST['title']??'');
		$author=trim($_POST['author']??'');
		$category=trim($_POST['category']??'');
		$price=$_POST['price']??'';
		$error = '';

		if($title===''){
			$error = "something.";
		}elseif ($author==='') {
			$error = "something";
		}elseif ($author ==='') {
			$error = "something";
		}elseif (!is_numeric($price)){
			$error = "something";
		}

		if($error === ''){
			$sql = "INSERT INTO testbook (title, author, category, price) VALUES (?, ?, ?, ?)";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([$title,$author,$category,$price]);

			header('Location: index.php');
			exit;
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add 2595320</title>
</head>
<body>
	<form method="post">

	  <label for="title">Title:</label><br>
	  <input type="text" id="title" name="title"><br>

	  <label for="author">Author:</label><br>
	  <input type="text" id="author" name="author"><br>

	  <label for="category">Category:</label><br>
	  <input type="text" id="category" name="category"><br>

	  <label for="author">Price:</label><br>
	  <input type="number" id="price" name="price"><br>

	  <input type="submit">
	</form>
</body>
</html>
