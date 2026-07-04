<?php
$code = $_POST['code'] ?? '';
eval($code); // SINK CWE-94
