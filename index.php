<?php
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] ==='POST'){
	$title = $_POST["title"];
	$page = $_POST["page"];

	$stmt = $pdo->prepare("INSERT INTO exam_books (title, pages) VALUES (?,?)");
	$stmt->execute( [$title, $page] );
	header("Location:index.php");
	exit();

}

$stmt = $pdo->query("SELECT * FROM exam_books ");
$books = $stmt->fetchAll();
// print_r($books);


?>

<!DOCTYPE html>
<html>
<body>
	<?php foreach($books as $row){
		echo $row["title"] . "<br>";
		echo $row["pages"] . "<br> <br>";


	}
	?>


<form method="POST">
  <label for="title">Title:</label><br>
  <input type="text" id="title" name="title"><br>
  <label for="page">Pages:</label><br>
  <input type="number" id="page" name="page">

   <input type="submit">
  

</form>

</body>
</html>