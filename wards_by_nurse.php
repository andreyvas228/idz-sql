<?php

include 'db.php';

$nurseId = $_GET['nurse_id'];

$sql = "
SELECT ward.name
FROM ward
JOIN nurse_ward
ON ward.id_ward = nurse_ward.fid_ward
WHERE nurse_ward.fid_nurse = ?
";

$stmt = $pdo->prepare($sql);

$stmt->execute([$nurseId]);

$wards = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Палати медсестри</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Палати медсестри</h2>

<table border="1">
    <tr>
        <th>Палата</th>
    </tr>

    <?php foreach ($wards as $ward): ?>
        <tr>
            <td><?= $ward['name'] ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<br>

<a href="index.php">Назад</a>

</body>
</html>