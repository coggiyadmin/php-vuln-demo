<?php
$s = $_GET["q"] ?? "";
$v = str_replace(";", "", $s); // wrong/insufficient sanitizer
(new PDO("sqlite::memory:"))->query("SELECT * FROM u WHERE id='" . $v . "'"); // SINK CWE-89
