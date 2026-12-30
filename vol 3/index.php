<?php
	require 'connect.php';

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
			$sql = "insert into test_products(productName, price, categoryID) values (?,?,?)";
			$stmt = $pdo->prepare($sql);
			$stmt->bindParam(1,$productName,PDO::PARAM_STR);
			$stmt->bindParam(2,$price,PDO::PARAM_INT);
			$stmt->bindParam(3,$categoryID,PDO::PARAM_INT);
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
	<title>Index Page</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
	<h1>2595320 Bishesh Subedi</h1>
	<form method="post">
		<label for="productName">Product Name:</label><br>
  		<input type="text" id="productName" name="productName"><br>
  		<label for="price">Price:</label><br>
  		<input type="number" id="price" name="price" steps="any"><br>
  		<label for="categoryID">Category</label><br>
  		<select name="categoryID">
  			<?php foreach($data as $d): ?>
  				<option value=<?= $d['categoryID']?>><?= htmlspecialchars($d['categoryName']) ?></option>
  			<?php endforeach; ?>
  		</select>
  		<input type="Submit" name="Add">
	</form>
	<h2>Current Products</h2>
	<?php
		$sql = "select p.productID, p.productName, p.price, c.categoryName from test_products as p join test_categories c on p.categoryID = c.categoryID";
		$stmt = $pdo->query($sql);
		$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
	?>
	<table>
		<tr>
			<th>ID</th>
			<th>Product</th>
			<th>Price</th>
			<th>Category</th>
		</tr>
		<?php foreach ($items as $i): ?>
			<tr>
				<td><?= htmlspecialchars($i['productID']) ?></td>
				<td><?= htmlspecialchars($i['productName']) ?></td>
				<td><?= htmlspecialchars($i['price']) ?></td>
				<td><?= htmlspecialchars($i['categoryName']) ?></td>
				<td><a href="edit.php?id=<?=$i['productID']?>">Edit</a></td>
				<td><a href="delete.php?id=<?=$i['productID']?>">Delete</a></td>
			</tr>
		<?php endforeach; ?>
	</table>

</body>
</html>