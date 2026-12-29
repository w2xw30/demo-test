<?php
	require 'connect.php';
	$error = '';
	if($_SERVER['REQUEST_METHOD']==="POST"){
		$name=trim($_POST['name']??'');
		$courseID=trim($_POST['courseID']??'');
		$age=trim($_POST['age']??'');

		if($name===""){
			$error= "name cannot be empty";
		}elseif(!is_numeric($courseID)){
			$error = "invalid courseID";
		}elseif(!is_numeric($age)){
			$error = "invalid age";
		}

		if($error === ""){
			try{
				$sql = "insert into test_students(name, age, courseID) values (?,?,?)";
				$stmt = $pdo->prepare($sql);
				$stmt->execute([$name,  $age, $courseID]);
				header('Location: index.php');
				exit;
			}
			catch(PDOException $p){
				echo "$p";
			}
		}
	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add</title>
</head>
<body>
	<?php if($error): ?>
		<p><?= htmlspecialchars($error) ?></p>
	<?php endif; ?>
	<form method="post">
		  <label for="name">Name:</label><br>
		  <input type="text" id="name" name="name"><br>
		  <label for="courseID">CourseID:</label><br>
		  <input type="number" id="courseID" name="courseID"><br>
		  <label for="age">Age:</label><br>
		  <input type="number" id="age" name="age"><br><br>
		  <input type="submit" value="Submit">
	</form>
</body>
</html>