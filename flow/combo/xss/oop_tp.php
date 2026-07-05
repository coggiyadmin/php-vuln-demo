<?php
class Holder { public $v; function __construct($v) { $this->v = $v; } }
$h = new Holder($_GET["q"] ?? "");
echo "<p>" . $h->v . "</p>"; // SINK CWE-79
