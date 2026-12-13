<?php
// Local development settings (XAMPP defaults). Change them for your server.
$conn = new mysqli('localhost', 'root', '', 'robotdb');
if ($conn->connect_error) {
    die('Database connection failed');
}
$conn->set_charset('utf8mb4');
