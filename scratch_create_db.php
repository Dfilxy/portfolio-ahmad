<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `portfolio_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
    echo "Database portfolio_db is ready!\n";
} catch (Exception $e) {
    echo "DB Error: " . $e->getMessage() . "\n";
}
