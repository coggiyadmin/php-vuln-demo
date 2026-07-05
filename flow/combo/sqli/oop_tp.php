<?php
class Holder { public $v; function __construct($v) { $this->v = $v; } }
$h = new Holder($_GET["q"] ?? "");
(new PDO("sqlite::memory:"))->query("SELECT * FROM u WHERE id='" . $h->v . "'"); // SINK CWE-89
