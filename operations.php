<?php
require 'dbConfig.php';

// 1. INSERTION
$pdo->prepare("INSERT INTO concert_attendance (concert_name, band_name, attendees_count) VALUES (?,?,?)")
    ->execute(['Rock Fest', 'The Glitch', 12000]);
echo "Record Inserted!<br>";

// 2. UPDATING
$pdo->prepare("UPDATE concert_attendance SET attendees_count = ? WHERE id = ?")
    ->execute([5500, 1]);
echo "Record Updated!<br>";

// 3. DELETION
$pdo->prepare("DELETE FROM concert_attendance WHERE id = ?")
    ->execute([2]);
echo "Record Deleted!";
?>