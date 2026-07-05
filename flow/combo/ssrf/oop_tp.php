<?php
class Holder { public $v; function __construct($v) { $this->v = $v; } }
$h = new Holder($_GET["q"] ?? "");
file_get_contents($h->v); // SINK CWE-918
