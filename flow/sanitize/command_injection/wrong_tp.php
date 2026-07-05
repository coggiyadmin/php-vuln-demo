<?php
$s = $_GET["q"] ?? "";
$v = str_replace(";", "", $s); // wrong/insufficient sanitizer
shell_exec("grep " . $v); // SINK CWE-78
