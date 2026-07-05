<?php
$s = $_GET["q"] ?? "";
$acc = "";
foreach (str_split($s) as $ch) { $acc .= $ch; } // loop-carried
shell_exec("grep " . $acc); // SINK CWE-78
