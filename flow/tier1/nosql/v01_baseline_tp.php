<?php
$role = $_GET['role'] ?? '';
$filter = ['role' => $role];
// Mongo-style filter injection SINK
