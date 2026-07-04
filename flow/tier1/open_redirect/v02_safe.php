<?php
$next = $_GET['next'] ?? '';
$host = parse_url($next, PHP_URL_HOST);
if ($host === 'app.example.com') header('Location: ' . $next);
