<?php
$p = $_GET['p'] ?? '';
$base = realpath('/var/www');
$full = realpath('/var/www/' . $p);
if ($full && str_starts_with($full, $base)) readfile($full);
