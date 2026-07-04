<?php
$user = $_GET['user'] ?? '';
error_log('login user=' . $user); // SINK CWE-117
