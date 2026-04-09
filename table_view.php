<?php
require 'dbConfig.php';
$stmt = $pdo->query("SELECT * FROM concert_attendance");
?>
<table border="1">
    <tr><th>ID</th><th>Concert</th><th>Band</th><th>Attendees</th></tr>
    <?php while($row = $stmt->fetch()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['concert_name'] ?></td>
        <td><?= $row['band_name'] ?></td>
        <td><?= $row['attendees_count'] ?></td>
    </tr>
    <?php endwhile; ?>
</table>