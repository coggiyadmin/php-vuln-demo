<?php
$u = $_GET['u'] ?? '';
ldap_search($conn, 'dc=example', '(uid=' . $u . ')'); // SINK CWE-90
