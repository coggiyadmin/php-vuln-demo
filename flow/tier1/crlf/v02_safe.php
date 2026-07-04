<?php
$h = $_GET['h'] ?? '';
if (preg_match('/^[a-zA-Z0-9_-]+$/', $h)) header('X-Trace: ' . $h);
