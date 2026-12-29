<?php
	require 'connect.php';

	$id = filter_var($_GET['id']??'', FILTER_VALIDATE_INT);

	$sql = "SELECT s.studentID, s.name, s.age, c.courseID from test_students s left join test_courses c on s.courseID = c.courseID where s.studentID = ?";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$id]);
	$item = $stmt->fetch(PDO::FETCH_ASSOC);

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
				$sql = "update test_students set name = ?, age = ?, courseID = ? where studentID = ?";
				$stmt = $pdo->prepare($sql);
				$stmt->execute([$name,  $age, $courseID, $id]);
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
		  <input type="text" id="name" name="name" value="<?= htmlspecialchars($item['name'])?>"><br>
		  <label for="courseID" >CourseID:</label><br>
		  <input type="number" id="courseID" name="courseID" value=<?= htmlspecialchars($item['courseID'])?>><br>
		  <label for="age">Age:</label><br>
		  <input type="number" id="age" name="age" value=<?= htmlspecialchars($item['age'])?>><br><br>
		  <input type="submit" value="Submit">
	</form>
</body>
</html>