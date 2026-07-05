<?php
$s = $_GET["q"] ?? "";
$v = str_replace(";", "", $s); // wrong/insufficient sanitizer
echo "<p>" . $v . "</p>"; // SINK CWE-79
