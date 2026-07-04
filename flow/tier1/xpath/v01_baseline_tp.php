<?php
$q = $_GET['q'] ?? '';
$xpath = new DOMXPath(new DOMDocument());
$xpath->query('//user[@name="' . $q . '"]'); // SINK CWE-643
