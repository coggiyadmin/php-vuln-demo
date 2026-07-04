<?php
$q = $_GET['q'] ?? '';
shell_exec('grep ' . $q); // SINK CWE-78
