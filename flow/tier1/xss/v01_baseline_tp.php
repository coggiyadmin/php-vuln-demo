<?php
$msg = $_GET['msg'] ?? '';
echo '<p>' . $msg . '</p>'; // SINK CWE-79
