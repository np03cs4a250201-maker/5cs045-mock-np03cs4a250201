<?php
require 'connect.php';

try {
  $sql = "INSERT INTO exam_movies (movieID, title, rating) VALUES (?, ?, ?)";
  // Prepare the SQL query template
  $stmt = $pdo->prepare($sql);
  // Execute with values
  $stmt->execute(['1', 'Titanic', '4']);
  $stmt->execute(['2', 'Cars', '4']);
  $stmt->execute(['3', 'Avatar', '5']);
  echo "New records created successfully";
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$stmt = null;
$conn = null;
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>
		<h1>Movies</h1>
	</title>
</head>
<body>
	<form>
		<label>Title:</label><br>
		<input type="text"><br>
		<label>Rating:</label><br>
		<input type="select"><br>
		<input type="submit">
	</form>
</body>
</html>