<?php
$s = $_GET["q"] ?? "";
$acc = "";
foreach (str_split($s) as $ch) { $acc .= $ch; } // loop-carried
echo "<p>" . $acc . "</p>"; // SINK CWE-79
