<?php
$q = $_GET['q'] ?? '';
if (preg_match('/^[a-z0-9]+$/', $q)) { $xpath->query('//user[@name="' . $q . '"]'); }
