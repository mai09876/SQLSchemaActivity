<?php
require 'dbConfig.php';

$stmt = $pdo->query("SELECT * FROM concert_attendance");
echo "<h3>fetchAll() Result:</h3><pre>";
print_r($stmt->fetchAll());
echo "</pre><hr>";

$stmt = $pdo->query("SELECT * FROM concert_attendance WHERE id = 1");
echo "<h3>fetch() Result (ID 1):</h3><pre>";
print_r($stmt->fetch());
echo "</pre>";
?>