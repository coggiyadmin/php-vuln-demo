<?php
$p = $_GET['p'] ?? '';
readfile('/var/www/' . $p); // SINK CWE-22
