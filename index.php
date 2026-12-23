<?php
require __DIR__ .'/connect.php';
$stmt=$pdo->query('SELECT * FROM exam_books ORDER BY BooKID');
$books=$stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	 <link rel="stylesheet" href="style.css">
</head>
<body>
	<form>
 Title: <input type="text" name="name"><br>
Pages: <input type="text" name="email"><br>
<button type="button">Click Me!</button>
	</form>
<h1>Exam Books</h1>
<?php foreach ($books as $book): ?>
	<div class="card">
	<?=htmlspecialchars($book['BookID']) ?>
	<?=htmlspecialchars($book['Title']) ?>
	<?=htmlspecialchars($book['Pages']) ?>
</div>
<?php endforeach; ?>
</body>
</html>