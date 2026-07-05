<?php
$st = (new PDO("sqlite::memory:"))->prepare("SELECT * FROM u WHERE id=?");
$st->execute([$_GET["q"] ?? ""]);
