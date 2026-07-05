<?php
$s = $_GET["q"] ?? "";
$acc = "";
foreach (str_split($s) as $ch) { $acc .= $ch; } // loop-carried
(new PDO("sqlite::memory:"))->query("SELECT * FROM u WHERE id='" . $acc . "'"); // SINK CWE-89
