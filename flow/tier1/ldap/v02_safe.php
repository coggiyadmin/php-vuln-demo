<?php
$u = $_GET['u'] ?? '';
ldap_search($conn, 'dc=example', '(uid=' . ldap_escape($u) . ')');
