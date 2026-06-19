<?php

include 'db.php';

$department = $_GET['department'];

$sql = "
SELECT name, date, department, shift
FROM nurse
WHERE department = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$department]);

$nurses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Медсестри відділення</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Медсестри обраного відділення</h2>

<table border="1">
    <tr>
        <th>Ім'я медсестри</th>
        <th>Дата</th>
        <th>Відділення</th>
        <th>Зміна</th>
    </tr>

    <?php foreach ($nurses as $nurse): ?>
        <tr>
            <td><?= $nurse['name'] ?></td>
            <td><?= $nurse['date'] ?></td>
            <td><?= $nurse['department'] ?></td>
            <td><?= $nurse['shift'] ?></td>
        </tr>
    <?php endforeach; ?>

</table>

<br>

<a href="index.php">Назад</a>

</body>
</html>