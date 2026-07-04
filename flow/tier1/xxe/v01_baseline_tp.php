<?php
$xml = $_POST['xml'] ?? '';
$dom = new DOMDocument();
$dom->loadXML($xml, LIBXML_NOENT); // SINK CWE-611
