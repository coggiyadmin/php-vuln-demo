<?php
$s = $_GET["q"] ?? "";
$acc = "";
foreach (str_split($s) as $ch) { $acc .= $ch; } // loop-carried
file_get_contents($acc); // SINK CWE-918
