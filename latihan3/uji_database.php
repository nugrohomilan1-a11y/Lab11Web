<?php

require_once __DIR__ . '/class/Database.php';

$db = new Database();

$data = $db->getAllUsers();

echo "<h2>Daftar User</h2>";

foreach ($data as $user) {
    echo $user['nama'] . " - " . $user['email'] . "<br>";
}

$db->close();