<?php
$msg = $_GET['msg'] ?? '';
echo '<p>' . htmlspecialchars($msg, ENT_QUOTES) . '</p>';
