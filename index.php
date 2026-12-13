<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit('Use the control panel form.');
}

if (isset($_POST['save'])) {
    $values = [];
    for ($i = 1; $i <= 6; $i++) {
        $value = filter_input(INPUT_POST, "v$i", FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0, 'max_range' => 180]]);
        if ($value === false || $value === null) {
            exit('Each value must be between 0 and 180.');
        }
        $values[] = $value;
    }
    $stmt = $conn->prepare(
        'INSERT INTO motors (motor1, motor2, motor3, motor4, motor5, motor6) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iiiiii', ...$values);
    echo $stmt->execute() ? 'Position saved.' : 'Could not save the position.';
} elseif (isset($_POST['run'])) {
    $row = $conn->query('SELECT * FROM motors ORDER BY id DESC LIMIT 1')->fetch_assoc();
    if (!$row) {
        exit('No saved position yet.');
    }
    echo 'Latest position: ';
    for ($i = 1; $i <= 6; $i++) {
        echo "Motor $i = " . (int) $row["motor$i"] . ' ';
    }
}
