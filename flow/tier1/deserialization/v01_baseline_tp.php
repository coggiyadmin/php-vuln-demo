<?php
$data = $_POST['data'] ?? '';
unserialize($data); // SINK CWE-502
