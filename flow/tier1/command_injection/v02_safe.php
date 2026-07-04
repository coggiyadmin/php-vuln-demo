<?php
$q = $_GET['q'] ?? '';
shell_exec('grep ' . escapeshellarg($q));
