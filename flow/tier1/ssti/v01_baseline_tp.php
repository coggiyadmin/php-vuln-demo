<?php
$name = $_GET['name'] ?? '';
echo str_replace('{{name}}', $name, 'Hello {{name}}'); // SINK CWE-1336
