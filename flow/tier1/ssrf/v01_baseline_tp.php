<?php
$url = $_GET['url'] ?? '';
file_get_contents($url); // SINK CWE-918
