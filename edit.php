<?php
require __DIR__.'/connect.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $stmt=$pdo->prepare(
        'UPDATE exam_hotels SET hotel_name=?, price=?, city_id=? WHERE hotel_id=?'
    );
    $stmt->execute([
        $_POST['hotel_name'],
        $_POST['price'],
        $_POST['city_id'],
        $_POST['hotel_id']
    ]);
    header('Location: index.php');
    exit;
}
$stmt=$pdo->prepare(
    'SELECT * FROM exam_hotels WHERE hotel_id=?'
);
$stmt->execute([$_GET['id'] ?? 0]);
$exam_hotel=$stmt->fetch();

if (!$exam_hotel) {
    exit('exam_hotel not found.');
}
$exam_cites=$pdo->query('SELECT * FROM exam_cities')->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Exam_hotel</title>
</head>
<body>
<h1>Edit Exam_hotel</h1>
<form method="post">
    <input type="hidden" name="hotel_id"
           value="<?= htmlspecialchars($exam_hotel['hotel_id']) ?>">
    <label>hotel_Name:
        <input type="text" name="name"
               value="<?= htmlspecialchars($exam_hotel['hotel_name']) ?>" required>
    </label>

    <label>price:
        <input type="number" step="0.1" name="rating"
               value="<?= htmlspecialchars($movie['rating']) ?>" required>
    </label>

    <label>cities:</label>
    <select name="city_id">
        <?php foreach ($exam_cities as $exam_citie): ?>
            <option value="<?= htmlspecialchars($category['city_id']) ?>"
                <?= $category['city_id'] == $exam_citie['city_id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($exam_citie['city_name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Save</button>

</form>

<a href="index.php">Back</a>

</body>
</html>