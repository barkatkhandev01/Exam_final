<?php
require __DIR__.'/connect.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
	$stmt = $pdo->prepare('INSERT INTO exam_hotels(hotel_name, price, city_id)VALUES(?, ?, ?)');
	$stmt->execute([$_POST['hotel_name'],$_POST['price'],$_POST['city_id']]);
	header('location:index.php');
	exit;
}
// $exam_hotels = $pdo->query(
//     'SELECT exam_hotels.*, city.city_name
//      FROM exam_hotels
//      INNER JOIN city ON exam_hotels.city_id = city.city_id')->fetchAll();

$exam_cities = $pdo->query('SELECT * FROM exam_cities')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hotel Management</title>
	<link rel="stylesheet" href="stylesheet.css">
</head>
<body>
	<h1>Hotels</h1>
	<form method="post">
		<label>hotel_name<input type="text" name="hotel_name" required></label>
		<label>price <input type="number" name="price" required></label>
		<label>city_id<input type="number" name="city_id" required></label>
		<select name="city_id" required>
            <?php foreach ($exam_cities as $exam_citie): ?>
                <option value="<?= htmlspecialchars($exam_citie['city_id']) ?>"> <?= htmlspecialchars($exam_citie['city_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
		<button type="submit">Add</button>
	</form>
	    <div class="cards">
        <?php foreach ($exam_hotels as $exam_hotel): ?>
            <div class="card">
                <p>hotel_ID: <?= htmlspecialchars($exam_hotel['hotel_id']) ?></p>

                <p>hotel_name: <?= htmlspecialchars($exam_hotel['hotel_name']) ?></p>

                <p>Price: <?= htmlspecialchars($exam_hotel['price']) ?></p>

                <p>City_id: <?= htmlspecialchars($exam_hotel['city_id']) ?></p>

                <a href="edit.php?id=<?= htmlspecialchars($exam_hotel['hotel_id']) ?>">
                    Edit
                </a>

                <form method="post" action="delete.php">
                <input type="hidden" name="hotel_ID" value="<?= htmlspecialchars($exam_hotel['hotel_id']) ?>">
                <button type="submit">Delete</button>
                </form>
            </div>
        <?php endforeach; ?>
</body>
</html>