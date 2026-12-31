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


index.php using sql joins 
<?php
require __DIR__.'/connect.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $stmt=$pdo->prepare(
        'INSERT INTO movies(name, rating, categoryID) VALUES (?, ?, ?)'
    );
    $stmt->execute([
        $_POST['name'],
        $_POST['rating'],
        $_POST['categoryID']
    ]);

    header('Location: index.php');
    exit;
}

$movies = $pdo->query(
    'SELECT movies.*, categories.categoryName
     FROM movies
     INNER JOIN categories
     ON movies.categoryID = categories.categoryID'
)->fetchAll();

$categories = $pdo->query('SELECT * FROM categories')->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movie Management System</title>
    <link rel="stylesheet" href="stylesheet.css">
</head>
<body>

    <h1>Movies</h1>

    <form method="post">
        <label>Name:
            <input type="text" name="name" required>
        </label>

        <label>Rating:
            <input type="number" step="0.1" name="rating" required>
        </label>

        <label>Category:</label>
        <select name="categoryID" required>
            <?php foreach ($categories as $category): ?>
                <option value="<?= htmlspecialchars($category['categoryID']) ?>">
                    <?= htmlspecialchars($category['categoryName']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Add</button>
    </form>

    <div class="cards">
        <?php foreach ($movies as $movie): ?>
            <div class="card">

                <p>ID: <?= htmlspecialchars($movie['movieID']) ?></p>

                <p>Name: <?= htmlspecialchars($movie['name']) ?></p>

                <p>Rating: <?= htmlspecialchars($movie['rating']) ?></p>

                <p>Category: <?= htmlspecialchars($movie['categoryName']) ?></p>

                <a href="edit.php?id=<?= htmlspecialchars($movie['movieID']) ?>">
                    Edit
                </a>

                <form method="post" action="delete.php">
                    <input type="hidden" name="movieID"
                           value="<?= htmlspecialchars($movie['movieID']) ?>">

                    <button type="submit">Delete</button>
                </form>

            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
