<?php
shell_exec("grep " . escapeshellarg($_GET["q"] ?? ""));
