<?php
$id = $_GET['id'] ?? '';
$pdo = new PDO('sqlite::memory:');
$st = $pdo->prepare('SELECT * FROM u WHERE id=?');
$st->execute([$id]);
