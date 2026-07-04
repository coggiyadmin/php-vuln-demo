<?php
$h = $_GET['h'] ?? '';
header('X-Trace: ' . $h); // SINK CWE-93
