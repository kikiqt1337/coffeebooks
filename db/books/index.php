<?php
require_once __DIR__ . '/../config.php';

$stmt = $pdo->query('SELECT * FROM books ORDER BY id DESC');
$books = $stmt->fetchAll();
