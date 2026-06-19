<?php
include 'db.php';

$nurses = $pdo->query("SELECT id_nurse, name FROM nurse")->fetchAll(PDO::FETCH_ASSOC);
$departments = $pdo->query("SELECT DISTINCT department FROM nurse")->fetchAll(PDO::FETCH_ASSOC);
$shifts = $pdo->query("SELECT DISTINCT shift FROM nurse")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна робота №1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h3>1. Перелік палат, у яких чергує обрана медсестра</h3>
<form action="wards_by_nurse.php" method="get">
    <select name="nurse_id">
        <?php foreach ($nurses as $nurse): ?>
            <option value="<?= $nurse['id_nurse'] ?>">
                <?= $nurse['name'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Показати</button>
</form>

<h3>2. Медсестри обраного відділення</h3>
<form action="nurses_by_departments.php" method="get">
    <select name="department">
        <?php foreach ($departments as $department): ?>
            <option value="<?= $department['department'] ?>">
                Відділення <?= $department['department'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Показати</button>
</form>

<h3>3. Чергування у зазначену зміну</h3>
<form action="nurses_by_shifts.php" method="get">
    <select name="shift">
        <?php foreach ($shifts as $shift): ?>
            <option value="<?= $shift['shift'] ?>">
                <?= $shift['shift'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Показати</button>
</form>

</body>
</html>