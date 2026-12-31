<?php
require 'connect.php';
$bus = '';
$seats = '';
$city = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bus = trim($_POST['bus_name'] ?? '');
    $seats = trim($_POST['seats'] ?? '');
    $city = trim($_POST['city_name'] ?? '');

    if ($name === '' || mb_strlen($bus) > 100) {
        $error = 'Enter a bus name of up to 100 characters.';
    } elseif ($class === '' || mb_strlen($seats) > 50) {
        $error = 'Enter a number of up to 50 .';
    } elseif ($course === '' || mb_strlen($city) > 100) {
        $error = 'Enter a city name of up to 100 characters.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO exam_buses (bus_name, seats, city_name)
             VALUES (?, ?, ?)'
        );
        $stmt->execute([$bus, $seats, $city]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add bus</title>
</head>
<body>
    <h1>Add bus</h1>
    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <p>Bus Name: <input type="text" name="bus_name"
            value="<?= htmlspecialchars($bus) ?>"></p>
        <p>Seats: <input type="number" name="seats"
            value="<?= htmlspecialchars($seats) ?>"></p>
        <p>City name: <input type="text" name="city_name"
            value="<?= htmlspecialchars($city) ?>"></p>
        <button type="submit">Add</button>
    </form>
    <p><a href="index.php">Back to Home</a></p>
</body>
</html>