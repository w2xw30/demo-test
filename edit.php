<?php
	require 'connect.php';
	$id = filter_var($_GET['id']??'', FILTER_VALIDATE_INT);

	if(!is_numeric($id)||$id<0){
		header('Location: index.php');
		exit;
	}

	$sql = 'select *  from testbook where id = ?';
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$id]);
	$item = $stmt->fetch(PDO::FETCH_ASSOC);

	if($_SERVER['REQUEST_METHOD']==='POST'){
		$title = trim($_POST['title']??'');
		$author = trim($_POST['author']??'');
		$category = trim($_POST['category']??'');
		$price = trim($_POST['price']??'');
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
			$sql = 'update testbook set title=?, author=?, category=?, price=? where id =?';
			$stmt = $pdo->prepare($sql);
			$stmt->execute([$title,$author,$category,$price,$id]);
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
	  <input type="text" id="title" name="title" value=<?= htmlspecialchars($item['title'])?>><br>

	  <label for="author">Author:</label><br>
	  <input type="text" id="author" name="author" value=<?= htmlspecialchars($item['author'])?>><br>

	  <label for="category">Category:</label><br>
	  <input type="text" id="category" name="category" value=<?= htmlspecialchars($item['category'])?>><br>

	  <label for="author">Price:</label><br>
	  <input type="number" id="price" name="price" value=<?= htmlspecialchars($item['price'])?>><br>

	  <input type="submit">
	</form>
</body>
</html>
