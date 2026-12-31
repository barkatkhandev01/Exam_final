<?php
require __DIR__.'/connect.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {

    $stmt=$pdo->prepare(
        'DELETE FROM exam_hotels WHERE hotel_id=?'
    );

    $stmt->execute([$_POST['hotel_id']]);
}

header('Location: index.php');
exit;