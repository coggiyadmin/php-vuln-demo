<?php
$id = $_GET['id'] ?? '';
$pdo = new PDO('sqlite::memory:');
$pdo->query("SELECT * FROM u WHERE id='" . $id . "'"); // SINK CWE-89
