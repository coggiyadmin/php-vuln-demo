<?php
class Holder { public $v; function __construct($v) { $this->v = $v; } }
$h = new Holder($_GET["q"] ?? "");
shell_exec("grep " . $h->v); // SINK CWE-78
