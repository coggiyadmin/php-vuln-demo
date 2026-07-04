<?php
$user = $_GET['user'] ?? '';
error_log('login user=' . preg_replace('/[^a-zA-Z0-9]/', '', $user));
