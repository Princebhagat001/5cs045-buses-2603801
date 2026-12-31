<?php
require 'connect.php';
$stmt = $pdo->query('SELECT * FROM exam_buses ORDER BY bus_id');
$bus = $stmt->fetchAll();
?>
<!-- $stmt = $pdo->query('SELECT city_id
from exam_buses
INNER JOIN exam_cities
ON exam_buses.city_id = exam_cities.city_id')
$bus = $stmt->fetchAll(); -->

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Buses</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Buses</h1>
    <p><a href="add.php">Add bus</a></p>
    
    <div class="cards">
        <?php foreach ($bus as $row): ?>
        <div class="card">
            <p>Bus name: <?= htmlspecialchars($row['bus_name']) ?></p>
            <p>seat: <?= htmlspecialchars($row['seats']) ?></p>
            <p>city: <?= htmlspecialchars($row['city_name']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    
</body>
</html>