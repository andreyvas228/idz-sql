<?php

include 'db.php';

$shift = $_GET['shift'];

$sql = "
SELECT nurse.name, nurse.shift, nurse.date, ward.name AS ward_name
FROM nurse
JOIN nurse_ward ON nurse.id_nurse = nurse_ward.fid_nurse
JOIN ward ON ward.id_ward = nurse_ward.fid_ward
WHERE nurse.shift = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$shift]);

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Чергування за зміною</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Чергування у зазначену зміну</h2>

<table border="1">
    <tr>
        <th>Ім'я медсестри</th>
        <th>Дата</th>
        <th>Зміна</th>
        <th>Палата</th>
    </tr>

    <?php foreach ($results as $row): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['date'] ?></td>
            <td><?= $row['shift'] ?></td>
            <td><?= $row['ward_name'] ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<br>

<a href="index.php">Назад</a>

</body>
</html>