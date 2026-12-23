<?php
require __DIR__ . '/connect.php';

$error = '';
$title = '';
$rating = '';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = trim(htmlspecialchars($_POST['title']));
	$rating = trim(htmlspecialchars($_POST['rating']));
	if($_POST['title'] === '') {
		$error = "Title cannot be empty.";
	} else {
		$sql = "INSERT INTO exam_movies (title, rating) VALUES (?, ?)";
		$stmt = $pdo->prepare($sql);
		$stmt->execute([$title,$rating]);
	}
}

$sql1 = "SELECT * FROM exam_movies";
$stmt1 = $pdo->prepare($sql1);
$movies = $stmt1->execute();

?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Exam</title>
</head>
<body>
	<?php
	if(!$error) {
		echo"$error";
	}
	?>
	<h1>Add Movies</h1>
	<form method="post">
		<p>Title: <input type ='text' name='title' required></p>
		<p>Rating: <select name='rating'>
			<option value="1">1</option>
		    <option value="2">2</option>
		    <option value="3">3</option>
		    <option value="4">4</option>
		    <option value="5">5</option>
		</select>
		</p>
		<input type='submit'>
	</form>

	<h2>Shows movies</h2>
	<?php
	$sql1 = "SELECT * FROM exam_movies";
	// Execute the SQL query
	$result = $conn->query($sql1);

	// Process the result set
	if ($result->num_rows > 0) {
  	// Output data of each row
  while($row = $result->fetch_all()) {
    echo "Name: " . $row["title"]. " " . $row["rating"]. "<br>";
  }
} else {
  echo "0 results";
}
	?>
</body>
</html>