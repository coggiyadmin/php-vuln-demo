<?php
$next = $_GET['next'] ?? '';
header('Location: ' . $next); // SINK CWE-601
