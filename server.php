<?php
require 'db.php';

foreach (['forward', 'backward', 'left', 'right', 'stop'] as $command) {
    if (isset($_POST[$command])) {
        $stmt = $conn->prepare('INSERT INTO dirction1 (command) VALUES (?)');
        $stmt->bind_param('s', $command);
        echo $stmt->execute() ? "Command saved: $command" : 'Could not save the command.';
        break;
    }
}
