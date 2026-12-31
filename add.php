<?php
require __DIR__.'/connect.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $stmt=$pdo->prepare(
        'INSERT INTO exam_hotels (hotel_name, price, city_id) VALUES (?, ?, ?)'
    );

    $stmt->execute([
        $_POST['hotel_name'],
        $_POST['price'],
        $_POST['city_id']
    ]);

    header('Location: index.php');
    exit;
}

$exam_cites = $pdo->query('SELECT * FROM exam_cities')->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add </title>
</head>
<body>

<h1>Add hotel</h1>

<form method="post">
    <label>Name:
        <input type="text" name="name" required>
    </label>

    <label>price:
        <input type="number" step="0.1" name="rating" required>
    </label>

    <label>city_id:</label>
    <select name="city_id" required>
        <?php foreach ($exam_cities as $exam_citie): ?>
            <option value="<?= htmlspecialchars($exam_citie['city_id']) ?>">
                <?= htmlspecialchars($exam_citie['city_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Add</button>
</form>

<a href="index.php">Back</a>

</body>
</html>