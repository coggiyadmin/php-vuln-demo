<?php
$url = $_GET['url'] ?? '';
$host = parse_url($url, PHP_URL_HOST);
if (in_array($host, ['api.internal.example.com'], true)) file_get_contents($url);
