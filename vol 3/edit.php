<?php
	require 'connect.php';

	//getting id from get request
	$id = filter_var($_GET['id']??'',FILTER_VALIDATE_INT);

	if($id === false || $id < 1){
		header("Location: index.php");
		exit;
	}

	//fetching data for form
	$sql = "select * from test_products where productID = ?";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$id]);
	$item = $stmt->fetch(PDO::FETCH_ASSOC);

	//fetching data first for category dropdown
	$sql = "select * from test_categories";
	$stmt = $pdo->query($sql);
	$data = $stmt->fetchAll(PDO::FETCH_ASSOC);


	//form submission handling
	$error = "";
	if($_SERVER['REQUEST_METHOD']==="POST"){
		$productName=trim($_POST['productName']??'');
		$price=trim($_POST['price']??'');
		$categoryID=trim($_POST['categoryID']??'');

		if($productName==="" || strlen($productName) > 50){
			$error = "Invalid Name";
		}elseif (!is_numeric($price)) {
			$error = "Some error";
		}elseif (!is_numeric($categoryID)){
			$error = "invalid category id";
		}

		if($error === ""){
			$sql = "update test_products set productName = ?, price = ?, categoryID = ? where productID = ?";
			$stmt = $pdo->prepare($sql);
			$stmt->bindParam(1,$productName,PDO::PARAM_STR);
			$stmt->bindParam(2,$price,PDO::PARAM_INT);
			$stmt->bindParam(3,$categoryID,PDO::PARAM_INT);
			$stmt->bindParam(4,$id,PDO::PARAM_INT);
			$stmt->execute();
			header("Location: index.php");
			exit;			
		}

	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Edit Page</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>2595320 Bishesh Subedi</h1>
	<form method="post">
		<label for="productName">Product Name:</label><br>
  		<input type="text" id="productName" name="productName" value="<?=$item['productName']?>"><br>
  		<label for="price">Price:</label><br>
  		<input type="number" id="price" name="price" steps="any" value=<?=$item['price']?>><br>
  		<label for="categoryID">Category</label><br>
  		<select name="categoryID">
  			<?php foreach($data as $d): ?>
  				<option value=<?= $d['categoryID']?> <?= ($d['categoryID']==$item['categoryID']?'selected':'') ?>><?= htmlspecialchars($d['categoryName']) ?></option>
  			<?php endforeach; ?>
  		</select>
  		<input type="Submit" name="Add">
	</form>
	<a href="index.php">Return Home</a>
</body>
</html>